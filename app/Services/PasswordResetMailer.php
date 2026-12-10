<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

/**
 * SMTP mailer for password-reset messages.
 * Requires the project's Composer autoloader and SMTP_* constants from app/config/app.php.
 */
final class PasswordResetMailer
{
    public function send(string $recipientEmail, string $recipientName, string $resetUrl): void
    {
        $autoload = APP_ROOT . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
        if (!is_file($autoload)) {
            throw new RuntimeException('Composer autoloader not found. Run composer install in the project root.');
        }
        require_once $autoload;

        foreach (['SMTP_HOST', 'SMTP_PORT', 'SMTP_USER', 'SMTP_PASS', 'SMTP_ENCRYPTION'] as $constant) {
            if (!defined($constant)) {
                throw new RuntimeException('Missing mail configuration constant: ' . $constant);
            }
        }

        if (trim((string) SMTP_HOST) === '' || trim((string) SMTP_USER) === '' || trim((string) SMTP_PASS) === '') {
            throw new RuntimeException('SMTP settings are incomplete in app/config/app.php.');
        }

        if (!class_exists(PHPMailer::class)) {
            throw new RuntimeException('PHPMailer is not available. Run composer install in the project root.');
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = (string) SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = (string) SMTP_USER;
        $mail->Password = (string) SMTP_PASS;
        $mail->Port = (int) SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;

        $encryption = strtolower(trim((string) SMTP_ENCRYPTION));
        if ($encryption === 'ssl' || $encryption === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($encryption === 'tls' || $encryption === 'starttls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($encryption === '' || $encryption === 'none') {
            $mail->SMTPSecure = '';
            $mail->SMTPAutoTLS = false;
        } else {
            throw new RuntimeException('SMTP_ENCRYPTION must be tls, ssl, or none.');
        }

        $fromEmail = defined('SMTP_FROM_EMAIL') && trim((string) SMTP_FROM_EMAIL) !== ''
            ? (string) SMTP_FROM_EMAIL
            : (string) SMTP_USER;
        $fromName = defined('SMTP_FROM_NAME') && trim((string) SMTP_FROM_NAME) !== ''
            ? (string) SMTP_FROM_NAME
            : 'ООО «Волжские коммунальные системы»';

        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($recipientEmail, $recipientName);
        $mail->isHTML(true);
        $mail->Subject = 'Восстановление пароля';

        $safeName = htmlspecialchars($recipientName !== '' ? $recipientName : 'пользователь', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $mail->Body = <<<HTML
<!doctype html>
<html lang="ru">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:24px;background:#f4f6f8;font-family:Arial,sans-serif;color:#20242a;">
  <div style="max-width:560px;margin:0 auto;padding:28px;background:#ffffff;border-radius:12px;">
    <h2 style="margin-top:0;">Восстановление пароля</h2>
    <p>Здравствуйте, {$safeName}!</p>
    <p>Мы получили запрос на смену пароля для вашей учётной записи.</p>
    <p style="margin:28px 0;"><a href="{$safeUrl}" style="display:inline-block;padding:13px 20px;background:#1769aa;color:#ffffff;text-decoration:none;border-radius:6px;">Создать новый пароль</a></p>
    <p>Ссылка действует 30 минут и может быть использована только один раз.</p>
    <p>Если вы не запрашивали восстановление пароля, просто проигнорируйте это письмо.</p>
    <p style="font-size:12px;color:#68717c;">Для безопасности не пересылайте это письмо другим людям.</p>
  </div>
</body>
</html>
HTML;

        $mail->AltBody = "Здравствуйте, " . ($recipientName !== '' ? $recipientName : 'пользователь') . "!\n\n"
            . "Чтобы создать новый пароль, откройте ссылку (действует 30 минут):\n"
            . $resetUrl . "\n\n"
            . "Если вы не запрашивали восстановление пароля, проигнорируйте это письмо.";

        $mail->send();
    }
}
