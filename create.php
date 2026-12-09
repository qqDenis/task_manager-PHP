<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Користувач натиснув кнопку "Зберегти" і відправив форму
    echo "<pre>";
    var_dump($_POST);
    echo "</pre>";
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
    </style>
</head>
<body>
    <header>
        <h1>Створити нове завдання</h1>
        <p><a href="index.php">Повернутись до списку</a></p>
    </header>
    <main>
        <form action="create.php" method="POST">
            <div class="form-group">
                <label for="title">Назва завдання:</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="description">Опис завдання:</label>
                <textarea id="description" name="description" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="priority">Пріоритет:</label>
                <select id="priority" name="priority">
                    <option value="Low">Low</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="High">High</option>
                </select>
            </div>

            <button type="submit">Зберегти</button>
        </form>
    </main>
</body>
</html>