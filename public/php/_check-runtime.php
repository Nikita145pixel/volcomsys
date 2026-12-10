<?php
declare(strict_types=1);

// Временная диагностика только для локального компьютера. Удалите файл после проверки.
$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Доступ разрешён только с этого компьютера.');
}

require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');

echo "VOLCOMSYS LOCAL DIAGNOSTICS\n";
echo "=========================\n";
echo 'URL: ' . ($_SERVER['REQUEST_URI'] ?? 'unknown') . "\n";
echo 'SCRIPT_FILENAME: ' . ($_SERVER['SCRIPT_FILENAME'] ?? 'unknown') . "\n";
echo 'DIAGNOSTIC_FILE: ' . __FILE__ . "\n";
echo 'DOCUMENT_ROOT: ' . ($_SERVER['DOCUMENT_ROOT'] ?? 'unknown') . "\n";
echo 'APP_ROOT: ' . APP_ROOT . "\n";
echo 'PHP_VERSION: ' . PHP_VERSION . "\n";
echo 'PHP_SAPI: ' . PHP_SAPI . "\n";
echo 'pdo_mysql: ' . (extension_loaded('pdo_mysql') ? 'OK' : 'NOT LOADED') . "\n";
echo 'PDO_DRIVERS: ' . implode(', ', PDO::getAvailableDrivers()) . "\n";
echo 'DB_HOST: ' . DB_HOST . "\n";
echo 'DB_PORT: ' . (string) (defined('DB_PORT') ? DB_PORT : 3306) . "\n";
echo 'DB_NAME: ' . DB_NAME . "\n\n";

if (!extension_loaded('pdo_mysql')) {
    echo "RESULT: PHP extension pdo_mysql is not enabled in the web PHP module.\n";
    exit;
}

try {
    $pdo = db();
    $info = $pdo->query('SELECT DATABASE() AS db_name, VERSION() AS server_version')->fetch();
    $pdo->query('SELECT COUNT(*) FROM users');
    echo "RESULT: DATABASE CONNECTION OK\n";
    echo 'CONNECTED_DATABASE: ' . $info['db_name'] . "\n";
    echo 'MARIADB_VERSION: ' . $info['server_version'] . "\n";
    echo "USERS_TABLE: accessible\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo "RESULT: DATABASE CONNECTION FAILED\n";
    echo 'ERROR_CLASS: ' . get_class($e) . "\n";
    echo 'ERROR_MESSAGE: ' . $e->getMessage() . "\n";
    error_log('[VOLCOMSYS DIAGNOSTIC] ' . get_class($e) . ': ' . $e->getMessage());
}
