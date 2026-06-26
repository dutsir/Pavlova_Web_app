<?php
$host = getenv("DB_HOST") ?: "db";
$user = getenv("DB_USER") ?: "webuser";
$pass = getenv("DB_PASS") ?: "webpass";
$db   = getenv("DB_NAME") ?: "webapp";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Ошибка подключения к БД: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
