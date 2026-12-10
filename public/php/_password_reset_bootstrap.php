<?php
declare(strict_types=1);

// Shared bootstrap for the two password-reset endpoints.
$projectRoot = dirname(__DIR__, 2);
$configFile = $projectRoot . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'app.php';

if (!is_file($configFile)) {
    http_response_code(500);
    exit('Не найден файл настроек приложения.');
}

require_once $configFile;

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

if (!defined('APP_ROOT')) {
    define('APP_ROOT', $projectRoot);
}

function passwordResetPdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $constant) {
        if (!defined($constant)) {
            throw new RuntimeException('Не задан параметр подключения к базе данных: ' . $constant);
        }
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        (string) DB_HOST,
        (int) DB_PORT,
        (string) DB_NAME
    );

    $pdo = new PDO($dsn, (string) DB_USER, (string) DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function passwordResetH(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function passwordResetCsrfToken(): string
{
    if (empty($_SESSION['password_reset_csrf']) || !is_string($_SESSION['password_reset_csrf'])) {
        $_SESSION['password_reset_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['password_reset_csrf'];
}

function passwordResetCheckCsrf(?string $submitted): bool
{
    return is_string($submitted)
        && isset($_SESSION['password_reset_csrf'])
        && is_string($_SESSION['password_reset_csrf'])
        && hash_equals($_SESSION['password_reset_csrf'], $submitted);
}

function passwordResetBaseUrl(): string
{
    if (!defined('APP_URL') || trim((string) APP_URL) === '') {
        throw new RuntimeException('В app/config/app.php не задан APP_URL.');
    }
    return rtrim((string) APP_URL, '/');
}

function passwordResetPageStart(string $title): void
{
    $safeTitle = passwordResetH($title);
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png">';
    echo '<title>' . $safeTitle . '</title>';
    echo '<style>
      *{box-sizing:border-box}body{margin:0;padding:28px 16px;background:#f3f5f7;color:#20242a;font:16px/1.5 Arial,sans-serif}
      .wrap{max-width:480px;margin:7vh auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.07)}
      h1{font-size:24px;margin:0 0 14px}p{margin:0 0 16px}.field{margin:18px 0}label{display:block;font-weight:600;margin-bottom:7px}
      input{display:block;width:100%;padding:12px;border:1px solid #c9d0d7;border-radius:7px;font:inherit}
      button,.button{display:inline-block;border:0;border-radius:7px;padding:12px 18px;background:#1769aa;color:#fff;text-decoration:none;font:inherit;cursor:pointer}
      .notice{padding:12px 14px;margin:16px 0;background:#eef5fb;border-radius:7px}.error{background:#fff0f0;color:#8b1e1e}
      .muted{color:#65717d;font-size:14px}.actions{margin-top:20px}
    </style><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css"></head><body><main class="wrap">';
    echo '<h1>' . $safeTitle . '</h1>';
}

function passwordResetPageEnd(): void
{
    echo '</main><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>';
}
