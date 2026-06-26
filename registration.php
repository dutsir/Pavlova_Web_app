<?php
require __DIR__ . '/includes/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {
        $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
        $stmt->bind_param('ss', $username, $password);
        if ($stmt->execute()) {
            $msg = "Пользователь '$username' зарегистрирован. <a href='login.php'>Войти</a>";
        } else {
            $msg = 'Ошибка регистрации: ' . $conn->error;
        }
    } else {
        $msg = 'Заполните все поля.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Регистрация</title></head>
<body>
  <h1>Регистрация</h1>
  <?php if ($msg) echo "<p>$msg</p>"; ?>
  <form method="POST" action="registration.php">
    <p><input type="text" name="username" placeholder="Логин" required></p>
    <p><input type="password" name="password" placeholder="Пароль" required></p>
    <p><button type="submit">Зарегистрироваться</button></p>
  </form>
  <p><a href="login.php">Уже есть аккаунт? Войти</a></p>
</body>
</html>
