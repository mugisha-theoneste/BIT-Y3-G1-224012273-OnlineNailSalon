<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(url('home')) ?>">&#10086; <?= e(APP_NAME) ?></a>
    <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open menu" aria-expanded="false">&#9776;</button>
    <nav class="main-nav" id="mainNav">
        <a href="<?= e(url('home')) ?>">Home</a>
        <a href="<?= e(url('price-list')) ?>">Price list</a>
        <?php if (is_logged_in()): ?>
            <a href="<?= e(url('dashboard')) ?>">Dashboard</a>
            <?php if (is_admin()): ?>
                <a href="<?= e(url('technicians')) ?>">Technicians</a>
                <a href="<?= e(url('services')) ?>">Services</a>
                <a href="<?= e(url('users')) ?>">Users</a>
            <?php endif; ?>
            <a href="<?= e(url('appointments')) ?>"><?= is_admin() ? 'Appointments' : 'My appointments' ?></a>
            <a href="<?= e(url('appointment-form')) ?>" class="nav-cta">Book now</a>
            <span class="nav-user"><?= e(current_user()['username']) ?><?= is_admin() ? ' (admin)' : '' ?></span>
            <form method="post" action="<?= e(url('logout')) ?>" class="inline-form">
                <?= csrf_field() ?>
                <button type="submit" class="link-button">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= e(url('login')) ?>">Login</a>
            <a href="<?= e(url('register')) ?>" class="nav-cta">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <?php if (!empty($flash)): ?>
        <div class="flash flash-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
    <?php endif; ?>
    <?= $content ?>
</main>

<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?> &middot; Kigali, Rwanda</p>
</footer>
<script src="<?= e(asset('js/api.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php foreach (($scripts ?? []) as $pageScript): ?>
<script src="<?= e(asset($pageScript)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
