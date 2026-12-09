<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('tasks.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Сверяем пароль с хешем из БД
    if ($user && password_verify($pass, $user['password_hash'])) {
        session_regenerate_id(true); // защита от подмены сессии
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];

        setFlash('success', 'Вы вошли как ' . $user['name']);
        redirect('tasks.php');
    }

    $errors[] = 'Неверный email или пароль';
}

$pageTitle = 'Вход';
require __DIR__ . '/includes/header.php';
?>

<h1>Вход в систему</h1>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="form-card">
    <?= csrfField() ?>
    <label>Email
        <input type="email" name="email" value="<?= e($email) ?>" required>
    </label>
    <label>Пароль
        <input type="password" name="password" required>
    </label>
    <button class="btn" type="submit">Войти</button>
</form>

<p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>