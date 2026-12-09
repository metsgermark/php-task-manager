<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('tasks.php');
}
checkCsrf();

// Статус меняет только работник и только у своих задач
if (isAdmin()) {
    setFlash('error', 'Администратор меняет статус через редактирование задачи');
    redirect('tasks.php');
}

$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!array_key_exists($status, TASK_STATUSES)) {
    setFlash('error', 'Некорректный статус');
    redirect('tasks.php');
}

$stmt = $pdo->prepare('UPDATE tasks SET status = ? WHERE id = ? AND assignee_id = ?');
$stmt->execute([$status, $id, $_SESSION['user_id']]);

if ($stmt->rowCount() > 0) {
    setFlash('success', 'Статус изменён на «' . statusLabel($status) . '»');
} else {
    setFlash('error', 'Задача не найдена или назначена не на вас (либо статус уже такой)');
}

redirect('tasks.php');