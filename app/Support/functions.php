<?php
declare(strict_types=1);
use App\Core\Database;
use App\Services\Mailer;
function db(): PDO { return Database::connection(); }
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function text_length(string $value): int {
    if (function_exists('mb_strlen')) return mb_strlen($value, 'UTF-8');
    if (function_exists('iconv_strlen')) { $n=iconv_strlen($value,'UTF-8'); if ($n!==false) return $n; }
    return strlen($value);
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $sent=$_POST['csrf_token']??'';
    if (!is_string($sent) || !hash_equals(csrf_token(),$sent)) { http_response_code(419); exit('Срок действия формы истёк. Обновите страницу и повторите попытку.'); }
}
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $q=db()->prepare('SELECT id,full_name,email,phone,account_type,organization_name,inn,created_at FROM users WHERE id=? LIMIT 1');
    $q->execute([(int)$_SESSION['user_id']]); $user=$q->fetch();
    if (!$user) { unset($_SESSION['user_id']); return null; }
    return $user;
}
function require_login(): array { $user=current_user(); if (!$user) { header('Location: /public/php/login.php'); exit; } return $user; }
function require_admin(): void { if (empty($_SESSION['admin_logged_in'])) { header('Location: /public/php/admin/login.php'); exit; } }
function send_email(string $to,string $subject,string $body): bool { return Mailer::send($to,$subject,$body); }
function notify_admin(string $subject,string $body): bool {
    if (ADMIN_EMAIL==='') { error_log('ADMIN_EMAIL не настроен: '.$subject); return false; }
    return Mailer::send(ADMIN_EMAIL,$subject,$body);
}
