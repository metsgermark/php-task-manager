<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? SITE_NAME) ?></title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="index.php"><?= e(SITE_NAME) ?></a>

        <nav>
            <?php if (isLoggedIn()): ?>
                <a href="tasks.php">Задачи</a>
                <?php if (isAdmin()): ?>
                    <a href="task_create.php">Создать задачу</a>
                    <a href="users.php">Сотрудники</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>

        <div class="user-box">
            <?php if (isLoggedIn()): ?>
                <span class="user-name"><?= e($_SESSION['name']) ?></span>
                <span class="badge badge-role"><?= isAdmin() ? 'админ' : 'работник' ?></span>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="login.php">Войти</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="container header-phone">Тел.: <?= e(SITE_PHONE) ?></div>
</header>

<main class="container">
<?php foreach (getFlashes() as $flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['text']) ?></div>
<?php endforeach; ?>