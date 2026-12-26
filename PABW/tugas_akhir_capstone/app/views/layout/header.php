<?php
$user = current_user();
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal informasi dan booking wisata alam Majalengka.">
    <title><?= e($pageTitle) ?> · <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('public/css/app.css') ?>">
</head>
<body>
<header class="site-header">
    <nav class="nav container">
        <a class="brand" href="<?= url('home') ?>"><img src="<?= asset('assets/img/logomjl.jpg') ?>" alt="Logo Majalengka"><span>Wisata Majalengka</span></a>
        <button class="menu-toggle" type="button" aria-label="Buka menu" data-menu-toggle>☰</button>
        <div class="nav-links" data-menu>
            <a href="<?= url('home') ?>">Beranda</a>
            <a href="<?= url('destinations') ?>">Destinasi</a>
            <a href="<?= url('home') ?>#tips">Tips</a>
            <?php if ($user && $user['role'] === 'admin'): ?>
                <a href="<?= url('admin') ?>">Admin</a>
                <a href="<?= url('admin-checkin') ?>">Check-in</a>
                <form method="post" class="inline-form">
                    <input type="hidden" name="action" value="logout">
                    <button class="link-button" type="submit">Keluar Admin</button>
                </form>
            <?php else: ?>
                <a class="button small" href="<?= url('login') ?>">Login Admin</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<?php if ($message = flash('success')): ?><div class="container"><div class="alert success"><?= e($message) ?></div></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="container"><div class="alert error"><?= e($message) ?></div></div><?php endif; ?>
