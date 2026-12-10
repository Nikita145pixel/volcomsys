<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /public/php/contacts.php'); exit; }
verify_csrf();

$name = trim((string)($_POST['name'] ?? ''));
$honeypot = trim((string)($_POST['website'] ?? ''));
if ($honeypot !== '') { header('Location: /public/php/contact-success.php'); exit; }
$contact = trim((string)($_POST['contact'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$consent = (string)($_POST['consent'] ?? '');
if ($consent !== '1' || text_length($name) < 2 || text_length($name) > 120 ||
    $contact === '' || text_length($contact) > 190 ||
    $message === '' || text_length($message) > 5000) {
    http_response_code(422);
    exit('Проверьте заполнение формы и согласие на обработку данных. <a href="/public/php/contacts.php#feedback">Вернуться к форме</a>');
}
$user = current_user();
$stmt = db()->prepare("INSERT INTO service_requests (user_id, full_name, contact, category, subject, message) VALUES (?, ?, ?, 'Общее обращение', 'Обращение с сайта', ?)");
$stmt->execute([$user ? (int)$user['id'] : null, $name, $contact, $message]);
$sentToAdmin = notify_admin('Новое обращение с сайта ВКС',
    "Имя: {$name}\nКонтакт: {$contact}\n\nСообщение:\n{$message}");
$_SESSION['contact_saved'] = true;
$_SESSION['contact_email_sent'] = $sentToAdmin;
header('Location: /public/php/contact-success.php');
exit;
