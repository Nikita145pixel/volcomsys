<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_admin();

$allowedStatuses = ['new','in_progress','answered','closed'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $requestId = (int)($_POST['request_id'] ?? 0);
    $status = (string)($_POST['status'] ?? '');
    if ($requestId > 0 && in_array($status, $allowedStatuses, true)) {
        $stmt = db()->prepare('UPDATE service_requests SET status = ? WHERE id = ?');
        $stmt->execute([$status, $requestId]);
    }
    header('Location: /public/php/admin/index.php'); exit;
}
$filter = (string)($_GET['status'] ?? '');
if ($filter !== '' && in_array($filter, $allowedStatuses, true)) {
    $stmt = db()->prepare('SELECT r.*, u.email AS account_email FROM service_requests r LEFT JOIN users u ON u.id = r.user_id WHERE r.status = ? ORDER BY r.created_at DESC LIMIT 250');
    $stmt->execute([$filter]);
} else {
    $stmt = db()->query('SELECT r.*, u.email AS account_email FROM service_requests r LEFT JOIN users u ON u.id = r.user_id ORDER BY r.created_at DESC LIMIT 250');
}
$requests = $stmt->fetchAll();
$counts = db()->query("SELECT status, COUNT(*) AS total FROM service_requests GROUP BY status")->fetchAll();
$countMap = array_fill_keys($allowedStatuses, 0);
foreach ($counts as $count) $countMap[$count['status']] = (int)$count['total'];
$statusLabels = ['new'=>'Новое','in_progress'=>'В работе','answered'=>'Есть ответ','closed'=>'Закрыто'];
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png"><title>Обращения — админ-панель ВКС</title><link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/finish.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head><body class="page-inner"><header class="site-header"><div class="container header-main"><a class="brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную"><img class="brand-logo" src="/public/images/rks-togliatti-logo.png" width="1040" height="260" alt="Волжские коммунальные системы" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"></a><form class="logout-form" action="/public/php/admin/logout.php" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="account-link" type="submit">Выйти</button></form></div></header><main class="auth-section"><div class="container"><section class="auth-card wide"><div class="admin-toolbar"><div><span class="eyebrow">АДМИНИСТРИРОВАНИЕ</span><h1>Обращения пользователей</h1></div><a class="text-link" href="/public/html/index.html">Открыть сайт </a></div>
<div class="account-summary"><div><small>Новые</small><strong><?=$countMap['new']?></strong></div><div><small>В работе</small><strong><?=$countMap['in_progress']?></strong></div><div><small>Есть ответ</small><strong><?=$countMap['answered']?></strong></div><div><small>Закрытые</small><strong><?=$countMap['closed']?></strong></div></div>
<div class="auth-links"><a href="/public/php/admin/index.php">Все</a><?php foreach ($statusLabels as $key=>$label): ?><a href="?status=<?=e($key)?>"><?=e($label)?></a><?php endforeach; ?></div>
<?php if (!$requests): ?><p class="auth-note" style="margin-top:20px">Обращений пока нет.</p><?php else: ?><div style="overflow-x:auto;margin-top:20px"><table class="data-table"><thead><tr><th>Дата / ID</th><th>Заявитель</th><th>Контакт</th><th>Тема</th><th>Сообщение</th><th>Статус</th></tr></thead><tbody>
<?php foreach ($requests as $r): ?><tr><td><?=e(date('d.m.Y H:i',strtotime($r['created_at'])))?><br>#<?=$r['id']?></td><td><?=e($r['full_name'])?></td><td><?=e($r['contact'])?><?php if ($r['account_email'] && $r['account_email'] !== $r['contact']): ?><br><?=e($r['account_email'])?><?php endif; ?></td><td><?=e($r['category'])?><br><strong><?=e($r['subject'])?></strong></td><td><?=nl2br(e($r['message']))?></td><td><form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="request_id" value="<?=$r['id']?>"><select name="status"><?php foreach ($statusLabels as $key=>$label): ?><option value="<?=e($key)?>" <?=$r['status']===$key?'selected':''?>><?=e($label)?></option><?php endforeach; ?></select><button class="btn btn-primary" type="submit">Сохранить</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<p class="auth-note" style="margin-top:18px">Показаны последние 250 обращений. Администратор меняет статус обращения; отправка ответа непосредственно из панели пока не реализована.</p></section></div></main><script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
