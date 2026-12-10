<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
if (current_user()) { header('Location: /public/php/dashboard.php'); exit; }
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/png" href="/public/images/favicon-rks.png"><title>Личный кабинет — ВКС</title><link rel="stylesheet" href="/public/css/style.css"><link rel="stylesheet" href="/public/css/auth.css"><link rel="stylesheet" href="/public/css/finish.css"><link rel="stylesheet" href="/public/css/reference.css"><link rel="stylesheet" href="/public/css/enhancements.css">  <link rel="stylesheet" href="/public/css/site-refinement.css?v=20261209e">
    <link rel="stylesheet" href="/public/css/header-consistency.css?v=20261209f">
</head>
<body class="page-inner">
<header class="site-header"><div class="container header-main"><a class="brand" href="/public/html/index.html" aria-label="На главную"><img class="brand-logo" src="/public/images/rks-togliatti-logo.png" width="1040" height="260" alt="Волжские коммунальные системы" srcset="/public/images/rks-togliatti-logo-display-230.png 230w, /public/images/rks-togliatti-logo-display-460.png 460w, /public/images/rks-togliatti-logo.png 1040w" sizes="(max-width: 700px) 168px, 230px"></a><a class="account-link" href="/public/html/index.html">На главную</a></div></header>
<main class="auth-section"><div class="container"><section class="auth-card"><span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Добро пожаловать</h1><p class="auth-lead">Выберите действие: войти в существующий аккаунт или зарегистрироваться.</p>
<div class="auth-choice"><a href="/public/php/register.php"><strong>Регистрация</strong><span>Создать личный кабинет</span></a><a href="/public/php/login.php"><strong>Вход</strong><span>У меня уже есть аккаунт</span></a></div>
<p class="auth-note" style="margin-top:22px">Учебная версия проекта: доступны аккаунты и обращения. Сведения о лицевых счетах, начислениях, платежах и приборах учёта не подключены к системам предприятия.</p></section></div></main>
<script src="/public/js/main.js" defer></script><script src="/public/js/site-ui.js?v=20261209b" defer></script></body></html>
