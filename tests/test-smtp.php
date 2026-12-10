<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found\n");
}

$projectRoot = dirname(__DIR__);
require_once $projectRoot . '/app/config/app.php';

$logDirectory = APP_ROOT . '/storage/logs';
if (!is_dir($logDirectory)) {
    @mkdir($logDirectory, 0775, true);
}
ini_set('log_errors', '1');
ini_set('error_log', $logDirectory . '/php-error.log');

require_once APP_ROOT . '/app/Services/Mailer.php';

$recipient = trim((string) ($argv[1] ?? ''));
if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Использование: php tests/test-smtp.php recipient@example.com\n");
    exit(2);
}

if (!extension_loaded('openssl')) {
    fwrite(STDERR, "ОШИБКА: в активном PHP не включено расширение OpenSSL.\n");
    exit(1);
}

$sent = \App\Services\Mailer::send(
    $recipient,
    'Проверка почты сайта ВКС',
    "Это тестовое письмо. Если оно получено, SMTP-отправка работает.\nСайт: " . APP_URL
);

if ($sent) {
    echo "OK: почтовый сервер принял тестовое письмо для {$recipient}. Проверьте также папку «Спам».\n";
    exit(0);
}

fwrite(STDERR, "ОШИБКА: письмо не отправлено. Откройте storage/logs/php-error.log и посмотрите последние строки.\n");
exit(1);
