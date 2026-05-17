<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "wedding";

$conn = new mysqli($host, $user, $password, $dbname);

// проверка подключения
if ($conn->connect_error) {
  die("Ошибка подключения к БД: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>