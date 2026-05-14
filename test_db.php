<?php
// test_db.php - Run this FIRST
$host = 'localhost';
$username = 'pizzalover69';
$password = 'pizzalover';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    echo "✅ MySQL Connected!<br>";
    
    // List databases
    $stmt = $pdo->query("SHOW DATABASES");
    echo "<strong>Available Databases:</strong><br>";
    foreach ($stmt as $row) {
        echo "- " . $row['Database'] . "<br>";
    }
    
} catch(PDOException $e) {
    echo "❌ MySQL Error: " . $e->getMessage();
}
?>