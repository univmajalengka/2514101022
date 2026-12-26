<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/BookingController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';

$action = $_POST['action'] ?? $_GET['action'] ?? null;
try {
    switch ($action) {
        case 'login': login_user(); break;
        case 'register': register_user(); break;
        case 'logout': logout_user(); break;
        case 'create_booking': create_booking(); break;
        case 'upload_payment': upload_payment_proof(); break;
        case 'save_destination': save_destination(); break;
        case 'delete_destination': delete_destination(); break;
        case 'delete_booking': delete_booking(); break;
        case 'update_booking': update_booking_by_admin(); break;
        case 'checkin_booking': checkin_booking(); break;
    }

    $page = $_GET['page'] ?? 'home';
    $allowedPages = ['home', 'destinations', 'destination', 'login', 'booking', 'booking-detail', 'admin', 'admin-destinations', 'admin-bookings', 'admin-checkin'];
    if (!in_array($page, $allowedPages, true)) {
        $page = 'home';
    }

    if (in_array($page, ['admin', 'admin-destinations', 'admin-bookings'], true)) {
        require_admin();
    }

    $pdo = db();
    $data = [];

    if (in_array($page, ['home', 'destinations'], true)) {
        $stmt = $pdo->query('SELECT * FROM destinations WHERE is_active = 1 ORDER BY id DESC');
        $data['destinations'] = $stmt->fetchAll();
    }

    if ($page === 'destination' || $page === 'booking') {
        $id = (int) ($_GET['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT d.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.id) AS review_count FROM destinations d LEFT JOIN reviews r ON r.destination_id = d.id AND r.is_visible = 1 WHERE d.id = :id AND d.is_active = 1 GROUP BY d.id');
        $stmt->execute(['id' => $id]);
        $data['destination'] = $stmt->fetch();
        if (!$data['destination']) {
            flash('error', 'Destinasi tidak ditemukan.');
            redirect(url('destinations'));
        }
    }

    if ($page === 'destination') {
        $stmt = $pdo->prepare('SELECT r.*, u.name AS user_name FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.destination_id = :id AND r.is_visible = 1 ORDER BY r.created_at DESC');
        $stmt->execute(['id' => $data['destination']['id']]);
        $data['reviews'] = $stmt->fetchAll();
    }

    if ($page === 'booking-detail') {
        $stmt = $pdo->prepare('SELECT b.*, d.name AS destination_name, d.image, p.proof_path, p.method FROM bookings b JOIN destinations d ON d.id = b.destination_id LEFT JOIN payments p ON p.booking_id = b.id WHERE b.booking_code = :code');
        $stmt->execute(['code' => trim($_GET['code'] ?? '')]);
        $data['booking'] = $stmt->fetch();
        if (!$data['booking']) {
            flash('error', 'Booking tidak ditemukan.');
            redirect(url('home'));
        }
    }

    if ($page === 'admin') {
        $data['stats'] = [
            'destinations' => (int) $pdo->query('SELECT COUNT(*) FROM destinations WHERE is_active = 1')->fetchColumn(),
            'users' => (int) $pdo->query('SELECT COUNT(DISTINCT guest_email) FROM bookings')->fetchColumn(),
            'bookings' => (int) $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
            'revenue' => (float) $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE payment_status = 'paid'")->fetchColumn(),
        ];
    }

    if ($page === 'admin-destinations') {
        $data['destinations'] = $pdo->query('SELECT * FROM destinations ORDER BY is_active DESC, id DESC')->fetchAll();
        $editId = (int) ($_GET['edit'] ?? 0);
        if ($editId) {
            $stmt = $pdo->prepare('SELECT * FROM destinations WHERE id = :id');
            $stmt->execute(['id' => $editId]);
            $data['editDestination'] = $stmt->fetch();
        }
    }

    if ($page === 'admin-bookings') {
        $data['bookings'] = $pdo->query('SELECT b.*, COALESCE(b.guest_name, u.name) AS user_name, COALESCE(b.guest_email, u.email) AS email, d.name AS destination_name, p.proof_path FROM bookings b LEFT JOIN users u ON u.id = b.user_id JOIN destinations d ON d.id = b.destination_id LEFT JOIN payments p ON p.booking_id = b.id ORDER BY b.created_at DESC')->fetchAll();
    }

    if ($page === 'admin-checkin' && !empty($_GET['code'])) {
        $stmt = $pdo->prepare('SELECT b.*, d.name AS destination_name, p.method AS payment_method FROM bookings b JOIN destinations d ON d.id = b.destination_id LEFT JOIN payments p ON p.booking_id = b.id WHERE b.booking_code = :code LIMIT 1');
        $stmt->execute(['code' => strtoupper(trim($_GET['code']))]);
        $data['checkinBooking'] = $stmt->fetch();
    }

    $pageTitles = [
        'home' => 'Beranda',
        'destinations' => 'Destinasi',
        'destination' => $data['destination']['name'] ?? 'Detail Destinasi',
        'login' => 'Masuk',
        'register' => 'Daftar',
        'booking' => 'Booking',
        'booking-detail' => 'Detail Booking',
        'admin' => 'Dashboard Admin',
        'admin-destinations' => 'Kelola Destinasi',
        'admin-bookings' => 'Kelola Booking',
        'admin-checkin' => 'Check-in Tamu',
    ];
    $pageTitle = $pageTitles[$page] ?? APP_NAME;
    $view = __DIR__ . '/app/views/' . $page . '.php';
    if (!is_file($view)) {
        $view = __DIR__ . '/app/views/home.php';
    }
    require __DIR__ . '/app/views/layout/header.php';
    require $view;
    require __DIR__ . '/app/views/layout/footer.php';
} catch (Throwable $exception) {
    http_response_code(500);
    $dbMessage = str_contains($exception->getMessage(), 'Unknown database') || str_contains($exception->getMessage(), 'Connection refused')
        ? 'Database belum terhubung. Buat database sesuai database/schema.sql, lalu periksa konfigurasi di config/config.php.'
        : $exception->getMessage();
    require __DIR__ . '/app/views/layout/header.php';
    echo '<main class="container page-section"><div class="alert error">' . e($dbMessage) . '</div></main>';
    require __DIR__ . '/app/views/layout/footer.php';
}
