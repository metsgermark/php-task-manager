<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();

$sql = "SELECT u.id, u.name, u.email, u.created_at,
               COUNT(t.id) AS tasks_total,
               COALESCE(SUM(t.status = 'done'), 0) AS tasks_done
        FROM users u
        LEFT JOIN tasks t ON t.assignee_id = u.id
        WHERE u.role = 'worker'
        GROUP BY u.id
        ORDER BY u.name";
$workers = $pdo->query($sql)->fetchAll();

$pageTitle = 'Сотрудники';
require __DIR__ . '/includes/header.php';
?>

<h1>Сотрудники</h1>

<?php if (!$workers): ?>
    <p class="empty">Сотрудников пока нет.</p>
<?php else: ?>
<table>
    <thead>
        <tr><th>№</th><th>Имя</th><th>Email</th><th>Всего задач</th><th>Выполнено</th></tr>
    </thead>
    <tbody>
    <?php foreach ($workers as $w): ?>
        <tr>
            <td><?= (int)$w['id'] ?></td>
            <td><?= e($w['name']) ?></td>
            <td><?= e($w['email']) ?></td>
            <td><?= (int)$w['tasks_total'] ?></td>
            <td><?= (int)$w['tasks_done'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>