<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/Task.php';
require_once __DIR__ . '/TaskRepository.php';

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$repo = new TaskRepository(__DIR__ . '/tasks.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title    = trim($_POST['title'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '') ?: null;
        if (!empty($title)) {
            $repo->add($title, $deadline);
        }
    }

    if ($action === 'complete') {
        $repo->complete((int) ($_POST['id'] ?? 0));
    }

    if ($action === 'delete') {
        $repo->delete((int) ($_POST['id'] ?? 0));
    }

    header('Location: index.php');
    exit;
}

$tasks = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager (OOP)</title>
    <style>
        body { font-family: sans-serif; margin: 20px; max-width: 700px; }
        .stats { background: #f4f4f4; padding: 10px; margin: 15px 0; border-radius: 5px; font-weight: bold; }
        .add-form { margin-bottom: 20px; display: flex; gap: 10px; }
        .add-form input[type="text"] { flex: 1; padding: 6px; }
        .task-list { list-style: none; padding: 0; }
        .task-item { display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #ddd; }
        .status-done { color: green; font-weight: bold; }
        .status-overdue { color: red; font-weight: bold; }
        .status-progress { color: #d97706; font-weight: bold; }
        .actions form { display: inline; }
    </style>
</head>
<body>
    <header>
        <p>Привіт, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Адміністратор') ?></strong>! <a href="logout.php">[Вийти]</a></p>
        <h1>Task Manager</h1>
    </header>

    <main>
        <form class="add-form" action="index.php" method="POST">
            <input type="hidden" name="action" value="add">
            <input type="text" name="title" placeholder="Назва нового завдання..." required>
            <input type="date" name="deadline">
            <button type="submit">Додати</button>
        </form>

        <div class="stats">
            Всього: <?= count($tasks) ?> |
            Виконано: <?= $repo->countCompleted() ?> |
            Прострочено: <?= $repo->countOverdue() ?>
        </div>

        <ul class="task-list">
            <?php foreach ($tasks as $task): ?>
                <?php
                    $status = $task->getStatusLabel();
                    $statusClass = match ($status) {
                        'Виконано'    => 'status-done',
                        'Прострочено' => 'status-overdue',
                        default       => 'status-progress',
                    };
                ?>
                <li class="task-item">
                    <div>
                        <strong><?= htmlspecialchars($task->getTitle()) ?></strong>
                        <?php if ($task->getDeadline()): ?>
                            <small>(до <?= htmlspecialchars($task->getDeadline()) ?>)</small>
                        <?php endif; ?>
                        — <span class="<?= $statusClass ?>"><?= $status ?></span>
                    </div>
                    <div class="actions">
                        <?php if (!$task->isCompleted()): ?>
                            <form action="index.php" method="POST">
                                <input type="hidden" name="action" value="complete">
                                <input type="hidden" name="id" value="<?= $task->getId() ?>">
                                <button type="submit" title="Виконати">✓</button>
                            </form>
                        <?php endif; ?>
                        <form action="index.php" method="POST">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $task->getId() ?>">
                            <button type="submit" title="Видалити">✕</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>