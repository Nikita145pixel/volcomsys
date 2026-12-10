<?php
/** Shared site header. Set $siteHeaderMode to "logout" for authenticated pages. */
$siteHeaderMode = $siteHeaderMode ?? 'account';
$siteHeaderLogoutAction = $siteHeaderLogoutAction ?? '/public/php/logout.php';
?>
<header class="site-header">
  <div class="container header-main">
    <a class="brand" href="/public/html/index.html" aria-label="Волжские коммунальные системы — на главную">
      <img class="brand-logo" src="/public/images/volzhskie-kommunalnye-sistemy-logo.png" alt="Волжские коммунальные системы" width="720" height="193" decoding="async" srcset="/public/images/volzhskie-kommunalnye-sistemy-logo-display-230.png 230w, /public/images/volzhskie-kommunalnye-sistemy-logo-display-460.png 460w, /public/images/volzhskie-kommunalnye-sistemy-logo.png 720w" sizes="(max-width: 700px) 168px, 230px">
    </a>
    <nav aria-label="Основная навигация" class="main-nav"><div class="nav-inner">
      <a class="nav-link" href="/public/html/about.html">О компании</a><a class="nav-link" href="/public/html/services.html">Услуги</a><a class="nav-link" href="/public/html/subscribers.html">Абонентам</a><a class="nav-link" href="/public/html/outages.html">Отключения</a><a class="nav-link" href="/public/html/tariffs.html">Тарифы</a><a class="nav-link" href="/public/html/news.html">Новости</a><a class="nav-link" href="/public/html/documents.html">Документы</a><a class="nav-link" href="/public/php/contacts.php">Контакты</a>
    </div></nav>
    <div class="header-right">
      <button type="button" class="search-link"  aria-label="Поиск по сайту" title="Поиск по сайту"><svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.7"></circle><path d="m16 16 5 5"></path></svg></button>
      <?php if ($siteHeaderMode === 'logout'): ?>
        <form class="header-logout-form" action="<?=e($siteHeaderLogoutAction)?>" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><button class="account-link" type="submit">Выйти</button></form>
      <?php else: ?>
        <a class="account-link" href="/public/php/account.php"><span class="account-symbol" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.4"></circle><path d="M5.2 20c.7-3.1 3.2-4.8 6.8-4.8s6.1 1.7 6.8 4.8"></path></svg></span><span class="account-label">Личный кабинет</span></a>
      <?php endif; ?>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-label="Открыть меню"><span class="menu-icon" aria-hidden="true"><i></i><i></i><i></i></span><span class="menu-toggle-label">Меню</span></button>
    </div>
    <nav aria-label="Мобильная навигация" class="mobile-nav"><a class="nav-link" href="/public/html/about.html">О компании</a><a class="nav-link" href="/public/html/services.html">Услуги</a><a class="nav-link" href="/public/html/subscribers.html">Абонентам</a><a class="nav-link" href="/public/html/outages.html">Отключения</a><a class="nav-link" href="/public/html/tariffs.html">Тарифы</a><a class="nav-link" href="/public/html/news.html">Новости</a><a class="nav-link" href="/public/html/documents.html">Документы</a><a class="nav-link" href="/public/php/contacts.php">Контакты</a><a class="nav-link" href="/public/html/sections.html">Все разделы</a></nav>
  </div>
</header>
