<?php $pageTitle = 'Booking ' . $data['destination']['name']; $destination = $data['destination']; ?>
<main class="container page-section narrow"><a class="back-link" href="<?= url('destination', ['id' => $destination['id']]) ?>">← Kembali ke detail</a><div class="booking-layout"><div><p class="eyebrow">Form Booking</p><h1><?= e($destination['name']) ?></h1><p class="location">📍 <?= e($destination['location']) ?></p><p><?= e($destination['description']) ?></p></div><div class="booking-card"><h2>Pesan tiket</h2><form method="post" class="form-grid" data-booking-form data-price="<?= (int) $destination['price'] ?>"><input type="hidden" name="action" value="create_booking"><input type="hidden" name="_csrf" value="<?= csrf_token() ?>"><input type="hidden" name="destination_id" value="<?= (int) $destination['id'] ?>"><label>Nama pemesan<input type="text" name="guest_name" required autocomplete="name"></label><label>Email pemesan<input type="email" name="guest_email" required autocomplete="email"></label><label>Nomor telepon<input type="text" name="phone" required autocomplete="tel"><small>Nomor ini digunakan untuk konfirmasi booking.</small></label><label>Tanggal kunjungan<input type="date" name="visit_date" min="<?= date('Y-m-d') ?>" required></label><label>Jumlah tiket<input type="number" name="quantity" value="1" min="1" max="20" required data-quantity></label>
<label>Metode Pembayaran
    <select name="payment_method" required>
        <option value="bank_transfer">Transfer Bank</option>
        <option value="qris">QRIS (Scan & Bayar)</option>
        <option value="cash">Tunai (Bayar di Tempat)</option>
    </select>
</label>
<div class="total-row"><span>Total</span><strong data-total><?= rupiah((int) $destination['price']) ?></strong></div>
<button class="button" type="submit">Lanjutkan Booking</button>
</form><small>Kuota harian: <?= (int) $destination['capacity'] ?> orang. Pembayaran dapat dilakukan melalui transfer bank (diverifikasi admin), QRIS (diverifikasi admin), atau tunai di tempat.</small></div></div></main>
