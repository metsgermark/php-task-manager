<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if (isAdmin()) {
    // Админ видит задачи, которые создал сам
    $sql = 'SELECT t.*, u.name AS person_name
            FROM tasks t
            JOIN users u ON u.id = t.assignee_id
            WHERE t.creator_id = ?
            ORDER BY t.created_at DESC';
} else {
    // Работник видит задачи, назначенные на него
    $sql = 'SELECT t.*, u.name AS person_name
            FROM tasks t
            JOIN users u ON u.id = t.creator_id
            WHERE t.assignee_id = ?
            ORDER BY t.created_at DESC';
}

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$tasks = $stmt->fetchAll();

$pageTitle = 'Задачи';
require __DIR__ . '/includes/header.php';
?>

<h1><?= isAdmin() ? 'Созданные мной задачи' : 'Мои задачи' ?></h1>

<?php if (isAdmin()): ?>
    <a class="btn" href="task_create.php">+ Создать задачу</a>
<?php endif; ?>

<?php if (!$tasks): ?>
    <p class="empty">Задач пока нет.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>№</th>
            <th>Задача</th>
            <th><?= isAdmin() ? 'Исполнитель' : 'Постановщик' ?></th>
            <th>Срок</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= (int)$task['id'] ?></td>
            <td>
                <strong><?= e($task['title']) ?></strong>
                <?php if ($task['description']): ?>
                    <div class="desc"><?= nl2br(e($task['description'])) ?></div>
                <?php endif; ?>
            </td>
            <td><?= e($task['person_name']) ?></td>
            <td><?= $task['deadline'] ? date('d.m.Y', strtotime($task['deadline'])) : '—' ?></td>
            <td><span class="badge status-<?= e($task['status']) ?>"><?= e(statusLabel($task['status'])) ?></span></td>
            <td>
                <?php if (isAdmin()): ?>
                    <a class="btn btn-small" href="task_edit.php?id=<?= (int)$task['id'] ?>">Изменить</a>
                    <form method="post" action="task_delete.php" class="inline"
                          onsubmit="return confirm('Удалить задачу?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                        <button class="btn btn-small btn-danger" type="submit">Удалить</button>
                    </form>
                <?php else: ?>
                    <form method="post" action="task_status.php" class="inline">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                        <select name="status">
                            <?php foreach (TASK_STATUSES as $key => $label): ?>
                                <option value="<?= e($key) ?>" <?= $task['status'] === $key ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-small" type="submit">Обновить</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>