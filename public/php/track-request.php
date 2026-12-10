<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

$result = null;
$error = '';
$numberValue = '';
$contactValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $numberValue = strtoupper(trim((string)($_POST['request_number'] ?? '')));
    $contactValue = trim((string)($_POST['contact'] ?? ''));
    $now = time();
    $attempts = $_SESSION['tracking_attempts'] ?? ['count' => 0, 'started' => $now];
    if (!is_array($attempts) || ($now - (int)($attempts['started'] ?? 0)) > 900) {
        $attempts = ['count' => 0, 'started' => $now];
    }
    if ((int)$attempts['count'] >= 8) {
        $error = 'Слишком много попыток. Попробуйте ещё раз через 15 минут.';
    } elseif (!preg_match('/^RKS-(20\d{2})-(\d{6,})$/', $numberValue, $match) || $contactValue === '' || text_length($contactValue) > 190) {
        $error = 'Не удалось найти обращение. Проверьте номер и контакт, указанный при отправке.';
        $attempts['count'] = (int)$attempts['count'] + 1;
    } else {
        $requestId = (int)$match[2];
        $year = (int)$match[1];
        $stmt = db()->prepare('SELECT id, category, subject, status, created_at, updated_at, contact FROM service_requests WHERE id = ? LIMIT 1');
        $stmt->execute([$requestId]);
        $candidate = $stmt->fetch();
        $normalize = static function (string $value): string {
            $value = function_exists('mb_strtolower') ? mb_strtolower(trim($value), 'UTF-8') : strtolower(trim($value));
            return preg_replace('/[\s().-]+/u', '', $value) ?? $value;
        };
        $valid = $candidate
            && (int)date('Y', strtotime($candidate['created_at'])) === $year
            && hash_equals($normalize((string)$candidate['contact']), $normalize($contactValue));
        if ($valid) {
            $result = $candidate;
            $attempts = ['count' => 0, 'started' => $now];
        } else {
            $error = 'Не удалось найти обращение. Проверьте номер и контакт, указанный при отправке.';
            $attempts['count'] = (int)$attempts['count'] + 1;
        }
    }
    $_SESSION['tracking_attempts'] = $attempts;
}

$statusLabels = ['new' => 'Принято', 'in_progress' => 'В работе', 'answered' => 'Ответ подготовлен', 'closed' => 'Закрыто'];
$statusDescriptions = [
    'new' => 'Обращение зарегистрировано в системе сайта.',
    'in_progress' => 'Обращение передано на рассмотрение.',
    'answered' => 'По обращению подготовлен ответ. Для получения подробностей используйте контакт, указанный при отправке.',
    'closed' => 'Работа по обращению отмечена как завершённая.'
];
$status = $result['status'] ?? '';
$steps = ['new' => 1, 'in_progress' => 2, 'answered' => 3, 'closed' => 4];
$currentStep = $steps[$status] ?? 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Проверка статуса обращения в ООО «Волжские коммунальные системы».">
  <link rel="icon" type="image/png" href="/public/images/favicon-rks-512.png">
  <title>Отслеживание обращения — Волжские коммунальные системы</title>
  <link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/redesign.css"><link rel="stylesheet" href="/public/css/finish.css">
<link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head>
<body class="page-inner">
<header class="site-header"><div class="container header-main"><a class="brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную"><img class="brand-logo" src="/public/images/rks-volcomsys-logo.png" width="1400" height="376" alt="Волжские коммунальные системы" srcset="/public/images/rks-volcomsys-logo-display-230.png 230w, /public/images/rks-volcomsys-logo-display-460.png 460w, /public/images/rks-volcomsys-logo.png 1400w" sizes="(max-width: 700px) 168px, 230px"></a><a class="account-link" href="/public/php/account.php">Личный кабинет</a></div></header>
<main class="auth-section"><div class="container"><section class="auth-card tracking-card">
  <span class="eyebrow">ОБРАТНАЯ СВЯЗЬ</span><h1>Статус обращения</h1>
  <p class="auth-lead">Введите номер обращения и тот же телефон или e-mail, который вы указали при отправке. Эти данные помогают защитить информацию от посторонних.</p>
  <?php if ($error): ?><p class="auth-message error" role="alert"><?=e($error)?></p><?php endif; ?>
  <form class="auth-form" method="post" action="/public/php/track-request.php" data-client-validation>
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <label>Номер обращения<input name="request_number" required maxlength="40" value="<?=e($numberValue)?>" placeholder="RKS-2026-000123" autocomplete="off"></label>
    <label>Контакт для проверки<input name="contact" required maxlength="190" value="<?=e($contactValue)?>" placeholder="Телефон или e-mail" autocomplete="email"></label>
    <button class="btn btn-primary" type="submit">Проверить статус</button>
  </form>
  <?php if ($result): ?>
    <section class="tracking-result" aria-live="polite">
      <div class="tracking-result-head"><div><small>Номер обращения</small><strong><?=e(request_tracking_number((int)$result['id'], $result['created_at']))?></strong></div><span class="status-pill status-<?=e($status)?>"><?=e($statusLabels[$status] ?? 'Статус обновляется')?></span></div>
      <h2><?=e($result['subject'])?></h2><p><?=e($result['category'])?></p>
      <div class="tracking-meta"><span>Создано: <b><?=e(date('d.m.Y H:i', strtotime($result['created_at'])))?></b></span><span>Обновлено: <b><?=e(date('d.m.Y H:i', strtotime($result['updated_at'])))?></b></span></div>
      <div class="tracking-progress" aria-label="Текущий этап: <?=e($statusLabels[$status] ?? '')?>">
        <?php foreach (['Принято','В работе','Ответ подготовлен','Закрыто'] as $index => $label): ?><div class="tracking-step <?=$currentStep >= $index + 1 ? 'is-done' : ''?>"><i></i><span><?=e($label)?></span></div><?php endforeach; ?>
      </div>
      <p class="tracking-status-description"><?=e($statusDescriptions[$status] ?? 'Статус обращения сохранён.')?></p>
    </section>
  <?php endif; ?>
  <div class="auth-links"><a href="/public/php/contacts.php#feedback">Новое обращение</a><a href="/public/html/index.html">На главную</a></div>
  <p class="auth-note">Это статус в системе сайта. Для аварийных ситуаций звоните в диспетчерскую: <a href="tel:+78482557095">+7 (8482) 55-70-95</a> или <a href="tel:+78482558035">55-80-35</a>.</p>
</section></div></main><script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
