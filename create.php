<?php
$errors = [];
$title = '';
$description = '';
$priority = 'Medium';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Крок 1. Санація (очищення) даних
    $title = htmlspecialchars(trim($_POST['title'] ?? ''));
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $priority = htmlspecialchars(trim($_POST['priority'] ?? 'Medium'));

    // Крок 2. Перевірка на порожнечу
    if (empty($title)) {
        $errors[] = "Назва є обов'язковою для заповнення!";
    }

    if (empty($description)) {
        $errors[] = "Опис є обов'язковим для заповнення!";
    }

    // Якщо помилок немає — форма пройшла валідацію
    if (empty($errors)) {
        echo "<div style='color: green; margin-bottom: 15px;'><strong>Успіх!</strong> Дані пройшли перевірку та готові до збереження.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Створити завдання — Task Manager</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], textarea, select {
            width: 300px;
            padding: 6px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px 15px;
            margin-bottom: 15px;
            width: 300px;
            border-radius: 4px;
        }
        .alert-danger p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Створити нове завдання</h1>
        <p><a href="index.php">Повернутись до списку</a></p>
    </header>
    <main>
        <!-- Крок 3. Виведення помилок над формою -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Крок 4. Збереження введених даних (Sticky Forms) -->
        <form action="create.php" method="POST">
            <div class="form-group">
                <label for="title">Назва завдання:</label>
                <input type="text" id="title" name="title" value="<?= $title ?>">
            </div>

            <div class="form-group">
                <label for="description">Опис завдання:</label>
                <textarea id="description" name="description" rows="4"><?= $description ?></textarea>
            </div>

            <div class="form-group">
                <label for="priority">Пріоритет:</label>
                <select id="priority" name="priority">
                    <option value="Low" <?= $priority === 'Low' ? 'selected' : '' ?>>Low</option>
                    <option value="Medium" <?= $priority === 'Medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="High" <?= $priority === 'High' ? 'selected' : '' ?>>High</option>
                </select>
            </div>

            <button type="submit">Зберегти</button>
        </form>
    </main>
</body>
</html>