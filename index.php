<?php
require_once __DIR__ . '/includes/functions.php';

// Авторизованных сразу отправляем к задачам
if (isLoggedIn()) {
    redirect('tasks.php');
}

$pageTitle = 'Главная';
require __DIR__ . '/includes/header.php';
?>

<div class="welcome">
    <h1>Система управления задачами</h1>
    <p>Администратор создаёт задачи и назначает их сотрудникам.
       Сотрудник видит свои задачи и меняет их статус.</p>
    <div class="form-actions">
        <a class="btn" href="register.php">Регистрация</a>
        <a class="btn btn-light" href="login.php">Войти</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>