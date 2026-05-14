<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
        header('Location: index.php');
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, email, password, CONCAT(first_name, ' ', last_name) as full_name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'];
            $_SESSION['user_name'] = $user['last_name'];
            $_SESSION['user_name'] = $user['phone'];
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['error'] = 'Invalid email or password';
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Login error. Please try again.';
    }
}

header('Location: index.php');
exit;
?>