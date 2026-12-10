<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$validToken = preg_match('/^[a-f0-9]{64}$/', $token) === 1;
$tokenRow = null;
if ($validToken) {
    $stmt = db()->prepare('SELECT id,user_id FROM password_reset_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
    $stmt->execute([hash('sha256', $token)]);
    $tokenRow = $stmt->fetch() ?: null;
}
$error = '';
$done = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = (string)($_POST['password'] ?? '');
    if (!$tokenRow) {
        $error = 'Ссылка недействительна или срок её действия истёк.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Пароль должен содержать от 8 до 72 символов.';
    } else {
        db()->beginTransaction();
        try {
            db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), (int)$tokenRow['user_id']]);
            db()->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL')->execute([(int)$tokenRow['user_id']]);
            db()->commit();
            $done = true;
        } catch (Throwable $exception) {
            db()->rollBack();
            error_log($exception->getMessage());
            $error = 'Не удалось изменить пароль. Попробуйте позже.';
        }
    }
}
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png"><title>Новый пароль — ВКС</title><link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/finish.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head><body class="page-inner"><main class="auth-section"><div class="container"><a class="brand auth-brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную"><img class="brand-logo" src="/public/images/rks-togliatti-logo.png" width="1040" height="260" alt="Волжские коммунальные системы" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"></a><section class="auth-card"><h1>Новый пароль</h1><?php if ($done): ?><p class="auth-message success">Пароль изменён. Теперь можно войти.</p><div class="auth-links"><a href="/public/php/login.php">Перейти ко входу</a></div><?php elseif (!$tokenRow): ?><p class="auth-message error">Ссылка недействительна или срок её действия истёк. Запросите восстановление ещё раз.</p><div class="auth-links"><a href="/public/php/forgot-password.php">Запросить новую ссылку</a></div><?php else: ?><p class="auth-lead">Придумайте новый пароль (от 8 символов).</p><?php if ($error): ?><p class="auth-message error"><?=e($error)?></p><?php endif; ?><form class="auth-form" method="post" data-client-validation><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="token" value="<?=e($token)?>"><label>Новый пароль<input type="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password"></label><button class="btn btn-primary" type="submit">Сохранить пароль</button></form><?php endif; ?></section></div></main><script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
