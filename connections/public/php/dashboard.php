<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
$user = require_login();
$stmt = db()->prepare('SELECT id, category, subject, message, status, created_at FROM service_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT 50');
$stmt->execute([(int)$user['id']]);
$requests = $stmt->fetchAll();
$statusLabels = ['new'=>'Новое','in_progress'=>'В работе','answered'=>'Есть ответ','closed'=>'Закрыто'];
$typeLabels = ['individual'=>'Физическое лицо','legal'=>'Юридическое лицо / ИП'];
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Мой кабинет — ВКС</title><link rel="stylesheet" href="/css/style.css"><link rel="stylesheet" href="/css/auth.css"></head><body class="page-inner">
<header class="site-header"><div class="container header-main"><a class="brand" href="index.html"><img class="brand-logo" src="/images/volzhskie-kommunalnye-sistemy-logo.png" alt="Волжские коммунальные системы"></a><div class="header-right"><form class="logout-form" action="logout.php" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="account-link" type="submit">Выйти</button></form></div></div></header>
<main class="auth-section"><div class="container"><section class="auth-card wide"><span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Здравствуйте, <?=e($user['full_name'])?>!</h1><p class="auth-lead">Здесь можно отправить обращение в учебную систему сайта и посмотреть его текущий статус.</p>
<?php if (($_GET['sent'] ?? '') === '1'): ?><p class="auth-message success" role="status">Обращение сохранено и передано в систему.</p><?php endif; ?>
<div class="account-summary"><div><small>Тип аккаунта</small><strong><?=e($typeLabels[$user['account_type']] ?? 'Пользователь')?></strong></div><div><small>Email</small><strong><?=e($user['email'])?></strong></div><?php if ($user['phone']): ?><div><small>Телефон</small><strong><?=e($user['phone'])?></strong></div><?php endif; ?><?php if ($user['organization_name']): ?><div><small>Организация</small><strong><?=e($user['organization_name'])?></strong></div><?php endif; ?></div>
<div class="auth-message">Важно: этот учебный кабинет не подключён к реальным лицевым счетам ООО «Волжские коммунальные системы». Здесь нет реальных начислений, оплаты услуг или передачи показаний счётчиков.</div>
<div class="account-panel"><h2>Новое обращение</h2><form class="auth-form" action="submit-request.php" method="post" data-client-validation><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Тема<select name="category" required><option value="Вопрос по водоснабжению">Вопрос по водоснабжению</option><option value="Вопрос по водоотведению">Вопрос по водоотведению</option><option value="Документы и договоры">Документы и договоры</option><option value="Приборы учёта">Приборы учёта</option><option value="Другое">Другое</option></select></label>
<label>Краткое название обращения<input name="subject" required maxlength="190" placeholder="Например, вопрос по услуге"></label>
<label>Сообщение<textarea name="message" required maxlength="5000" rows="5" placeholder="Опишите ситуацию"></textarea></label>
<button class="btn btn-primary" type="submit">Отправить обращение</button></form></div>
<div class="account-panel"><h2>Мои обращения</h2>
<?php if (!$requests): ?><p class="auth-note">Вы ещё не отправляли обращения.</p><?php else: ?><div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Дата</th><th>Тема</th><th>Сообщение</th><th>Статус</th></tr></thead><tbody><?php foreach ($requests as $request): ?><tr><td><?=e(date('d.m.Y H:i', strtotime($request['created_at'])))?></td><td><?=e($request['category'])?><br><strong><?=e($request['subject'])?></strong></td><td><?=nl2br(e($request['message']))?></td><td><span class="status-pill"><?=e($statusLabels[$request['status']] ?? $request['status'])?></span></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<div class="auth-links"><a href="index.html">На главную</a><form class="logout-form" action="logout.php" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="text-button" type="submit">Выйти из аккаунта</button></form></div></section></div></main><script src="/js/main.js" defer></script></body></html>
