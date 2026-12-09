```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    var_dump($_FILES);
    echo "</pre>";

    $title = htmlspecialchars(trim($_POST['title'] ?? ''));
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $priority = htmlspecialchars(trim($_POST['priority'] ?? 'Medium'));

    if (empty($title)) {$errors[] = "Назва є обов'язковою для заповнення!";
    }

    if (empty($description)) {$errors[] = "Опис є обов'язковим для заповнення!";
    }

    // Валідація розширення та розміру файлу
    if (isset($_FILES['avatar']) &&$_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileName =$_FILES['avatar']['name'];
        $fileSize =$_FILES['avatar']['size'];

        if ($fileSize > 2 * 1024 * 1024) {$errors[] = "Файл завеликий! Максимальний розмір — 2 МБ.";
        }

        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (!in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {$errors[] = "Неприпустимий формат файлу! Дозволено лише JPG та PNG.";
        }
    } elseif (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {$errors[] = "Помилка під час завантаження файлу.";
    }

    // Збереження файлу у папку uploads
    if (empty($errors) && isset($_FILES['avatar']) &&$_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $destination = 'uploads/' . basename($_FILES['avatar']['name']);
        move_uploaded_file($_FILES['avatar']['tmp_name'],$destination);
    }
}
```
![Результат](Screenshot_13.png)
![Результат](Screenshot_14.png)