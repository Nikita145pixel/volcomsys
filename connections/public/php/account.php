<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
if (current_user()) { header('Location: dashboard.php'); exit; }
?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Личный кабинет — ВКС</title><link rel="stylesheet" href="/css/style.css"><link rel="stylesheet" href="/css/auth.css"></head>
<body class="page-inner">
<header class="site-header"><div class="container header-main"><a class="brand" href="index.html" aria-label="На главную"><img class="brand-logo" src="/images/volzhskie-kommunalnye-sistemy-logo.png" alt="Волжские коммунальные системы"></a><a class="account-link" href="index.html">На главную</a></div></header>
<main class="auth-section"><div class="container"><section class="auth-card"><span class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</span><h1>Добро пожаловать</h1><p class="auth-lead">Выберите действие: войти в существующий аккаунт или зарегистрироваться.</p>
<div class="auth-choice"><a href="register.php"><strong>Регистрация</strong><span>Создать личный кабинет</span></a><a href="login.php"><strong>Вход</strong><span>У меня уже есть аккаунт</span></a></div>
<p class="auth-note" style="margin-top:22px">Учебная версия проекта: доступны аккаунты и обращения. Сведения о лицевых счетах, начислениях, платежах и приборах учёта не подключены к системам предприятия.</p></section></div></main>
<script src="/js/main.js" defer></script></body></html>
