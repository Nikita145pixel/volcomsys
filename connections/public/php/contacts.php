<?php require_once dirname(__DIR__, 2) . '/app/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Свяжитесь с ООО «Волжские коммунальные системы» удобным способом.">
  <title>Контакты — Волжские коммунальные системы</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="page-contacts">

<header class="site-header">
<div class="container header-main">
    <a class="brand" href="index.html" aria-label="На главную"><img class="brand-logo" src="/images/volzhskie-kommunalnye-sistemy-logo.png" alt="Волжские коммунальные системы"></a>
    <div class="header-right">
      <div class="header-info"><span class="info-label">Аварийная служба</span><a href="tel:+78482557095">+7 (8482) 55-70-95</a></div>
      <a class="account-link" href="account.php" aria-label="Личный кабинет">Личный кабинет <span></span></a>
      <button class="menu-toggle" aria-label="Открыть меню" aria-expanded="false"><i></i><i></i><i></i></button>
    </div>
  </div>
  <nav class="main-nav"><div class="container nav-inner"><a class="nav-link " href="index.html">Главная</a><a class="nav-link " href="about.html">О компании</a><a class="nav-link " href="subscribers.html">Абонентам</a><a class="nav-link " href="tariffs.html">Тарифы</a><a class="nav-link " href="services.html">Услуги</a><a class="nav-link " href="news.html">Новости</a><a class="nav-link " href="documents.html">Документы</a><a class="nav-link active" href="contacts.php">Контакты</a><a class="nav-link" href="sections.html">Все разделы</a></div></nav>
  <div class="mobile-nav"><a class="nav-link " href="index.html">Главная</a><a class="nav-link " href="about.html">О компании</a><a class="nav-link " href="subscribers.html">Абонентам</a><a class="nav-link " href="tariffs.html">Тарифы</a><a class="nav-link " href="services.html">Услуги</a><a class="nav-link " href="news.html">Новости</a><a class="nav-link " href="documents.html">Документы</a><a class="nav-link active" href="contacts.php">Контакты</a><a class="nav-link" href="sections.html">Все разделы</a></div>
</header>
<main>
<section class="page-hero"><div class="container"><div class="breadcrumbs"><a href="index.html">Главная</a><span>/</span><span>Контакты</span></div><span class="eyebrow">ВОЛЖСКИЕ КОММУНАЛЬНЫЕ СИСТЕМЫ</span><h1>Контактная информация</h1><p>Свяжитесь с ООО «Волжские коммунальные системы» удобным способом.</p></div></section><section class="page-content"><div class="container"><div class="contact-cards"><div class="contact-card"><span class="eyebrow">АДРЕС</span><h2>Мы находимся</h2><p>445007, Самарская область, г.о. Тольятти, бульвар 50 лет Октября, д. 50</p></div><div class="contact-card"><span class="eyebrow">ТЕЛЕФОН</span><h2>Приёмная</h2><a href="tel:+78482790370">+7 (8482) 79-03-70</a><p>Абонентская служба: <a href="tel:+78482790371">79-03-71</a></p></div><div class="contact-card"><span class="eyebrow">ЭЛЕКТРОННАЯ ПОЧТА</span><h2>Напишите нам</h2><a href="mailto:info@volcomsys.ru">info@volcomsys.ru</a></div></div><div class="contact-detail"><div><h2>Аварийная служба</h2><p>По вопросам аварийных ситуаций на сетях водоснабжения и водоотведения:</p><p><b>+7 (8482) 55-80-35</b><br><b>+7 (8482) 55-70-95</b></p></div><div><h2>График приёма</h2><p>Понедельник — четверг: 08:00–17:00<br>Пятница: 08:00–14:30</p></div></div><section class="form-section" id="feedback"><div><span class="eyebrow">ОБРАТНАЯ СВЯЗЬ</span><h2>Напишите нам</h2><p>Опишите вопрос, укажите контакт для ответа и отправьте обращение. Оно сохранится в системе сайта.</p></div><form class="demo-form" action="submit-contact.php" method="post" data-client-validation>
  <div class="form-trap" aria-hidden="true"><label>Не заполняйте это поле<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <label>Ваше имя<input required name="name" maxlength="120" placeholder="Как к вам обращаться"></label>
  <label>Телефон или e-mail<input required name="contact" maxlength="190" placeholder="Контакт для ответа"></label>
  <label>Сообщение<textarea required name="message" rows="4" maxlength="5000" placeholder="Опишите ваш вопрос"></textarea></label>
  <label class="consent"><input type="checkbox" name="consent" value="1" required> Согласен на обработку персональных данных в рамках учебного проекта</label>
  <button class="btn btn-primary" type="submit">Отправить обращение <span></span></button>
</form></section></div></section>
</main>

<footer class="site-footer"><div class="container footer-grid">
  <div class="footer-brand"><a class="brand brand-light" href="index.html"><img class="brand-logo" src="/images/volzhskie-kommunalnye-sistemy-logo-light.png" alt="Волжские коммунальные системы"></a>
  <p>Водоснабжение и водоотведение в Тольятти.</p></div>
  <div><h3>Разделы</h3><a href="about.html">О компании</a><a href="subscribers.html">Абонентам</a><a href="services.html">Услуги</a><a href="news.html">Новости</a></div>
  <div><h3>Контакты</h3><p>445007, Самарская область,<br>г. Тольятти, б-р 50 лет Октября, 50</p><a href="tel:+78482790370">+7 (8482) 79-03-70</a><a href="mailto:info@volcomsys.ru">info@volcomsys.ru</a></div>
  <div><h3>Аварийная служба</h3><a href="tel:+78482557095">+7 (8482) 55-70-95</a><a href="tel:+78482558035">+7 (8482) 55-80-35</a><p class="footer-note">Информация и контакты приведены по материалам официального сайта.</p></div>
</div><div class="container footer-bottom"><span>© ООО «Волжские коммунальные системы»</span><a href="documents.html">Документы</a><span>Учебный проект · Редизайн сайта</span></div></footer>
<script src="/js/main.js" defer></script>
</body>
</html>