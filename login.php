<?php
require __DIR__ . '/includes/db.php';
session_start();

$msg = '';
$dump = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT id, username FROM users WHERE username='$username' AND password='$password'";
    $res = $conn->query($sql);

    if ($res === false) {
        $msg = 'Ошибка SQL: ' . $conn->error;
    } elseif ($res->num_rows > 0) {
        $rows = [];
        while ($r = $res->fetch_assoc()) {
            $rows[] = htmlspecialchars($r['username']);
        }
        $loginName = $rows[0];
        $_SESSION['user'] = $loginName;
        setcookie('user', $loginName, time() + 3600, '/');
        if (count($rows) > 1) {
            $dump = 'Результат запроса: ' . implode(' | ', $rows);
        }
        header('Location: welcome.php');
        if (!$dump) exit;
    } else {
        $msg = 'Неверный логин или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Авторизация</title></head>
<body>
  <h1>Авторизация</h1>
  <?php if ($msg)  echo "<p>$msg</p>"; ?>
  <?php if ($dump) echo "<pre>$dump</pre>"; ?>
  <form method="POST" action="login.php">
    <p><input type="text" name="username" placeholder="Логин" required></p>
    <p><input type="password" name="password" placeholder="Пароль"></p>
    <p><button type="submit">Войти</button></p>
  </form>
  <p><a href="registration.php">Регистрация</a></p>
</body>
</html>
