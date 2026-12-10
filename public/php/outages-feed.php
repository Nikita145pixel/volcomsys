<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
$file = APP_ROOT . '/storage/outages.json';
if (!is_file($file) || !is_readable($file)) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'message' => 'Реестр отключений временно недоступен.'], JSON_UNESCAPED_UNICODE);
    exit;
}
$data = json_decode((string)file_get_contents($file), true);
if (!is_array($data) || !isset($data['notices']) || !is_array($data['notices'])) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'message' => 'Не удалось прочитать реестр отключений.'], JSON_UNESCAPED_UNICODE);
    exit;
}
$allowedStatus = ['planned', 'active', 'completed'];
$allowedDistrict = ['Центральный район', 'Комсомольский район'];
$notices = [];
foreach ($data['notices'] as $notice) {
    if (!is_array($notice) || !in_array($notice['status'] ?? '', $allowedStatus, true)) continue;
    if (!in_array($notice['district'] ?? '', $allowedDistrict, true)) continue;
    $lat = filter_var($notice['lat'] ?? null, FILTER_VALIDATE_FLOAT);
    $lng = filter_var($notice['lng'] ?? null, FILTER_VALIDATE_FLOAT);
    if ($lat === false || $lng === false || $lat < 53.30 || $lat > 53.75 || $lng < 49.15 || $lng > 49.65) continue;
    $notices[] = [
        'id' => (string)($notice['id'] ?? ''),
        'title' => function_exists('mb_substr') ? mb_substr((string)($notice['title'] ?? ''), 0, 140, 'UTF-8') : substr((string)($notice['title'] ?? ''), 0, 140),
        'district' => (string)$notice['district'],
        'address' => function_exists('mb_substr') ? mb_substr((string)($notice['address'] ?? ''), 0, 190, 'UTF-8') : substr((string)($notice['address'] ?? ''), 0, 190),
        'description' => function_exists('mb_substr') ? mb_substr((string)($notice['description'] ?? ''), 0, 1800, 'UTF-8') : substr((string)($notice['description'] ?? ''), 0, 1800),
        'type' => in_array($notice['type'] ?? '', ['water', 'sewer'], true) ? $notice['type'] : 'water',
        'status' => (string)$notice['status'],
        'start_at' => (string)($notice['start_at'] ?? ''),
        'end_at' => (string)($notice['end_at'] ?? ''),
        'updated_at' => (string)($notice['updated_at'] ?? ''),
        'lat' => (float)$lat,
        'lng' => (float)$lng,
        'source_url' => filter_var($notice['source_url'] ?? '', FILTER_VALIDATE_URL) ? (string)$notice['source_url'] : 'https://volcomsys.ru/dish'
    ];
}
usort($notices, static function (array $a, array $b): int {
    $rank = ['active' => 0, 'planned' => 1, 'completed' => 2];
    return ($rank[$a['status']] <=> $rank[$b['status']]) ?: strcmp($b['start_at'], $a['start_at']);
});
echo json_encode(['ok' => true, 'updated_at' => $data['updated_at'] ?? null, 'notices' => $notices], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
