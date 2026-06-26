<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Добро пожаловать</title></head>
<body>
  <h1>Привет, <?php echo htmlspecialchars($user); ?>!</h1>
  <p>Вы успешно авторизованы.</p>
  <p><a href="logout.php">Выйти</a></p>
</body>
</html>
