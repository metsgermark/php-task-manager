<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();

// Удаление только через POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('tasks.php');
}
checkCsrf();

$id = (int)($_POST['id'] ?? 0);

// Удаляем только свою задачу
$stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ? AND creator_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);

if ($stmt->rowCount() > 0) {
    setFlash('success', 'Задача удалена');
} else {
    setFlash('error', 'Задача не найдена или принадлежит другому администратору');
}

redirect('tasks.php');