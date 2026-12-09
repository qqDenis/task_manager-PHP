<?php
session_start();
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$errors = [];
$title = '';
$description = '';
$priority = 'Medium';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    var_dump($_FILES);
    echo "</pre>";

    $title = htmlspecialchars(trim($_POST['title'] ?? ''));
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $priority = htmlspecialchars(trim($_POST['priority'] ?? 'Medium'));

    if (empty($title)) {
        $errors[] = "Назва є обов'язковою для заповнення!";
    }

    if (empty($description)) {
        $errors[] = "Опис є обов'язковим для заповнення!";
    }

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['avatar']['tmp_name'];
        $fileName = $_FILES['avatar']['name'];
        $fileSize = $_FILES['avatar']['size'];

        $maxSize = 2 * 1024 * 1024;
        if ($fileSize > $maxSize) {
            $errors[] = "Файл завеликий! Максимальний розмір — 2 МБ.";
        }

        // Перевірка розширення (jpg або png)
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = "Неприпустимий формат файлу! Дозволено лише JPG та PNG.";
        }
    } elseif (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $errors[] = "Помилка під час завантаження файлу.";
    }

    if (empty($errors)) {
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            $destination = 'uploads/' . basename($_FILES['avatar']['name']);
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $destination)) {
                echo "<div style='color: green; margin-bottom: 15px;'><strong>Успіх!</strong> Завдання створено, а файл збережено у папку <code>uploads/</code>.</div>";
            } else {
                $errors[] = "Не вдалося перемістити файл у папку uploads.";
            }
        } else {
            echo "<div style='color: green; margin-bottom: 15px;'><strong>Успіх!</strong> Завдання створено (без вкладеного файлу).</div>";
        }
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
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="create.php" method="POST" enctype="multipart/form-data">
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

            <div class="form-group">
                <label for="avatar">Зображення / Аватар (JPG або PNG, до 2 МБ):</label>
                <input type="file" id="avatar" name="avatar" accept="image/png, image/jpeg">
            </div>

            <button type="submit">Зберегти</button>
        </form>
    </main>
</body>
</html>