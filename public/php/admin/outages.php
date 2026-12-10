<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
require_admin();

$file = APP_ROOT . '/storage/outages.json';
$allowedStatuses = ['planned', 'active', 'completed'];
$allowedTypes = ['water', 'sewer'];
$allowedDistricts = ['Центральный район', 'Комсомольский район'];
$readData = static function () use ($file): array {
    if (!is_file($file)) return ['updated_at' => null, 'notices' => []];
    $decoded = json_decode((string)file_get_contents($file), true);
    return is_array($decoded) && isset($decoded['notices']) && is_array($decoded['notices']) ? $decoded : ['updated_at' => null, 'notices' => []];
};
$data = $readData();
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? 'save');
    $id = trim((string)($_POST['id'] ?? ''));
    if ($action === 'delete') {
        $before = count($data['notices']);
        $data['notices'] = array_values(array_filter($data['notices'], static fn($item) => (string)($item['id'] ?? '') !== $id));
        if (count($data['notices']) < $before) $message = 'Запись удалена.';
        else $error = 'Запись не найдена.';
    } else {
        $title = trim((string)($_POST['title'] ?? ''));
        $district = (string)($_POST['district'] ?? '');
        $address = trim((string)($_POST['address'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $status = (string)($_POST['status'] ?? 'active');
        $type = (string)($_POST['type'] ?? 'water');
        $startAt = trim((string)($_POST['start_at'] ?? ''));
        $endAt = trim((string)($_POST['end_at'] ?? ''));
        $lat = filter_var($_POST['lat'] ?? null, FILTER_VALIDATE_FLOAT);
        $lng = filter_var($_POST['lng'] ?? null, FILTER_VALIDATE_FLOAT);
        $sourceUrl = trim((string)($_POST['source_url'] ?? 'https://volcomsys.ru/dish'));
        $validUrl = $sourceUrl === '' || (filter_var($sourceUrl, FILTER_VALIDATE_URL) && str_starts_with($sourceUrl, 'https://volcomsys.ru/'));
        if ($title === '' || text_length($title) > 140 || !in_array($district, $allowedDistricts, true) || $address === '' || text_length($address) > 190 || text_length($description) > 1800 ||
            !in_array($status, $allowedStatuses, true) || !in_array($type, $allowedTypes, true) ||
            $lat === false || $lng === false || $lat < 53.30 || $lat > 53.75 || $lng < 49.15 || $lng > 49.65 ||
            $startAt === '' || strtotime($startAt) === false || ($endAt !== '' && (strtotime($endAt) === false || strtotime($endAt) < strtotime($startAt))) || !$validUrl) {
            $error = 'Проверьте обязательные поля, дату, ссылку и координаты Тольятти на карте.';
        } else {
            $record = [
                'id' => $id !== '' ? $id : bin2hex(random_bytes(6)),
                'title' => $title,
                'district' => $district,
                'address' => $address,
                'description' => $description,
                'type' => $type,
                'status' => $status,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'lat' => (float)$lat,
                'lng' => (float)$lng,
                'source_url' => $sourceUrl !== '' ? $sourceUrl : 'https://volcomsys.ru/dish',
                'updated_at' => date('c')
            ];
            $found = false;
            foreach ($data['notices'] as $index => $existing) {
                if ((string)($existing['id'] ?? '') === $record['id']) {
                    $data['notices'][$index] = $record;
                    $found = true;
                    break;
                }
            }
            if (!$found) $data['notices'][] = $record;
            $message = $found ? 'Запись обновлена.' : 'Запись добавлена.';
        }
    }
    if ($message !== '') {
        $data['updated_at'] = date('c');
        $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $temporaryFile = $file . '.' . bin2hex(random_bytes(6)) . '.tmp';
        $written = $encoded === false ? false : file_put_contents($temporaryFile, $encoded . PHP_EOL, LOCK_EX);
        if ($written === false || !rename($temporaryFile, $file)) {
            if (is_file($temporaryFile)) @unlink($temporaryFile);
            $error = 'Не удалось сохранить реестр. Проверьте права на запись для папки storage.';
            $message = '';
        }
    }
    $data = $readData();
}
$editId = trim((string)($_GET['edit'] ?? ''));
$editing = null;
foreach ($data['notices'] as $item) if ((string)($item['id'] ?? '') === $editId) { $editing = $item; break; }
$statusLabels = ['planned' => 'Запланировано', 'active' => 'Идут работы', 'completed' => 'Завершено'];
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png"><title>Отключения — админ-панель ВКС</title><link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/redesign.css"><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"><link rel="stylesheet" href="/public/css/finish.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head><body class="page-inner"><header class="site-header"><div class="container header-main"><a class="brand" href="/public/html/index.html"><img class="brand-logo" src="/public/images/rks-volcomsys-logo.png" width="1400" height="376" alt="Волжские коммунальные системы" srcset="/public/images/rks-volcomsys-logo-display-230.png 230w, /public/images/rks-volcomsys-logo-display-460.png 460w, /public/images/rks-volcomsys-logo.png 1400w" sizes="(max-width: 700px) 168px, 230px"></a><a class="account-link" href="/public/php/admin/index.php">К обращениям</a></div></header><main class="auth-section"><div class="container"><section class="auth-card wide admin-outages-card"><div class="admin-toolbar"><div><span class="eyebrow">АДМИНИСТРИРОВАНИЕ</span><h1>Карта отключений</h1><p class="auth-lead">Публикуйте только подтверждённые диспетчерской сведения. Записи сразу появятся на публичной карте.</p></div><a class="text-link" href="/public/html/outages.html">Открыть карту</a></div><?php if ($message): ?><p class="auth-message success" role="status"><?=e($message)?></p><?php endif; ?><?php if ($error): ?><p class="auth-message error" role="alert"><?=e($error)?></p><?php endif; ?>
<form class="auth-form outage-admin-form" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e((string)($editing['id'] ?? ''))?>"><h2><?= $editing ? 'Изменить запись' : 'Добавить отключение или работы' ?></h2>
<label>Заголовок<input name="title" required maxlength="140" value="<?=e((string)($editing['title'] ?? ''))?>" placeholder="Например, ремонт водопровода"></label>
<div class="outage-admin-grid"><label>Район<select name="district" required><?php foreach ($allowedDistricts as $district): ?><option value="<?=e($district)?>" <?=($editing['district'] ?? '') === $district ? 'selected' : ''?>><?=e($district)?></option><?php endforeach; ?></select></label><label>Тип работ<select name="type"><option value="water" <?=($editing['type'] ?? 'water') === 'water' ? 'selected' : ''?>>Холодное водоснабжение</option><option value="sewer" <?=($editing['type'] ?? '') === 'sewer' ? 'selected' : ''?>>Водоотведение</option></select></label><label>Статус<select name="status"><?php foreach ($statusLabels as $key => $label): ?><option value="<?=e($key)?>" <?=($editing['status'] ?? 'active') === $key ? 'selected' : ''?>><?=e($label)?></option><?php endforeach; ?></select></label></div>
<label>Адрес<input name="address" required maxlength="190" value="<?=e((string)($editing['address'] ?? ''))?>" placeholder="Улица, дом или участок"></label>
<label>Подробности<textarea name="description" rows="3" maxlength="1800" placeholder="Причина, затронутые дома, ожидаемое время восстановления"><?=e((string)($editing['description'] ?? ''))?></textarea></label>
<div class="outage-admin-grid"><label>Начало работ<input type="datetime-local" name="start_at" required value="<?=e((string)($editing['start_at'] ?? date('Y-m-d\TH:i')))?>"></label><label>Ожидаемое окончание<input type="datetime-local" name="end_at" value="<?=e((string)($editing['end_at'] ?? ''))?>"></label></div>
<div class="outage-admin-grid"><label>Широта<input id="outage-lat" name="lat" type="number" step="0.000001" min="53.30" max="53.75" required value="<?=e((string)($editing['lat'] ?? '53.5078'))?>"></label><label>Долгота<input id="outage-lng" name="lng" type="number" step="0.000001" min="49.15" max="49.65" required value="<?=e((string)($editing['lng'] ?? '49.4204'))?>"></label></div>
<p class="auth-note">Нажмите на карту, чтобы поставить точку отключения. Координаты можно скорректировать в полях выше.</p><div id="outage-admin-map" class="outage-admin-map" aria-label="Выбор точки на карте"></div>
<label>Ссылка на официальное сообщение РКС<input type="url" name="source_url" value="<?=e((string)($editing['source_url'] ?? 'https://volcomsys.ru/dish'))?>" placeholder="https://volcomsys.ru/dish"></label>
<div class="outage-admin-actions"><button class="btn btn-primary" type="submit"><?= $editing ? 'Сохранить изменения' : 'Опубликовать на карте' ?></button><?php if ($editing): ?><a class="btn btn-secondary" href="/public/php/admin/outages.php">Отмена</a><?php endif; ?></div></form>
<section class="account-panel"><h2>Опубликованные записи <span class="count-chip"><?=count($data['notices'])?></span></h2><?php if (!$data['notices']): ?><p class="auth-note">Пока нет опубликованных отключений. Новые записи появятся на публичной карте после сохранения.</p><?php else: ?><div class="admin-outage-list"><?php foreach ($data['notices'] as $notice): ?><article class="admin-outage-row"><div><strong><?=e((string)$notice['title'])?></strong><small><?=e((string)$notice['district'])?> · <?=e((string)$notice['address'])?></small><span class="status-pill status-<?=e((string)$notice['status'])?>"><?=e($statusLabels[$notice['status']] ?? $notice['status'])?></span></div><div class="admin-outage-actions"><a class="text-link" href="?edit=<?=e(rawurlencode((string)$notice['id']))?>">Изменить</a><form method="post" onsubmit="return confirm('Удалить эту запись с карты?')"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=e((string)$notice['id'])?>"><button class="text-button danger-text" type="submit">Удалить</button></form></div></article><?php endforeach; ?></div><?php endif; ?></section>
<p class="auth-note">Публикуйте только адреса и сроки, подтверждённые ответственным сотрудником. Изменения автоматически отражаются в публичной карте после обновления страницы.</p></section></div></main><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="/public/js/outage-admin.js" defer></script><script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
