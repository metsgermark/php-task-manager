<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();

$workers = $pdo->query("SELECT id, name, email FROM users WHERE role = 'worker' ORDER BY name")->fetchAll();

$errors = [];
$formTask = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    [$errors, $data] = validateTask($_POST, $pdo);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO tasks (title, description, creator_id, assignee_id, status, deadline)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['title'],
            $data['description'],
            $_SESSION['user_id'],
            $data['assignee_id'],
            'new',
            $data['deadline'],
        ]);

        setFlash('success', 'Задача создана (ID ' . $pdo->lastInsertId() . ')');
        redirect('tasks.php');
    }

    $formTask = $_POST; // сохраняем введённое при ошибке
}

$pageTitle = 'Новая задача';
$formAction = 'task_create.php';
$submitLabel = 'Создать задачу';
require __DIR__ . '/includes/header.php';
?>

<h1>Создание задачи</h1>

<?php if (!$workers): ?>
    <div class="alert alert-error">Нет ни одного сотрудника. Сначала зарегистрируйте пользователя с ролью «Работник».</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/task_form.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>