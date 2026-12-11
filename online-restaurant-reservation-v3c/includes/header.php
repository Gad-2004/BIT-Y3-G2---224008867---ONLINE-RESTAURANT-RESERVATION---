<?php
$pageTitle = $pageTitle ?? 'FoodReserve';
$currentPage = $currentPage ?? '';
$paths = require __DIR__ . '/paths.php';
require_once __DIR__ . '/auth_session.php';
$loggedInUser = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($paths['css'], ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <header class="site-header">
        <a href="<?= htmlspecialchars($paths['base'] . 'index.php', ENT_QUOTES, 'UTF-8') ?>" class="brand">FoodReserve</a>
        <?php if ($loggedInUser): ?>
            <nav class="user-navigation" aria-label="User navigation">
                <a href="<?= htmlspecialchars($paths['pages'] . 'dashboard.php', ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a>
                <a href="<?= htmlspecialchars($paths['pages'] . 'restaurants.php', ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'restaurants' ? ' aria-current="page"' : '' ?>>Restaurants</a>
                <a href="<?= htmlspecialchars($paths['pages'] . 'about.php', ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'about' ? ' aria-current="page"' : '' ?>>About Us</a>
                <form class="logout-form" action="<?= htmlspecialchars($paths['base'] . 'logout.php', ENT_QUOTES, 'UTF-8') ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(createCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="logout-button" type="submit">Log out</button>
                </form>
            </nav>
        <?php else: ?>
            <nav class="guest-navigation" aria-label="Public navigation">
                <a href="<?= htmlspecialchars($paths['base'] . 'index.php', ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
                <a href="<?= htmlspecialchars($paths['pages'] . 'restaurants.php', ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'restaurants' ? ' aria-current="page"' : '' ?>>Restaurants</a>
                <a href="<?= htmlspecialchars($paths['pages'] . 'about.php', ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === 'about' ? ' aria-current="page"' : '' ?>>About Us</a>
            </nav>
        <?php endif; ?>
    </header>

