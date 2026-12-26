<?php
declare(strict_types=1);

function save_destination(): void
{
    require_admin();
    verify_csrf();

    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'alam');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $bestTime = trim($_POST['best_time'] ?? '');
    $suitableFor = trim($_POST['suitable_for'] ?? '');
    $price = max(0, (int) ($_POST['price'] ?? 0));
    $capacity = max(1, (int) ($_POST['capacity'] ?? 1));

    if ($name === '' || $location === '' || $description === '') {
        flash('error', 'Nama, lokasi, dan deskripsi wajib diisi.');
        redirect(url('admin-destinations', $id ? ['edit' => $id] : []));
    }

    try {
        $image = upload_image('image');
        if ($id > 0) {
            $fields = 'name = :name, category = :category, location = :location, description = :description, best_time = :best_time, suitable_for = :suitable_for, price = :price, capacity = :capacity';
            $params = compact('name', 'category', 'location', 'description', 'bestTime', 'suitableFor', 'price', 'capacity', 'id');
            if ($image) {
                $fields .= ', image = :image';
                $params['image'] = $image;
            }
            $stmt = db()->prepare("UPDATE destinations SET $fields WHERE id = :id");
            $stmt->execute([
                'name' => $name, 'category' => $category, 'location' => $location,
                'description' => $description, 'best_time' => $bestTime, 'suitable_for' => $suitableFor,
                'price' => $price, 'capacity' => $capacity, 'id' => $id, ...($image ? ['image' => $image] : []),
            ]);
            flash('success', 'Destinasi berhasil diperbarui.');
        } else {
            $stmt = db()->prepare('INSERT INTO destinations (name, category, location, description, best_time, suitable_for, price, capacity, image, is_active) VALUES (:name, :category, :location, :description, :best_time, :suitable_for, :price, :capacity, :image, 1)');
            $stmt->execute([
                'name' => $name, 'category' => $category, 'location' => $location,
                'description' => $description, 'best_time' => $bestTime, 'suitable_for' => $suitableFor,
                'price' => $price, 'capacity' => $capacity, 'image' => $image ?: 'assets/img/majalengka icon sunset.jpg',
            ]);
            flash('success', 'Destinasi baru berhasil ditambahkan.');
        }
    } catch (Throwable $exception) {
        flash('error', $exception->getMessage());
    }
    redirect(url('admin-destinations'));
}

function delete_destination(): void
{
    require_admin();
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    db()->prepare('UPDATE destinations SET is_active = 0 WHERE id = :id')->execute(['id' => $id]);
    flash('success', 'Destinasi dinonaktifkan.');
    redirect(url('admin-destinations'));
}

function delete_booking(): void
{
    require_admin();
    verify_csrf();
    $id = (int) ($_POST['booking_id'] ?? 0);
    db()->prepare('DELETE FROM bookings WHERE id = :id')->execute(['id' => $id]);
    flash('success', 'Booking berhasil dihapus.');
    redirect(url('admin-bookings'));
}

function checkin_booking(): void
{
    require_admin();
    verify_csrf();
    $bookingCode = strtoupper(trim($_POST['booking_code'] ?? ''));

    $stmt = db()->prepare('SELECT b.*, p.method AS payment_method FROM bookings b LEFT JOIN payments p ON p.booking_id = b.id WHERE b.booking_code = :booking_code LIMIT 1');
    $stmt->execute(['booking_code' => $bookingCode]);
    $booking = $stmt->fetch();

    if (!$booking) {
        flash('error', 'Kode booking tidak ditemukan.');
        redirect(url('admin-checkin'));
    }
    if ($booking['status'] === 'cancelled') {
        flash('error', 'Check-in ditolak. Booking ini sudah dibatalkan.');
        redirect(url('admin-checkin', ['code' => $bookingCode]));
    }
    if ($booking['checkin_status'] === 'checked_in') {
        flash('error', 'Tamu dengan kode tersebut sudah check-in.');
        redirect(url('admin-checkin', ['code' => $bookingCode]));
    }

    // Jika metode pembayaran Tunai (Cash) dan belum lunas, admin menerima pembayaran tunai di tempat
    if ($booking['payment_method'] === 'cash' && $booking['payment_status'] !== 'paid') {
        db()->prepare("UPDATE payments SET status = 'paid', paid_at = NOW() WHERE booking_id = :id")->execute(['id' => $booking['id']]);
        db()->prepare("UPDATE bookings SET payment_status = 'paid' WHERE id = :id")->execute(['id' => $booking['id']]);
        $booking['payment_status'] = 'paid';
    }

    if ($booking['payment_status'] !== 'paid') {
        flash('error', 'Check-in ditolak. Pembayaran transfer bank belum lunas / belum diverifikasi.');
        redirect(url('admin-checkin', ['code' => $bookingCode]));
    }

    $update = db()->prepare("UPDATE bookings SET checkin_status = 'checked_in', checked_in_at = NOW(), status = 'completed' WHERE id = :id");
    $update->execute(['id' => $booking['id']]);
    
    $methodLabel = ($booking['payment_method'] === 'cash') ? 'Tunai / Cash (Bayar di Tempat)' : (($booking['payment_method'] === 'qris') ? 'QRIS' : 'Transfer Bank');
    flash('success', 'Check-in berhasil! Tamu metode pembayaran: ' . $methodLabel . '. Silakan dipersilakan masuk.');
    redirect(url('admin-checkin', ['code' => $bookingCode]));
}

function update_booking_by_admin(): void
{
    require_admin();
    verify_csrf();
    $id = (int) ($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $paymentStatus = $_POST['payment_status'] ?? 'unpaid';
    $allowedStatus = ['pending', 'confirmed', 'completed', 'cancelled'];
    $allowedPayment = ['unpaid', 'waiting_verification', 'paid', 'rejected'];

    if (!in_array($status, $allowedStatus, true) || !in_array($paymentStatus, $allowedPayment, true)) {
        flash('error', 'Status tidak valid.');
        redirect(url('admin-bookings'));
    }

    $stmt = db()->prepare('UPDATE bookings SET status = :status, payment_status = :payment_status WHERE id = :id');
    $stmt->execute(['status' => $status, 'payment_status' => $paymentStatus, 'id' => $id]);
    db()->prepare('UPDATE payments SET status = :status WHERE booking_id = :id')->execute(['status' => $paymentStatus, 'id' => $id]);
    flash('success', 'Status booking berhasil diperbarui.');
    redirect(url('admin-bookings'));
}
