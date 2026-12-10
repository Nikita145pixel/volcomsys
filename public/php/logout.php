<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Allow: POST'); http_response_code(405); exit('Метод не поддерживается.'); }
verify_csrf(); $_SESSION=[];
if (ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(),'',['expires'=>time()-42000,'path'=>$p['path'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>$p['samesite']??'Lax']); }
session_destroy(); header('Location: /public/php/account.php'); exit;
