<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($_POST['phone']);
    $event_date = $_POST['event_date'];
    $event_type = htmlspecialchars($_POST['event_type']);
    $message = htmlspecialchars($_POST['message']);
    
    // Here you would save to database or send email
    // For demo, just log it
    $to = "info@alexandras.com";
    $subject = "New Catering Inquiry - $event_type";
    $body = "Name: $name\nEmail: $email\nPhone: $phone\nDate: $event_date\nType: $event_type\nMessage: $message";
    
    // In production: mail($to, $subject, $body);
    
    header('Location: index.php#contact');
    exit;
}
?>