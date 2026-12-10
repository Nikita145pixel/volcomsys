<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = db()->prepare('SELECT id, full_name FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) {
            $rawToken = bin2hex(random_bytes(32));
            $hash = hash('sha256', $rawToken);
            db()->prepare('DELETE FROM password_reset_tokens WHERE user_id = ? AND used_at IS NULL')->execute([(int)$user['id']]);
            $insert = db()->prepare('INSERT INTO password_reset_tokens (user_id, token_hash, expires_at) VALUES (?,?,DATE_ADD(NOW(), INTERVAL 1 HOUR))');
            $insert->execute([(int)$user['id'], $hash]);
            $url = rtrim(APP_URL, '/') . '/reset-password.php?token=' . urlencode($rawToken);
            send_email($email, 'Восстановление пароля — ВКС',
                "Здравствуйте, {$user['full_name']}!\n\nДля создания нового пароля откройте ссылку в течение одного часа:\n{$url}\n\nЕсли вы не запрашивали восстановление, просто проигнорируйте письмо.");
        }
    }
    $sent = true;
}
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Восстановление пароля — ВКС</title><link rel="stylesheet" href="/css/style.css"><link rel="stylesheet" href="/css/auth.css"></head><body class="page-inner"><main class="auth-section"><div class="container"><section class="auth-card"><h1>Восстановление пароля</h1><?php if ($sent): ?><p class="auth-message">Если аккаунт с таким адресом существует, инструкция отправлена на email при настроенной SMTP-почте. Проверьте также папку «Спам».</p><?php else: ?><p class="auth-lead">Укажите email, использованный при регистрации.</p><form class="auth-form" method="post" data-client-validation><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Email<input type="email" name="email" required maxlength="190" autocomplete="email"></label><button class="btn btn-primary" type="submit">Отправить инструкцию</button></form><?php endif; ?><div class="auth-links"><a href="login.php">Назад ко входу</a></div></section></div></main><script src="/js/main.js" defer></script></body></html>
