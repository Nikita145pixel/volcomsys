<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';

$checks = [
    'PHP version >= 8.0' => version_compare(PHP_VERSION, '8.0.0', '>='),
    'PDO extension' => extension_loaded('pdo'),
    'PDO MySQL extension (pdo_mysql)' => extension_loaded('pdo_mysql'),
    'OpenSSL extension' => extension_loaded('openssl'),
    'Storage directory writable' => is_writable(APP_ROOT.'/storage/logs'),
];
foreach ($checks as $label => $ok) {
    printf("[%s] %s\n", $ok ? 'OK' : 'FAIL', $label);
}
printf("PHP: %s (%s)\n", PHP_VERSION, PHP_SAPI);
printf("DB host: %s\nDB port: %s\nDB name: %s\n", DB_HOST, (string) DB_PORT, DB_NAME);
printf("PDO drivers: %s\n", implode(', ', PDO::getAvailableDrivers()));

if (!extension_loaded('pdo_mysql')) {
    echo "[FAIL] В этом PHP не загружено расширение pdo_mysql.\n";
    exit(1);
}

try {
    $result = db()->query('SELECT DATABASE() AS db_name, VERSION() AS server_version')->fetch();
    printf("[OK] MariaDB connection: %s; server: %s\n", $result['db_name'], $result['server_version']);
    db()->query('SELECT COUNT(*) FROM users');
    echo "[OK] Table users is accessible\n";
} catch (Throwable $e) {
    printf("[FAIL] Database check: %s: %s\n", get_class($e), $e->getMessage());
    exit(1);
}
