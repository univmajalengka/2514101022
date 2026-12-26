<?php $pageTitle = 'Detail Booking'; $booking = $data['booking']; ?>
<main class="container page-section narrow"><a class="back-link" href="<?= url('destinations') ?>">← Kembali ke destinasi</a><div class="ticket"><div class="ticket-head"><div><p class="eyebrow">Kode Booking</p><h1><?= e($booking['booking_code']) ?></h1></div><span class="status <?= e($booking['status']) ?>"><?= e(ucwords(str_replace('_', ' ', $booking['status']))) ?></span></div><div class="ticket-body"><img src="<?= asset($booking['image']) ?>" alt="<?= e($booking['destination_name']) ?>"><div><h2><?= e($booking['destination_name']) ?></h2><p>Tanggal kunjungan: <strong><?= date('d M Y', strtotime($booking['visit_date'])) ?></strong></p><p>Jumlah tiket: <strong><?= (int) $booking['quantity'] ?> orang</strong></p><p>Total: <strong><?= rupiah((int) $booking['total_price']) ?></strong></p><p>Status pembayaran: <strong><?= e(ucwords(str_replace('_', ' ', $booking['payment_status']))) ?></strong></p></div></div><div class="qr-panel"><div><h3>QR Code Check-in</h3><p>Tunjukkan QR Code ini kepada petugas saat datang. Simpan juga kode booking kamu sebagai cadangan.</p><div id="booking-qr" data-qr="<?= e($booking['booking_code']) ?>"></div><button class="button small" type="button" onclick="window.print()">Cetak Tiket</button></div><div class="qr-code-text"><small>Kode booking</small><strong><?= e($booking['booking_code']) ?></strong><small>Status check-in</small><strong><?= e(ucwords(str_replace('_', ' ', $booking['checkin_status'] ?? 'not_checked_in'))) ?></strong></div></div><?php if ($booking['payment_status'] !== 'paid' && $booking['payment_status'] !== 'waiting_verification'): ?>
<div class="payment-box">
    <?php if ($booking['method'] === 'qris'): ?>
        <h3>Pembayaran QRIS</h3>
        <p>Silakan scan QRIS di bawah ini untuk membayar <strong><?= rupiah((int) $booking['total_price']) ?></strong>.</p>
        <img src="<?= asset('assets/img/qris-wisata.jpg') ?>" alt="QRIS Wisata Majalengka" style="max-width: 300px; margin: 10px 0;">
        <p>Setelah membayar, unggah bukti screenshot pembayaran kamu.</p>
    <?php else: ?>
        <h3>Upload bukti pembayaran</h3>
        <p>Transfer ke <strong>Bank Majalengka · 1234567890 · Wisata Majalengka</strong>, lalu unggah bukti pembayaran JPG/PNG/WEBP maksimal 5 MB.</p>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="upload_payment">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="booking_code" value="<?= e($booking['booking_code']) ?>">
        <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required>
        <button class="button small" type="submit">Kirim Bukti</button>
    </form>
</div>
<?php elseif ($booking['payment_status'] === 'waiting_verification'): ?>
    <div class="alert success">Bukti pembayaran sudah diterima dan sedang diverifikasi admin.</div>
<?php endif; ?></div></main>
