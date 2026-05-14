<?php
try {
    $host = 'localhost';
    $dbname = 'catering_db';
    $username = 'pizzalover69';     // ✅ XAMPP default
    $password = 'pizzalover';         // ✅ XAMPP default (empty)
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Database Error: " . $e->getMessage() . "<br>1. Create 'catering_db' database<br>2. Check username/password");
}

// Auto-create table + demo user
$createTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$createMealTable = "CREATE TABLE IF NOT EXISTS meal_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    delivery_date DATE NOT NULL,
    delivery_time TIME NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$createMealTable = "CREATE TABLE IF NOT EXISTS meal_services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    delivery_date DATE NOT NULL,
    delivery_time TIME NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$pdo->exec($createTable);

// Add demo user
$demoEmail = 'demo@alexandras.com';
$checkDemo = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$checkDemo->execute([$demoEmail]);
if (!$checkDemo->fetch()) {
    $demoPass = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, phone, password) VALUES ('Demo', 'User', ?, '555-123-4567', ?)");
    $stmt->execute([$demoEmail, $demoPass]);
}
?>