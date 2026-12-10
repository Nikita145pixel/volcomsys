<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
$user = require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /public/php/dashboard.php'); exit; }
verify_csrf();

$category = trim((string)($_POST['category'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$allowedCategories = ['Вопрос по водоснабжению','Вопрос по водоотведению','Документы и договоры','Приборы учёта','Другое'];
if (!in_array($category, $allowedCategories, true) || $subject === '' || text_length($subject) > 190 ||
    $message === '' || text_length($message) > 5000) {
    http_response_code(422);
    exit('Проверьте тему и текст обращения. <a href="/public/php/dashboard.php">Вернуться в кабинет</a>');
}
$stmt = db()->prepare('INSERT INTO service_requests (user_id, full_name, contact, category, subject, message) VALUES (?,?,?,?,?,?)');
$stmt->execute([(int)$user['id'], $user['full_name'], $user['email'], $category, $subject, $message]);
notify_admin('Новое обращение из личного кабинета',
    "Пользователь: {$user['full_name']}\nEmail: {$user['email']}\nКатегория: {$category}\nТема: {$subject}\n\n{$message}");
header('Location: /public/php/dashboard.php?sent=1');
exit;
