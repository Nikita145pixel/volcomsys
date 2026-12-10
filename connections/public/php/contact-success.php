<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
$saved = !empty($_SESSION['contact_saved']);
$emailSent = !empty($_SESSION['contact_email_sent']);
unset($_SESSION['contact_saved'], $_SESSION['contact_email_sent']);
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Обращение принято — ВКС</title><link rel="stylesheet" href="/css/style.css"><link rel="stylesheet" href="/css/auth.css"></head><body class="page-inner"><main class="auth-section"><div class="container"><section class="auth-card"><span class="eyebrow">ОБРАТНАЯ СВЯЗЬ</span><?php if ($saved): ?><h1>Обращение сохранено</h1><p class="auth-lead">Ваше обращение записано в систему сайта. <?php if ($emailSent): ?>Уведомление также отправлено на почту администратора.<?php else: ?>Почтовое уведомление не отправлено: SMTP ещё не настроен или произошла ошибка.<?php endif; ?></p><?php else: ?><h1>Форма не отправлена</h1><p class="auth-lead">Не удалось подтвердить отправку. Вернитесь на страницу контактов и повторите попытку.</p><?php endif; ?><div class="auth-links"><a href="contacts.php">Вернуться к контактам</a><a href="index.html">На главную</a></div></section></div></main><script src="/js/main.js" defer></script></body></html>
