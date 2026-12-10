<?php
// Диагностическая страница доступна только с этого компьютера.
$remoteAddress = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
$localAddresses = ['127.0.0.1', '::1', '::ffff:127.0.0.1'];
if (!in_array($remoteAddress, $localAddresses, true)) {
    http_response_code(404);
    exit('Страница не найдена.');
}

require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

$message = '';
$messageType = '';
$recipient = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $recipient = trim((string) ($_POST['recipient'] ?? ''));

    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || strlen($recipient) > 190) {
        $message = 'Укажи корректный адрес электронной почты.';
        $messageType = 'error';
    } else {
        $wasSent = send_email(
            $recipient,
            'Проверка почты сайта ВКС',
            "Это тестовое письмо. Если ты получил его, SMTP-отправка сайта работает.\n\nСайт: " . APP_URL
        );

        if ($wasSent) {
            $message = 'Почтовый сервер принял тестовое письмо. Проверь входящие сообщения и папку «Спам».';
            $messageType = 'success';
        } else {
            $message = 'Отправка не удалась. Подробная причина записана в storage/logs/php-error.log. Пароль и другие секретные данные на этой странице не показываются.';
            $messageType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png">
    <title>Проверка почты — ВКС</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/finish.css">
<link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head>
<body class="page-inner">
<main class="auth-section">
    <div class="container">
        <section class="auth-card">
            <span class="eyebrow">ЛОКАЛЬНАЯ ДИАГНОСТИКА</span>
            <h1>Проверка отправки почты</h1>
            <p class="auth-lead">Страница доступна только с компьютера, на котором запущен OpenServer. Укажи адрес, на который нужно отправить одно тестовое письмо.</p>
            <?php if ($message !== ''): ?>
                <p class="auth-message <?= $messageType === 'success' ? 'success' : 'error' ?>" role="status"><?= e($message) ?></p>
            <?php endif; ?>
            <form class="auth-form" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>Адрес получателя
                    <input type="email" name="recipient" value="<?= e($recipient) ?>" required maxlength="190" autocomplete="email">
                </label>
                <button class="btn btn-primary" type="submit">Отправить тестовое письмо</button>
            </form>
            <div class="auth-links"><a href="/public/html/index.html">Вернуться на главную</a></div>
        </section>
    </div>
</main>
<script src="/public/js/main.js" defer></script>
<script src="/public/js/site-ui.js?v=20261209b" defer></script></body>
</html>
