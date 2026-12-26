<article class="destination-card">
    <a class="card-image image-frame" href="<?= url('destination', ['id' => $destination['id']]) ?>"><img src="<?= asset($destination['image']) ?>" alt="<?= e($destination['name']) ?>"></a>
    <div class="card-body"><span class="category"><?= e(ucfirst($destination['category'])) ?></span><h3><a href="<?= url('destination', ['id' => $destination['id']]) ?>"><?= e($destination['name']) ?></a></h3><p class="location">📍 <?= e($destination['location']) ?></p><p><?= e($destination['description']) ?></p><div class="card-meta"><strong><?= rupiah((int) $destination['price']) ?></strong><span>/ orang</span></div><a class="button small" href="<?= url('destination', ['id' => $destination['id']]) ?>">Lihat Detail</a></div>
</article>
