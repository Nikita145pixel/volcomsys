<?php
declare(strict_types=1);
require_once __DIR__.'/config/app.php';
require_once __DIR__.'/Core/Database.php';
require_once __DIR__.'/Services/Mailer.php';
require_once __DIR__.'/Support/functions.php';
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors','1');
ini_set('error_log',APP_ROOT.'/storage/logs/php-error.log');
ini_set('session.use_strict_mode','1');
$isHttps=!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off';
if (session_status()!==PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$isHttps,'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
