<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('tasks.php');
}

$errors = [];
$name = $email = '';
$role = 'worker';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = $_POST['role'] ?? 'worker';
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password_confirm'] ?? '';

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Имя: от 2 до 100 символов';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email';
    }
    if (!in_array($role, ['admin', 'worker'], true)) {
        $errors[] = 'Некорректная роль';
    }
    if (mb_strlen($pass) < 6) {
        $errors[] = 'Пароль должен быть не короче 6 символов';
    }
    if ($pass !== $pass2) {
        $errors[] = 'Пароли не совпадают';
    }

    // Проверка уникальности email
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Пользователь с таким email уже зарегистрирован';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role]);

        // Сразу авторизуем
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$pdo->lastInsertId();
        $_SESSION['name']    = $name;
        $_SESSION['role']    = $role;

        setFlash('success', 'Регистрация успешна. Добро пожаловать!');
        redirect('tasks.php');
    }
}

$pageTitle = 'Регистрация';
require __DIR__ . '/includes/header.php';
?>

<h1>Регистрация</h1>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="form-card">
    <?= csrfField() ?>
    <label>Имя
        <input type="text" name="name" value="<?= e($name) ?>" required>
    </label>
    <label>Email
        <input type="email" name="email" value="<?= e($email) ?>" required>
    </label>
    <label>Роль
        <select name="role">
            <option value="worker" <?= $role === 'worker' ? 'selected' : '' ?>>Работник</option>
            <option value="admin"  <?= $role === 'admin'  ? 'selected' : '' ?>>Администратор</option>
        </select>
    </label>
    <label>Пароль
        <input type="password" name="password" required>
    </label>
    <label>Подтверждение пароля
        <input type="password" name="password_confirm" required>
    </label>
    <button class="btn" type="submit">Зарегистрироваться</button>
</form>

<p>Уже есть аккаунт? <a href="login.php">Войти</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>