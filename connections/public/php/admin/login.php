<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
if (!empty($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }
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
            header('Location: index.php'); exit;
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
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Вход администратора — ВКС</title><link rel="stylesheet" href="/css/style.css"><link rel="stylesheet" href="/css/auth.css"></head><body class="page-inner"><main class="auth-section"><div class="container"><section class="auth-card"><span class="eyebrow">АДМИНИСТРИРОВАНИЕ</span><h1>Вход в админ-панель</h1><?php if ($setupMissing): ?><p class="auth-message">Пароль администратора ещё не настроен. Откройте README и задайте хеш в app/config/app.php.</p><?php endif; ?><?php if ($error): ?><p class="auth-message error"><?=e($error)?></p><?php endif; ?><form class="auth-form" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Логин<input name="username" required autocomplete="username"></label><label>Пароль<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-primary" type="submit" <?=$setupMissing?'disabled':''?>>Войти</button></form><div class="auth-links"><a href="../index.html">На сайт</a></div></section></div></main><script src="/js/main.js" defer></script></body></html>
