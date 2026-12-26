<?php
declare(strict_types=1);

function create_booking(): void
{
    verify_csrf();

    $destinationId = (int) ($_POST['destination_id'] ?? 0);
    $guestName = trim($_POST['guest_name'] ?? '');
    $guestEmail = strtolower(trim($_POST['guest_email'] ?? ''));
    $visitDate = $_POST['visit_date'] ?? '';
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? 'bank_transfer';

    $date = DateTime::createFromFormat('Y-m-d', $visitDate);
    if ($guestName === '' || !filter_var($guestEmail, FILTER_VALIDATE_EMAIL) || $phone === '' || !$date || $date->format('Y-m-d') !== $visitDate || $visitDate < date('Y-m-d') || $quantity < 1 || $quantity > 20 || !in_array($paymentMethod, ['bank_transfer', 'qris', 'cash'])) {
        flash('error', 'Nama, email, nomor telepon, tanggal kunjungan, jumlah tiket, dan metode pembayaran wajib diisi dengan benar.');
        redirect(url('booking', ['id' => $destinationId]));
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $destinationStmt = $pdo->prepare('SELECT id, name, price, capacity FROM destinations WHERE id = :id AND is_active = 1 FOR UPDATE');
        $destinationStmt->execute(['id' => $destinationId]);
        $destination = $destinationStmt->fetch();
        if (!$destination) {
            throw new RuntimeException('Destinasi tidak ditemukan.');
        }

        $bookedStmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM bookings WHERE destination_id = :destination_id AND visit_date = :visit_date AND status IN ('pending', 'confirmed')");
        $bookedStmt->execute(['destination_id' => $destinationId, 'visit_date' => $visitDate]);
        $booked = (int) $bookedStmt->fetchColumn();
        if ($booked + $quantity > (int) $destination['capacity']) {
            throw new RuntimeException('Kuota pada tanggal tersebut tidak mencukupi.');
        }

        $code = 'MJL-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt = $pdo->prepare('INSERT INTO bookings (booking_code, user_id, guest_name, guest_email, destination_id, visit_date, quantity, unit_price, total_price, phone, status, payment_status) VALUES (:code, NULL, :guest_name, :guest_email, :destination_id, :visit_date, :quantity, :unit_price, :total_price, :phone, \'pending\', \'unpaid\')');
        $stmt->execute([
            'code' => $code,
            'guest_name' => $guestName,
            'guest_email' => $guestEmail,
            'destination_id' => $destinationId,
            'visit_date' => $visitDate,
            'quantity' => $quantity,
            'unit_price' => $destination['price'],
            'total_price' => $destination['price'] * $quantity,
            'phone' => $phone,
        ]);
        $bookingId = (int) $pdo->lastInsertId();
        
        $paymentStatus = ($paymentMethod === 'cash') ? 'unpaid' : 'unpaid';
        $payment = $pdo->prepare('INSERT INTO payments (booking_id, method, amount, status) VALUES (:booking_id, :method, :amount, :status)');
        $payment->execute([
            'booking_id' => $bookingId, 
            'method' => $paymentMethod, 
            'amount' => $destination['price'] * $quantity,
            'status' => $paymentStatus
        ]);
        $pdo->commit();

        flash('success', 'Booking berhasil dibuat. Silakan unggah bukti pembayaran.');
        redirect(url('booking-detail', ['code' => $code]));
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('error', $exception->getMessage());
        redirect(url('booking', ['id' => $destinationId]));
    }
}

function upload_payment_proof(): void
{
    verify_csrf();
    $bookingCode = trim($_POST['booking_code'] ?? '');

    $stmt = db()->prepare('SELECT id, booking_code FROM bookings WHERE booking_code = :booking_code LIMIT 1');
    $stmt->execute(['booking_code' => $bookingCode]);
    $booking = $stmt->fetch();
    if (!$booking) {
        flash('error', 'Booking tidak ditemukan.');
        redirect(url('home'));
    }

    $bookingId = (int) $booking['id'];
    try {
        $proof = upload_image('payment_proof');
        if ($proof === null) {
            throw new RuntimeException('Bukti pembayaran wajib diunggah.');
        }
        $update = db()->prepare("UPDATE payments SET proof_path = :proof, status = 'waiting_verification', paid_at = NOW() WHERE booking_id = :booking_id");
        $update->execute(['proof' => $proof, 'booking_id' => $bookingId]);
        db()->prepare("UPDATE bookings SET payment_status = 'waiting_verification' WHERE id = :id")->execute(['id' => $bookingId]);
        flash('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.');
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
    }
    redirect(url('booking-detail', ['code' => $bookingCode]));
}

