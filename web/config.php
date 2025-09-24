<?php
session_start();

$host = 'localhost';
$dbname = 'chislabd';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Подключение успешно!"; // Для теста
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
?>