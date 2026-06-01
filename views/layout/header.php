<?php
$isLoggedIn = isset($_SESSION['user_id']);
$userLogin = $_SESSION['user_login'] ?? '';
$currentRoute = $_GET['route'] ?? 'index/main';
$cart = $_SESSION['cart'] ?? [];
$cartCount = array_sum(array_map('intval', $cart));

$navItems = [
    'index/main' => 'Головна',
    'catalog/list' => 'Категорії',
    'cart/index' => 'Кошик',
];

// Show admin link only for admin sessions
// Show admin link only for logged-in admin users
if ($isLoggedIn && !empty($_SESSION['is_admin'])) {
    $navItems['admin/index'] = 'Адмін';
}

// Show register only for guests
if (!$isLoggedIn) {
    $navItems['auth/register'] = 'Реєстрація';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?: 'Bordo Wear') ?> - магазин одягу</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <a href="#main-content" class="skip-link">Перейти до вмісту</a>
    <header class="header">
        <div class="container header__inner">
            <a href="index.php" class="header__logo" aria-label="Bordo Wear головна">
                <span class="header__logo-mark">BW</span>
                <span>Bordo Wear</span>
            </a>

            <nav class="nav" aria-label="Основна навігація">
                <ul class="nav__list">
                    <?php foreach ($navItems as $route => $label): ?>
                        <li class="nav__item">
                            <a href="index.php?route=<?= $route ?>"
                               class="nav__link<?= $currentRoute === $route ? ' nav__link--active' : '' ?>">
                                <?= htmlspecialchars($label) ?>
                                <?php if ($route === 'cart/index' && $cartCount > 0): ?>
                                    <span class="nav__badge"><?= $cartCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="header__auth">
                <?php if ($isLoggedIn): ?>
                    <a href="index.php?route=auth/profile" class="header__auth-link">Профіль: <?= htmlspecialchars($userLogin) ?></a>
                    <a href="index.php?route=auth/orders" class="header__auth-link">Мої замовлення</a>
                    <a href="index.php?route=auth/logout" class="header__auth-link header__auth-link--ghost">Вийти</a>
                <?php else: ?>
                    <a href="index.php?route=auth/login" class="header__auth-link header__auth-link--ghost">Увійти</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="main" id="main-content">
        <?php
        if (!empty($_SESSION['flash_success'])):
            $flash = $_SESSION['flash_success'];
            unset($_SESSION['flash_success']);
        ?>
            <div class="container">
                <div class="alert alert--success" role="alert"><?= htmlspecialchars($flash) ?></div>
            </div>
        <?php endif; ?>
