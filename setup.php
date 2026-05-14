<?php
// setup.php - RUN ONCE THEN DELETE
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$username = 'pizzalover69';
$password = 'pizzalover';

echo "<h2>🚀 Catering Website Setup</h2>";

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS catering_db");
    echo "✅ <strong>Database 'catering_db' created</strong><br><br>";
    
    // Use database
    $pdo->exec("USE catering_db");
    
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✅ <strong>Users table created</strong><br><br>";
    
    // Insert demo user
    $demoEmail = 'demo@alexandras.com';
    $demoPassword = password_hash('password123', PASSWORD_DEFAULT);
    $demoName = 'Demo Client';
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (email, password, full_name) VALUES (?, ?, ?)");
    $stmt->execute([$demoEmail, $demoPassword, $demoName]);
    
    echo "✅ <strong>Demo user created!</strong><br>";
    echo "<div style='background:#e8f5e8;padding:20px;border-radius:10px;border-left:5px solid #4caf50;'>";
    echo "<h3>🎉 Setup Complete!</h3>";
    echo "<strong>Login Credentials:</strong><br>";
    echo "Email: <code>demo@alexandras.com</code><br>";
    echo "Password: <code>password123</code><br><br>";
    echo "<a href='index.php' style='background:#e65c00;color:white;padding:12px 24px;text-decoration:none;border-radius:25px;font-weight:bold;'>🌐 Open Website</a>";
    echo "</div>";
    
} catch(PDOException $e) {
    echo "❌ <strong>Error:</strong> " . $e->getMessage();
}
?>