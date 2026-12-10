<?php
declare(strict_types=1);

/*
 * Скопируйте этот файл в app.local.php и укажите только собственные значения.
 * Файл app.local.php исключён из Git и не должен публиковаться или передаваться третьим лицам.
 */
return [
    'app_url' => 'http://volcomsys-redesign.local',
    'app_env' => 'local',
    'app_debug' => false,

    'db_host' => 'MariaDB-11.8',
    'db_port' => 3306,
    'db_name' => 'volcomsys_fresh',
    'db_user' => 'root',
    'db_pass' => '', // Задайте пароль, если он установлен у локального пользователя MariaDB.

    'admin_email' => '',
    'admin_username' => 'admin',
    'admin_password_hash' => '', // Не храните здесь обычный пароль; укажите password_hash().

    'smtp_host' => '',
    'smtp_port' => 465,
    'smtp_user' => '',
    'smtp_pass' => '',
    'smtp_from_email' => '',
    'smtp_from_name' => 'ООО «Волжские коммунальные системы»',
    'smtp_encryption' => 'ssl', // ssl, tls или none.
];
