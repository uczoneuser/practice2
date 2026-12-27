<?php
require_once __DIR__ . '/../php/helpers.php';
$pageTitle = $pageTitle ?? 'Книжный магазин «лист»';
$activePage = $activePage ?? '';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f6f1e8">
    <title><?= h($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css?v=9">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="лист — на главную"><span>лист</span></a>
        <button class="menu-toggle" type="button" aria-label="Открыть меню" aria-expanded="false">☰</button>
        <nav class="main-nav" id="mainNav">
            <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">Главная</a>
            <a class="<?= $activePage === 'catalog' ? 'active' : '' ?>" href="courses.php">Каталог</a>
            <a class="<?= $activePage === 'about' ? 'active' : '' ?>" href="about.php">О магазине</a>
            <a class="<?= $activePage === 'contacts' ? 'active' : '' ?>" href="contacts.php">Контакты</a>
        </nav>
        <div class="header-actions">
            <button class="theme-toggle" type="button" aria-label="Включить тёмную тему" title="Включить тёмную тему"><span class="theme-icon" aria-hidden="true">●</span></button>
            <a class="cart-link" href="cart.php" aria-label="Корзина">Корзина <span class="cart-count"><?= cartCount() ?></span></a>
            <?php if ($user): ?>
                <a class="account-link" href="<?= $user['role'] === 1 ? 'admin.php' : 'account.php' ?>"><?= h(explode(' ', $user['name'])[0]) ?></a>
                <a class="sign-link" href="php/logout.php">Выйти</a>
            <?php else: ?>
                <a class="sign-link" href="login.php">Войти</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main>
