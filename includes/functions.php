<?php
// Запускаем сессию один раз
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

// Безопасный вывод в HTML (защита от XSS)
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

// Пускать только авторизованных
function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('error', 'Сначала войдите в систему');
        redirect('login.php');
    }
}

// Пускать только админов
function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) {
        http_response_code(403);
        die('Доступ запрещён: раздел только для администратора');
    }
}

// Одноразовые сообщения после редиректа
function setFlash(string $type, string $text): void {
    $_SESSION['flash'][] = ['type' => $type, 'text' => $text];
}

function getFlashes(): array {
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

// CSRF-токен против подделки запросов
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function checkCsrf(): void {
    if (!hash_equals(csrfToken(), $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Неверный CSRF-токен');
    }
}

function statusLabel(string $status): string {
    return TASK_STATUSES[$status] ?? $status;
}

// Общая валидация задачи для создания и редактирования
function validateTask(array $post, PDO $pdo): array {
    $errors = [];

    $title       = trim($post['title'] ?? '');
    $description = trim($post['description'] ?? '');
    $assigneeId  = (int)($post['assignee_id'] ?? 0);
    $deadline    = trim($post['deadline'] ?? '');
    $status      = $post['status'] ?? 'new';

    if (mb_strlen($title) < 3 || mb_strlen($title) > 255) {
        $errors[] = 'Название задачи: от 3 до 255 символов';
    }
    if (!array_key_exists($status, TASK_STATUSES)) {
        $errors[] = 'Некорректный статус';
    }

    // Назначать можно только работнику
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'worker'");
    $stmt->execute([$assigneeId]);
    if (!$stmt->fetch()) {
        $errors[] = 'Выберите исполнителя из списка сотрудников';
    }

    if ($deadline === '') {
        $deadline = null;
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $deadline);
        if (!$d || $d->format('Y-m-d') !== $deadline) {
            $errors[] = 'Некорректная дата срока';
        }
    }

    return [$errors, [
        'title'       => $title,
        'description' => $description,
        'assignee_id' => $assigneeId,
        'deadline'    => $deadline,
        'status'      => $status,
    ]];
}