<?php
// config.php - Подключение к базе данных
session_start();

$host = 'localhost';
$dbname = 'xfitness_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// Функция для проверки авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Функция для получения данных пользователя
function getUser($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Функция для активного абонемента пользователя
function getActiveMembership($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT um.*, m.name, m.price, m.duration_days 
        FROM user_memberships um
        JOIN memberships m ON um.membership_id = m.id
        WHERE um.user_id = ? AND um.status = 'active' AND um.expiry_date >= CURDATE()
        ORDER BY um.expiry_date ASC LIMIT 1
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}
?>