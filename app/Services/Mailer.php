<?php
declare(strict_types=1);
namespace App\Services;
use PHPMailer\PHPMailer\PHPMailer;
use Throwable;
final class Mailer {
    public static function send(string $recipient, string $subject, string $body): bool {
        $autoload = APP_ROOT . '/vendor/autoload.php';
        if (!is_file($autoload) || SMTP_HOST === '' || SMTP_USER === '' || SMTP_FROM_EMAIL === '') {
            error_log('SMTP не настроен. Письмо не отправлено: ' . $subject);
            return false;
        }
        require_once $autoload;
        if (!class_exists(PHPMailer::class)) { error_log('PHPMailer не найден. Выполните composer install.'); return false; }
        try {
            $mail = new PHPMailer(true); $mail->isSMTP(); $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true; $mail->Username = SMTP_USER; $mail->Password = SMTP_PASS;
            $mail->Port = SMTP_PORT; $mail->CharSet = 'UTF-8';
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->SMTPSecure = SMTP_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->addAddress($recipient); $mail->Subject = $subject; $mail->Body = $body; $mail->send();
            return true;
        } catch (Throwable $exception) { error_log('Ошибка SMTP: ' . $exception->getMessage()); return false; }
    }
}
