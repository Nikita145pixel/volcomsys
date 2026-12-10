<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
$user = require_login();

// Safe, idempotent setup for the educational meter-reading table.
db()->exec("CREATE TABLE IF NOT EXISTS meter_readings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  meter_type ENUM('cold_water','hot_water') NOT NULL,
  meter_number VARCHAR(64) NOT NULL,
  reading_value DECIMAL(12,3) NOT NULL,
  reading_date DATE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_meter_user_type_date (user_id, meter_type, reading_date),
  CONSTRAINT fk_meter_readings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$error = '';
$success = (($_GET['saved'] ?? '') === '1');
$typeValue = (string)($_POST['meter_type'] ?? 'cold_water');
$numberValue = trim((string)($_POST['meter_number'] ?? ''));
$readingValue = trim((string)($_POST['reading_value'] ?? ''));
$dateValue = (string)($_POST['reading_date'] ?? date('Y-m-d'));
$labels = ['cold_water' => 'Холодная вода', 'hot_water' => 'Горячая вода'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $rawReading = str_replace(',', '.', $readingValue);
    $readingValue = $rawReading;
    $dateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $dateValue);
    $validDate = $dateObject && $dateObject->format('Y-m-d') === $dateValue && $dateValue <= date('Y-m-d');
    $validNumber = preg_match('/^[0-9A-Za-zА-Яа-я№\- ]{3,64}$/u', $numberValue) === 1;
    $validReading = preg_match('/^\d{1,9}(?:\.\d{1,3})?$/', $rawReading) === 1 && (float)$rawReading >= 0;

    if (!isset($labels[$typeValue])) {
        $error = 'Выберите тип счётчика.';
    } elseif (!$validNumber) {
        $error = 'Укажите номер счётчика длиной от 3 до 64 символов.';
    } elseif (!$validReading) {
        $error = 'Показание должно быть числом не меньше нуля, не более трёх знаков после запятой.';
    } elseif (!$validDate) {
        $error = 'Проверьте дату: она должна быть корректной и не находиться в будущем.';
    } else {
        $last = db()->prepare('SELECT reading_value, reading_date FROM meter_readings WHERE user_id = ? AND meter_type = ? AND meter_number = ? ORDER BY reading_date DESC, id DESC LIMIT 1');
        $last->execute([(int)$user['id'], $typeValue, $numberValue]);
        $previous = $last->fetch();
        if ($previous && (float)$rawReading < (float)$previous['reading_value']) {
            $error = 'Новое показание не может быть меньше предыдущего (' . number_format((float)$previous['reading_value'], 3, ',', ' ') . ' м³). Проверьте номер счётчика и значение.';
        } else {
            $sameDate = db()->prepare('SELECT id FROM meter_readings WHERE user_id = ? AND meter_type = ? AND meter_number = ? AND reading_date = ? LIMIT 1');
            $sameDate->execute([(int)$user['id'], $typeValue, $numberValue, $dateValue]);
            if ($sameDate->fetch()) {
                $error = 'Для этого счётчика уже сохранено показание за выбранную дату.';
            } else {
                $insert = db()->prepare('INSERT INTO meter_readings (user_id,meter_type,meter_number,reading_value,reading_date) VALUES (?,?,?,?,?)');
                $insert->execute([(int)$user['id'], $typeValue, $numberValue, $rawReading, $dateValue]);
                header('Location: /public/php/meter-readings.php?saved=1');
                exit;
            }
        }
    }
}

$historyStmt = db()->prepare('SELECT meter_type,meter_number,reading_value,reading_date,created_at FROM meter_readings WHERE user_id = ? ORDER BY reading_date DESC, id DESC LIMIT 30');
$historyStmt->execute([(int)$user['id']]);
$history = $historyStmt->fetchAll();
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Сохранение показаний счётчиков в учебном личном кабинете проекта ВКС.">
<link rel="icon" type="image/png" href="/public/images/favicon-rks.png">
<title>Показания счётчиков — Волжские коммунальные системы</title>
<link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/polish.css"><link rel="stylesheet" href="/public/css/finish.css">
<link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head>
<body class="page-inner">
<header class="site-header"><div class="container header-main"><a class="brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную"><picture class="brand-picture"><source media="(max-width: 900px)" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"><img class="brand-logo" src="/public/images/rks-togliatti-logo.png" alt="Волжские коммунальные системы" width="720" height="193" decoding="async" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"></picture></a><nav class="main-nav" aria-label="Основная навигация"><div class="nav-inner"><a class="nav-link" href="/public/html/about.html">О компании</a><a class="nav-link" href="/public/html/services.html">Услуги</a><a class="nav-link" href="/public/html/subscribers.html">Абонентам</a><a class="nav-link" href="/public/html/news.html">Новости</a><a class="nav-link" href="/public/html/documents.html">Документы</a><a class="nav-link" href="/public/php/contacts.php">Контакты</a></div></nav><div class="header-right"><a class="search-link" href="/public/html/search.html" aria-label="Поиск по сайту"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.7"></circle><path d="m16 16 5 5"></path></svg></a><a class="account-link" href="/public/php/account.php"><span class="account-symbol" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.4"></circle><path d="M5.2 20c.7-3.1 3.2-4.8 6.8-4.8s6.1 1.7 6.8 4.8"></path></svg></span>Личный кабинет</a><button class="menu-toggle" type="button" aria-expanded="false" aria-label="Открыть меню"><span class="menu-toggle-label">Меню</span></button></div><nav class="mobile-nav" aria-label="Мобильная навигация"><a class="nav-link" href="/public/html/about.html">О компании</a><a class="nav-link" href="/public/html/services.html">Услуги</a><a class="nav-link" href="/public/html/subscribers.html">Абонентам</a><a class="nav-link" href="/public/html/news.html">Новости</a><a class="nav-link" href="/public/html/documents.html">Документы</a><a class="nav-link" href="/public/php/contacts.php">Контакты</a><a class="nav-link" href="/public/html/sections.html">Все разделы</a></nav></div></header>
<main class="auth-section"><div class="container"><section class="auth-card wide">
<span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Показания счётчиков</h1>
<p class="auth-lead">Сохраните показание прибора учёта и просмотрите историю записей в своём аккаунте.</p>
<div class="auth-message" role="note"><strong>Важно:</strong> это учебный сервис проекта. Записи сохраняются только в локальной базе сайта и не передаются в реальные системы ООО «Волжские коммунальные системы». Для официальной передачи используйте личный кабинет предприятия.</div>
<?php if ($success): ?><p class="auth-message success" role="status">Показание сохранено.</p><?php endif; ?>
<?php if ($error !== ''): ?><p class="auth-message error" role="alert"><?=e($error)?></p><?php endif; ?>
<div class="account-panel"><h2>Новое показание</h2>
<form class="auth-form" method="post" action="/public/php/meter-readings.php" data-client-validation>
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Тип счётчика<select name="meter_type" required><option value="cold_water" <?=$typeValue==='cold_water'?'selected':''?>>Холодная вода</option><option value="hot_water" <?=$typeValue==='hot_water'?'selected':''?>>Горячая вода</option></select></label>
<label>Номер счётчика<input name="meter_number" required maxlength="64" value="<?=e($numberValue)?>" placeholder="Например, 123456789"></label>
<label>Текущее показание, м³<input name="reading_value" type="number" inputmode="decimal" min="0" max="999999999" step="0.001" required value="<?=e($readingValue)?>" placeholder="Например, 125.450"></label>
<label>Дата показания<input name="reading_date" type="date" max="<?=e(date('Y-m-d'))?>" required value="<?=e($dateValue)?>"></label>
<button class="btn btn-primary" type="submit">Сохранить показание</button>
</form></div>
<div class="account-panel"><h2>История показаний</h2>
<?php if (!$history): ?><p class="auth-note">Пока нет сохранённых показаний.</p><?php else: ?>
<div style="overflow-x:auto"><table class="data-table"><thead><tr><th>Дата</th><th>Тип</th><th>Номер счётчика</th><th>Показание, м³</th></tr></thead><tbody>
<?php foreach ($history as $item): ?><tr><td><?=e(date('d.m.Y', strtotime($item['reading_date'])))?></td><td><?=e($labels[$item['meter_type']] ?? 'Счётчик')?></td><td><?=e($item['meter_number'])?></td><td><strong><?=e(number_format((float)$item['reading_value'], 3, ',', ' '))?></strong></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div>
<div class="auth-links"><a href="/public/php/dashboard.php">Мой кабинет</a><a href="/public/php/track-request.php">Отследить обращение</a><a href="/public/html/index.html">На главную</a></div>
</section></div></main><script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
