<?php 
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Get user data
try {
    $stmt = $pdo->prepare("SELECT first_name, last_name, email, phone, created_at FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $_SESSION['error'] = 'Database error';
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Alexandra's Catering</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #f8f9fa; padding: 40px 0; min-height: 100vh;">
    <div class="container">
        <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); max-width: 1000px; margin: 0 auto;">
            <!-- Header -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
                <div>
                    <h1 style="color: #e65c00; font-size: 2.5rem; margin: 0;">
                        <i class="fas fa-tachometer-alt"></i> Client Dashboard
                    </h1>
                    <p style="color: #666; margin: 5px 0 0 0; font-size: 1.1rem;">
                        Welcome back, <strong><?php echo htmlspecialchars($user['first_name'] ?? $_SESSION['user_name']); ?>!</strong>
                    </p>
                </div>
                <a href="index.php?logout=1" style="background: linear-gradient(135deg, #e65c00, #ff8c00); color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 10px; box-shadow: 0 8px 20px rgba(230,92,0,0.3); transition: all 0.3s;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>

            <!-- User Info Card -->
            <div style="background: linear-gradient(135deg, #f0f8ff, #e3f2fd); padding: 30px; border-radius: 20px; margin-bottom: 30px; border-left: 5px solid #2196f3;">
                <h3 style="color: #1976d2; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-user-circle" style="font-size: 2rem;"></i> Account Information
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; font-size: 1.1rem;">
                    <div><strong>Name:</strong> <?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?></div>
                    <div><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? $_SESSION['user_email']); ?></div>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></div>
                    <div><strong>Member Since:</strong> <?php echo $user ? date('M j, Y', strtotime($user['created_at'])) : 'Recent'; ?></div>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
                <div class="service-card" style="text-align: center; padding: 2.5rem; transition: all 0.3s;">
                    <i class="fas fa-file-invoice-dollar" style="font-size: 4rem; color: #e65c00; margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.6rem; color: #333; margin-bottom: 1rem;">My Orders</h3>
                    <p style="color: #666; margin-bottom: 1.5rem; line-height: 1.6;">View order history, track deliveries, and manage invoices</p>
                    <a href="#" style="color: #e65c00; font-weight: bold; font-size: 1.1rem; text-decoration: none;">View Orders →</a>
                </div>
                
                <div class="service-card" style="text-align: center; padding: 2.5rem; transition: all 0.3s;">
                    <i class="fas fa-calendar-alt" style="font-size: 4rem; color: #e65c00; margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.6rem; color: #333; margin-bottom: 1rem;">Upcoming Events</h3>
                    <p style="color: #666; margin-bottom: 1.5rem; line-height: 1.6;">Manage your scheduled catering events and get updates</p>
                    <a href="#" style="color: #e65c00; font-weight: bold; font-size: 1.1rem; text-decoration: none;">View Events →</a>
                </div>
                
                <div class="service-card" style="text-align: center; padding: 2.5rem; transition: all 0.3s;">
                    <i class="fas fa-plus-circle" style="font-size: 4rem; color: #28a745; margin-bottom: 1.5rem;"></i>
                    <h3 style="font-size: 1.6rem; color: #333; margin-bottom: 1rem;">New Order</h3>
                    <p style="color: #666; margin-bottom: 1.5rem; line-height: 1.6;">Place a new catering order with priority service</p>
                    <a href="index.php#contact" style="color: #28a745; font-weight: bold; font-size: 1.1rem; text-decoration: none;">Order Now →</a>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>