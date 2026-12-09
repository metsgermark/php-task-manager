<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'php_metsger_tasks');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'Task Manager');
define('SITE_PHONE', '+7 (999) 123-45-67');

// Допустимые статусы задачи
define('TASK_STATUSES', [
    'new'         => 'Новая',
    'in_progress' => 'В работе',
    'done'        => 'Выполнена',
]);