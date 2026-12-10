<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
if (current_user()) { header('Location: /public/php/dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $blockedUntil = (int)($_SESSION['user_login_blocked_until'] ?? 0);
    $attempts = (int)($_SESSION['user_login_attempts'] ?? 0);
    if ($blockedUntil > time()) {
        $error = 'Слишком много попыток входа. Подождите 15 минут.';
    } else {
        $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $record = $stmt->fetch();
        if ($record && password_verify($password, $record['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$record['id'];
            unset($_SESSION['user_login_attempts'], $_SESSION['user_login_blocked_until']);
            header('Location: /public/php/dashboard.php'); exit;
        }
        $attempts++;
        $_SESSION['user_login_attempts'] = $attempts;
        if ($attempts >= 5) { $_SESSION['user_login_blocked_until'] = time() + 900; $_SESSION['user_login_attempts'] = 0; }
        $error = 'Неверный email или пароль.';
    }
}
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png"><title>Вход — ВКС</title><link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/finish.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head><body class="page-inner"><main class="auth-section"><div class="container"><a class="brand auth-brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную"><img class="brand-logo" src="/public/images/rks-togliatti-logo.png" width="1040" height="260" alt="Волжские коммунальные системы" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"></a><section class="auth-card"><span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Вход</h1><p class="auth-lead">Введите email и пароль, которые использовали при регистрации.</p>
<?php if ($error !== ''): ?><p class="auth-message error" role="alert"><?=e($error)?></p><?php endif; ?>
<form class="auth-form" method="post" data-client-validation><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Email<input type="email" name="email" autocomplete="username" required maxlength="190"></label>
<label>Пароль<input type="password" name="password" autocomplete="current-password" required maxlength="72"></label>
<button class="btn btn-primary" type="submit">Войти</button></form>
<div class="auth-links"><a href="/public/php/register.php">Создать аккаунт</a><a href="/public/php/forgot-password.php">Забыли пароль?</a><a href="/public/php/account.php">Назад</a></div></section></div></main><script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
