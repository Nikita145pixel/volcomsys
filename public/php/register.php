<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
if (current_user()) { header('Location: /public/php/dashboard.php'); exit; }

$error = '';
$accountType = (($_POST['account_type'] ?? 'individual') === 'legal') ? 'legal' : 'individual';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $organization = trim((string)($_POST['organization_name'] ?? ''));
    $inn = preg_replace('/\D+/', '', (string)($_POST['inn'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if (text_length($name) < 2 || text_length($name) > 150 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 ||
        strlen($password) < 8 || strlen($password) > 72 ||
        text_length($phone) > 40 ||
        ($accountType === 'legal' && ($organization === '' || !in_array(strlen($inn), [10,12], true)))) {
        $error = 'Проверьте заполнение полей. Пароль должен быть не короче 8 символов. Для организации укажите название и ИНН из 10 или 12 цифр.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users (full_name,email,phone,account_type,organization_name,inn,password_hash) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([
                $name, $email, $phone !== '' ? $phone : null, $accountType,
                $accountType === 'legal' ? $organization : null,
                $accountType === 'legal' ? $inn : null,
                password_hash($password, PASSWORD_DEFAULT)
            ]);
            $userId = (int)db()->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            notify_admin('Новая регистрация на сайте ВКС',
                "Новая регистрация\nФИО: {$name}\nEmail: {$email}\nТип аккаунта: {$accountType}\nДата: " . date('d.m.Y H:i'));
            header('Location: /public/php/dashboard.php');
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $error = 'Аккаунт с таким email уже существует. Попробуйте войти.';
            } else {
                error_log($exception->getMessage());
                $error = 'Не удалось создать аккаунт. Проверьте подключение к базе данных.';
            }
        }
    }
}
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png"><title>Регистрация — ВКС</title><link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/register.css"><link rel="stylesheet" href="/public/css/finish.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head><body class="page-inner page-register"><main class="auth-section"><div class="container"><a class="brand auth-brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную"><img class="brand-logo" src="/public/images/rks-togliatti-logo.png" width="1040" height="260" alt="Волжские коммунальные системы" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"></a><section class="auth-card"><span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Регистрация</h1><p class="auth-lead">Создайте аккаунт, чтобы отправлять обращения и отслеживать их статус.</p>
<?php if ($error !== ''): ?><p class="auth-message error" role="alert"><?=e($error)?></p><?php endif; ?>
<form class="auth-form" method="post" data-client-validation><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Тип аккаунта<select name="account_type" id="account-type" data-account-type-toggle><option value="individual" <?=$accountType==='individual'?'selected':''?>>Физическое лицо</option><option value="legal" <?=$accountType==='legal'?'selected':''?>>Юридическое лицо / ИП</option></select></label>
<label>ФИО<input name="full_name" value="<?=e((string)($_POST['full_name']??''))?>" autocomplete="name" required maxlength="150"></label>
<label>Email<input type="email" name="email" value="<?=e((string)($_POST['email']??''))?>" autocomplete="email" required maxlength="190"></label>
<label>Телефон <span class="auth-note">(необязательно)</span><input name="phone" value="<?=e((string)($_POST['phone']??''))?>" autocomplete="tel" maxlength="40"></label>
<div id="legal-fields" data-account-type-fields>
<label>Название организации<input name="organization_name" value="<?=e((string)($_POST['organization_name']??''))?>" maxlength="190"></label>
<label>ИНН организации<input name="inn" value="<?=e((string)($_POST['inn']??''))?>" inputmode="numeric" maxlength="12"></label>
</div>
<label>Пароль<input type="password" name="password" autocomplete="new-password" required minlength="8" maxlength="72"></label>
<button class="btn btn-primary" type="submit">Зарегистрироваться</button></form>
<div class="auth-links"><a href="/public/php/login.php">Уже есть аккаунт? Войти</a><a href="/public/php/account.php">Назад</a></div></section></div></main>
<script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
