<?php require_once dirname(__DIR__, 2) . '/app/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png">
  <meta name="description" content="Свяжитесь с ООО «Волжские коммунальные системы» удобным способом.">
  <title>Контакты — Волжские коммунальные системы</title>
  <link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/finish.css">
<link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
<link rel="stylesheet" href="/public/css/page-hero-themes.css?v=20261209c">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head>
<body class="page-contacts"   data-page-hero="contacts">

<?php require_once dirname(__DIR__, 2) . '/app/Views/site-header.php'; ?>
<main>
<section class="page-hero"><div class="container"><div class="breadcrumbs"><a href="/public/html/index.html">Главная</a><span>/</span><span>Контакты</span></div><span class="eyebrow">ВОЛЖСКИЕ КОММУНАЛЬНЫЕ СИСТЕМЫ</span><h1>Контактная информация</h1><p>Свяжитесь с ООО «Волжские коммунальные системы» удобным способом.</p></div></section><section class="page-content"><div class="container"><div class="contact-cards"><div class="contact-card"><span class="eyebrow">АДРЕС</span><h2>Мы находимся</h2><p>445007, Самарская область, г.о. Тольятти, бульвар 50 лет Октября, д. 50</p></div><div class="contact-card"><span class="eyebrow">ТЕЛЕФОН</span><h2>Приёмная</h2><a href="tel:+78482790370">+7 (8482) 79-03-70</a><p>Абонентская служба: <a href="tel:+78482790371">79-03-71</a></p></div><div class="contact-card"><span class="eyebrow">ЭЛЕКТРОННАЯ ПОЧТА</span><h2>Напишите нам</h2><a href="mailto:info@volcomsys.ru">info@volcomsys.ru</a></div></div><figure class="contact-photo-band"><img src="https://volcomsys.ru/userfiles/%D0%BF%D1%80%D0%BE%D0%B2%D0%B5%D1%80%D0%BA%D0%B0%20%D0%BA%D0%BE%D0%BB%D0%BE%D0%B4%D1%86%D0%B5%D0%B2.jpg" alt="Специалист РКС-Тольятти проверяет городской колодец" decoding="async" loading="lazy" data-fallback="https://volcomsys.ru/userfiles/%D0%94%D0%9E%D0%9A%D0%90-26_9.JPG" width="1600" height="600"><figcaption>Обслуживание городской инженерной инфраструктуры · фото с официального сайта</figcaption></figure><div class="contact-detail"><div><h2>Аварийная служба</h2><p>По вопросам аварийных ситуаций на сетях водоснабжения и водоотведения:</p><p><b>+7 (8482) 55-80-35</b><br><b>+7 (8482) 55-70-95</b></p></div><div><h2>График приёма</h2><p>Понедельник — четверг: 08:00–17:00<br>Пятница: 08:00–14:30</p></div></div><section class="form-section" id="feedback"><div><span class="eyebrow">ОБРАТНАЯ СВЯЗЬ</span><h2>Напишите нам</h2><p>Опишите вопрос, укажите контакт для ответа и отправьте обращение. Оно сохранится в системе сайта.</p></div><form class="demo-form" action="/public/php/submit-contact.php" method="post" data-client-validation>
  <div class="form-trap" aria-hidden="true"><label>Не заполняйте это поле<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <label>Ваше имя<input required name="name" maxlength="120" placeholder="Как к вам обращаться"></label>
  <label>Телефон или e-mail<input required name="contact" maxlength="190" placeholder="Контакт для ответа"></label>
  <label>Сообщение<textarea required name="message" rows="4" maxlength="5000" placeholder="Опишите ваш вопрос"></textarea></label>
  <label class="consent"><input type="checkbox" name="consent" value="1" required> Согласен на обработку персональных данных в рамках учебного проекта</label>
  <button class="btn btn-primary" type="submit">Отправить обращение </button>
</form></section></div></section>
</main>

<footer class="site-footer"><div class="container footer-grid">
  <div class="footer-brand"><a class="brand brand-light" href="/public/html/index.html"><img class="brand-logo" src="/public/images/rks-togliatti-logo-light.png" width="1040" height="260" alt="Волжские коммунальные системы" srcset="/public/images/rks-togliatti-logo-light-display-230.png 230w, /public/images/rks-togliatti-logo-light-display-460.png 460w, /public/images/rks-togliatti-logo-light.png 1040w" sizes="(max-width: 700px) 168px, 230px"></a>
  <p>Водоснабжение и водоотведение в Тольятти.</p></div>
  <div><h3>Разделы</h3><a href="/public/html/about.html">О компании</a><a href="/public/html/subscribers.html">Абонентам</a><a href="/public/html/services.html">Услуги</a><a href="/public/html/news.html">Новости</a></div>
  <div><h3>Контакты</h3><p>445007, Самарская область,<br>г. Тольятти, б-р 50 лет Октября, 50</p><a href="tel:+78482790370">+7 (8482) 79-03-70</a><a href="mailto:info@volcomsys.ru">info@volcomsys.ru</a></div>
  <div><h3>Аварийная служба</h3><a href="tel:+78482557095">+7 (8482) 55-70-95</a><a href="tel:+78482558035">+7 (8482) 55-80-35</a><p class="footer-note">Информация и контакты приведены по материалам официального сайта.</p></div>
</div><div class="container footer-bottom"><span>© ООО «Волжские коммунальные системы»</span><a href="/public/html/documents.html">Документы</a></div></footer>
<script src="/public/js/main.js" defer></script>
<script src="/public/js/site-ui.js?v=20261209b" defer></script></body>
</html>