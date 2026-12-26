<?php $pageTitle = 'Check-in Tamu'; $checkinBooking = $data['checkinBooking'] ?? null; ?>
<main class="container page-section narrow"><div class="admin-heading"><div><p class="eyebrow">Panel Admin</p><h1>Check-in tamu.</h1></div><a class="back-link" href="<?= url('admin') ?>">← Dashboard</a></div><div class="checkin-layout"><section class="checkin-card"><h2>Scan QR Code</h2><p>Arahkan kamera perangkat ke QR Code pada tiket tamu. Jika kamera tidak tersedia, gunakan form kode booking di bawah.</p><div id="qr-reader"></div><p id="scanner-status" class="form-note">Scanner membutuhkan izin kamera dan koneksi untuk memuat library.</p></section><section class="checkin-card"><h2>Masukkan kode manual</h2><form method="post" class="form-grid" id="checkin-form"><input type="hidden" name="action" value="checkin_booking"><input type="hidden" name="_csrf" value="<?= csrf_token() ?>"><label>Kode booking<input type="text" name="booking_code" value="<?= e($_GET['code'] ?? '') ?>" placeholder="Contoh: MJL-241224-A1B2C3" required autocapitalize="characters"></label><button class="button" type="submit">Validasi Check-in</button></form><?php if ($checkinBooking): ?>
<div class="checkin-result">
    <h3><?= e($checkinBooking['guest_name']) ?></h3>
    <p><?= e($checkinBooking['destination_name']) ?><br><?= date('d M Y', strtotime($checkinBooking['visit_date'])) ?> · <?= (int) $checkinBooking['quantity'] ?> tiket</p>
    <p>
        Metode Pembayaran: <strong><?= ($checkinBooking['payment_method'] ?? 'bank_transfer') === 'cash' ? 'Tunai / Cash (Bayar di Tempat)' : (($checkinBooking['payment_method'] ?? 'bank_transfer') === 'qris' ? 'QRIS' : 'Transfer Bank') ?></strong><br>
        Status Pembayaran: <strong><?= e(ucwords(str_replace('_', ' ', $checkinBooking['payment_status']))) ?></strong><br>
        Status Check-in: <strong><?= e(ucwords(str_replace('_', ' ', $checkinBooking['checkin_status']))) ?></strong>
    </p>
    <?php if (!empty($checkinBooking['checked_in_at'])): ?>
        <small>Waktu check-in: <?= date('d M Y H:i', strtotime($checkinBooking['checked_in_at'])) ?></small>
    <?php endif; ?>
</div>
<?php endif; ?></section></div></main>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
(() => {
  const reader = document.getElementById('qr-reader');
  const status = document.getElementById('scanner-status');
  const form = document.getElementById('checkin-form');
  const input = form?.querySelector('[name="booking_code"]');
  if (!reader || typeof Html5QrcodeScanner === 'undefined') return;
  const scanner = new Html5QrcodeScanner('qr-reader', { fps: 10, qrbox: { width: 220, height: 220 } }, false);
  scanner.render((decodedText) => {
    const code = decodedText.trim().toUpperCase();
    if (code.startsWith('MJL-') && input) {
      input.value = code;
      status.textContent = 'QR terbaca. Memproses check-in...';
      scanner.clear().finally(() => form.submit());
    } else {
      status.textContent = 'QR tidak berisi kode booking Wisata Majalengka.';
    }
  }, () => {});
})();
</script>
