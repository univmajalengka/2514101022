<?php $pageTitle = 'Beranda'; ?>
<section class="hero page-section">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Alam · Air · Gunung</p>
            <h1>Rencanakan perjalanan terbaikmu di Majalengka.</h1>
            <p class="lead">Temukan destinasi alam, cek informasi kunjungan, dan pesan tiket wisata dalam satu platform.</p>
            <div class="actions"><a class="button" href="<?= url('destinations') ?>">Jelajahi Destinasi</a><a class="button ghost" href="#tentang">Kenali Majalengka</a></div>
        </div>
        <figure class="image-frame hero-image"><img src="<?= asset('assets/img/majalengka-icon-sunset.jpg') ?>" alt="Pemandangan Majalengka"></figure>
    </div>
</section>
<section class="page-section" id="tentang">
    <div class="container about-grid">
        <div><p class="eyebrow">Tentang Majalengka</p><h2>Ruang alam yang sejuk di kaki Ciremai.</h2><p>Majalengka menawarkan perbukitan, air terjun, dan kawasan hutan yang mudah dijangkau dari berbagai kota di Jawa Barat. Gunakan platform ini untuk menemukan destinasi dan mengatur kunjungan dengan lebih praktis.</p></div>
        <div class="feature-list"><article><strong>Destinasi terkurasi</strong><p>Informasi singkat, foto, lokasi, dan aktivitas yang cocok.</p></article><article><strong>Booking praktis</strong><p>Pilih tanggal dan jumlah tiket tanpa harus datang lebih dulu.</p></article></div>
    </div>
</section>
<section class="page-section destinations-section">
    <div class="container"><div class="section-heading"><p class="eyebrow">Pilihan Destinasi</p><h2>Mulai petualanganmu.</h2></div><div class="card-grid">
        <?php foreach (array_slice($data['destinations'] ?? [], 0, 3) as $destination): ?>
            <?php require __DIR__ . '/partials/destination-card.php'; ?>
        <?php endforeach; ?>
    </div><a class="text-link" href="<?= url('destinations') ?>">Lihat semua destinasi →</a></div>
</section>
<section class="page-section tips-section" id="tips"><div class="container"><p class="eyebrow">Tips Berkunjung</p><h2>Persiapan singkat sebelum berangkat.</h2><div class="tips-grid"><article><h3>Cek cuaca</h3><p>Hindari perjalanan ke curug atau jalur gunung saat hujan deras.</p></article><article><h3>Datang lebih pagi</h3><p>Pagi biasanya lebih sejuk, sepi, dan cocok untuk foto.</p></article><article><h3>Bawa perlengkapan</h3><p>Gunakan alas kaki nyaman, air minum, dan pakaian cadangan.</p></article><article><h3>Jaga kebersihan</h3><p>Bawa kembali sampah dan ikuti aturan lokasi wisata.</p></article></div></div></section>
