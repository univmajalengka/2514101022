<?php
declare(strict_types=1);

define('APP_NAME', 'Wisata Majalengka');

// Support DATABASE_URL if present (e.g. from Supabase / Heroku / Vercel)
$databaseUrl = $_ENV['DATABASE_URL'] ?? getenv('DATABASE_URL') ?: '';
if (!empty($databaseUrl)) {
    $parsedUrl = parse_url($databaseUrl);
    if ($parsedUrl !== false) {
        $_ENV['DB_DRIVER'] = $_ENV['DB_DRIVER'] ?? 'pgsql';
        $_ENV['DB_HOST'] = $parsedUrl['host'] ?? '127.0.0.1';
        $_ENV['DB_PORT'] = $parsedUrl['port'] ?? '5432';
        $_ENV['DB_NAME'] = ltrim($parsedUrl['path'] ?? '', '/');
        $_ENV['DB_USER'] = $parsedUrl['user'] ?? 'postgres';
        $_ENV['DB_PASS'] = $parsedUrl['pass'] ?? '';
    }
}

define('DB_DRIVER', $_ENV['DB_DRIVER'] ?? getenv('DB_DRIVER') ?: 'mysql');
define('DB_HOST', $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: '3306');
define('DB_NAME', $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'wisata_majalengka');
define('DB_USER', $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?: '');
define('DB_SSLMODE', $_ENV['DB_SSLMODE'] ?? getenv('DB_SSLMODE') ?: 'require');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/database.php';
require_once dirname(__DIR__) . '/app/helpers.php';
