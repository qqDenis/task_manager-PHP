```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Санація (очищення) даних
    $title = htmlspecialchars(trim($_POST['title'] ?? ''));
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $priority = htmlspecialchars(trim($_POST['priority'] ?? 'Medium'));

    // Перевірка на порожнечу
    if (empty($title)) {$errors[] = "Назва є обов'язковою для заповнення!";
    }

    if (empty($description)) {$errors[] = "Опис є обов'язковим для заповнення!";
    }

    if (empty($errors)) {
        echo "<div style='color: green; margin-bottom: 15px;'><strong>Успіх!</strong> Дані пройшли перевірку та готові до збереження.</div>";
    }
}
```
![Результат](Screenshot_5.png)