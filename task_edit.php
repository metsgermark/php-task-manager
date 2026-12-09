<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();

$id = (int)($_REQUEST['id'] ?? 0);

// Загружаем ТОЛЬКО свою задачу
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ? AND creator_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) {
    http_response_code(404);
    setFlash('error', 'Задача не найдена или принадлежит другому администратору');
    redirect('tasks.php');
}

$workers = $pdo->query("SELECT id, name, email FROM users WHERE role = 'worker' ORDER BY name")->fetchAll();

$errors = [];
$formTask = $task;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    [$errors, $data] = validateTask($_POST, $pdo);

    if (!$errors) {
        // Условие creator_id защищает от чужой записи даже при подмене id
        $stmt = $pdo->prepare(
            'UPDATE tasks
             SET title = ?, description = ?, assignee_id = ?, deadline = ?, status = ?
             WHERE id = ? AND creator_id = ?'
        );
        $stmt->execute([
            $data['title'],
            $data['description'],
            $data['assignee_id'],
            $data['deadline'],
            $data['status'],
            $id,
            $_SESSION['user_id'],
        ]);

        setFlash('success', 'Задача обновлена');
        redirect('tasks.php');
    }

    $formTask = array_merge($task, $_POST);
}

$pageTitle = 'Редактирование задачи';
$formAction = 'task_edit.php?id=' . $id;
$submitLabel = 'Сохранить';
require __DIR__ . '/includes/header.php';
?>

<h1>Редактирование задачи №<?= $id ?></h1>
<?php require __DIR__ . '/includes/task_form.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>