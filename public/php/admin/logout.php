<?php
require_once dirname(__DIR__, 3) . '/app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Allow: POST'); http_response_code(405); exit('Метод не поддерживается.'); }
verify_csrf(); unset($_SESSION['admin_logged_in']); session_regenerate_id(true); header('Location: /public/php/admin/login.php'); exit;
