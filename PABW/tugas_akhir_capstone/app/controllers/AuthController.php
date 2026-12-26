<?php
declare(strict_types=1);

function login_user(): void
{
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        flash('error', 'Email dan password wajib diisi dengan benar.');
        redirect(url('login'));
    }

    $stmt = db()->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        flash('error', 'Email atau password salah.');
        redirect(url('login'));
    }

    if ($user['role'] !== 'admin') {
        flash('error', 'Login hanya tersedia untuk admin. Wisatawan dapat langsung melakukan booking tanpa akun.');
        redirect(url('login'));
    }

    unset($user['password']);
    session_regenerate_id(true);
    $_SESSION['user'] = $user;
    flash('success', 'Selamat datang, ' . $user['name'] . '!');
    redirect($user['role'] === 'admin' ? url('admin') : url('home'));
}

function register_user(): void
{
    flash('error', 'Akun wisatawan tidak diperlukan. Silakan booking sebagai tamu.');
    redirect(url('home'));
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    redirect(url('home'));
}
