<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($formAction) ?>" class="form-card">
    <?= csrfField() ?>
    <?php if (!empty($formTask['id'])): ?>
        <input type="hidden" name="id" value="<?= (int)$formTask['id'] ?>">
    <?php endif; ?>

    <label>Название задачи
        <input type="text" name="title" maxlength="255" required
               value="<?= e($formTask['title'] ?? '') ?>">
    </label>

    <label>Описание
        <textarea name="description" rows="5"><?= e($formTask['description'] ?? '') ?></textarea>
    </label>

    <label>Исполнитель
        <select name="assignee_id" required>
            <option value="">— выберите сотрудника —</option>
            <?php foreach ($workers as $w): ?>
                <option value="<?= (int)$w['id'] ?>"
                    <?= (int)($formTask['assignee_id'] ?? 0) === (int)$w['id'] ? 'selected' : '' ?>>
                    <?= e($w['name']) ?> (<?= e($w['email']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Срок выполнения
        <input type="date" name="deadline" value="<?= e($formTask['deadline'] ?? '') ?>">
    </label>

    <?php if (!empty($formTask['id'])): ?>
        <label>Статус
            <select name="status">
                <?php foreach (TASK_STATUSES as $key => $label): ?>
                    <option value="<?= e($key) ?>"
                        <?= ($formTask['status'] ?? '') === $key ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    <?php endif; ?>

    <div class="form-actions">
        <button class="btn" type="submit"><?= e($submitLabel) ?></button>
        <a class="btn btn-light" href="tasks.php">Отмена</a>
    </div>
</form>