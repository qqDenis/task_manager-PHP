```php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username =$_POST['username'] ?? '';
    $password =$_POST['password'] ?? '';

    if ($username === 'admin' && $password === '12345') {$_SESSION['is_logged_in'] = true;
        $_SESSION['user_name'] = 'Адміністратор';
        header('Location: index.php');
        exit;
    } else {
        $error = "Невірний логін або пароль!";
    }
}
```

![Результат](Screenshot_15.png)
![Результат](Screenshot_16.png)