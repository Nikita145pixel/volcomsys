<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
if (!empty($_SESSION['admin_logged_in'])) { header('Location: /public/php/admin/index.php'); exit; }
$error = '';
$setupMissing = ADMIN_PASSWORD_HASH === '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ($setupMissing) {
        $error = 'Сначала задайте ADMIN_PASSWORD_HASH в app/config/app.php по инструкции README.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $attempts = (int)($_SESSION['admin_login_attempts'] ?? 0);
        $blockedUntil = (int)($_SESSION['admin_blocked_until'] ?? 0);
        if ($blockedUntil > time()) {
            $error = 'Слишком много попыток. Подождите 15 минут.';
        } elseif (hash_equals(ADMIN_USERNAME, $username) && password_verify($password, ADMIN_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            unset($_SESSION['admin_login_attempts'], $_SESSION['admin_blocked_until']);
            header('Location: /public/php/admin/index.php'); exit;
        } else {
            $attempts++;
            $_SESSION['admin_login_attempts'] = $attempts;
            if ($attempts >= 5) {
                $_SESSION['admin_blocked_until'] = time() + 900;
                $_SESSION['admin_login_attempts'] = 0;
            }
            $error = 'Неверный логин или пароль.';
        }
    }
}
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png"><title>Вход администратора — ВКС</title><link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/finish.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head><body class="page-inner"><main class="auth-section"><div class="container"><a class="brand auth-brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную"><img class="brand-logo" src="/public/images/rks-togliatti-logo.png" width="1040" height="260" alt="Волжские коммунальные системы" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"></a><section class="auth-card"><span class="eyebrow">АДМИНИСТРИРОВАНИЕ</span><h1>Вход в админ-панель</h1><?php if ($setupMissing): ?><p class="auth-message">Пароль администратора ещё не настроен. Откройте README и задайте хеш в app/config/app.php.</p><?php endif; ?><?php if ($error): ?><p class="auth-message error"><?=e($error)?></p><?php endif; ?><form class="auth-form" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Логин<input name="username" required autocomplete="username"></label><label>Пароль<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-primary" type="submit" <?=$setupMissing?'disabled':''?>>Войти</button></form><div class="auth-links"><a href="/public/html/index.html">На сайт</a></div></section></div></main><script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
