<?php
session_start();

// Настройки базы данных - ИЗМЕНИТЕ НА ВАШИ ДАННЫЕ ХОСТИНГА!
$host = 'localhost';
$db   = 'library';        // Имя вашей базы данных
$user = 'root';           // Имя пользователя БД (на хостинге может быть другое)
$pass = '';               // Пароль от БД (на хостинге обязательно укажите!)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Ошибка подключения к базе данных: ' . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
?>