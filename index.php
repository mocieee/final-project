<?php 
session_start();
require_once 'config.php';

// Check if logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alexandra's Catering Services</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <h2><i class="fas fa-utensils"></i> Alexandra's Catering</h2>
                </div>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="?logout=1" class="logout-btn">Logout</a></li>
                    <?php else: ?>
                        <li><a href="#" onclick="openLogin()">Login</a></li>
                    <?php endif; ?>
                </ul>
                <div class="magic">
                    <a href="#contact" class="magic1">Contact</a>
                </div>
                <div class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

<?php if (!$isLoggedIn): ?>
<div id="loginModal" class="login-modal">
    <div class="login-container">
        <span class="close-modal" onclick="closeLogin()">&times;</span>
        <div class="login-logo">
            <i class="fas fa-utensils"></i>
        </div>
        <h2 class="login-h2">Client Portal</h2>
        <p class="login-subtitle">Sign in to manage your orders</p>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; border-left: 4px solid #28a745; margin-bottom: 20px;">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <div class="demo-info">
            <strong>Demo:</strong> demo@alexandras.com / password123
        </div>

        <div class="auth-tabs">
            <button class="tab-btn active" onclick="switchTab('login')">Sign In</button>
            <button class="tab-btn" onclick="switchTab('signup')">Sign Up</button>
        </div>

        <form id="loginForm" method="POST" action="login.php" class="auth-form active">
            <div class="login-form-group">
                <i class="fas fa-envelope login-icon"></i>
                <input type="email" name="email" id="loginEmail" placeholder="Email address" required>
            </div>
            <div class="login-form-group">
                <i class="fas fa-lock login-icon"></i>
                <input type="password" name="password" id="loginPassword" placeholder="Password" required>
                <i class="fas fa-eye-slash password-toggle" id="togglePassword" onclick="togglePassword('loginPassword', this)"></i>
            </div>
            <label class="checkbox-group">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <form id="signupForm" method="POST" action="signup.php" class="auth-form">
            <div class="login-form-group">
                <i class="fas fa-user login-icon"></i>
                <input type="text" name="first_name" id="firstName" placeholder="First Name" required>
            </div>
            <div class="login-form-group">
                <i class="fas fa-user login-icon"></i>
                <input type="text" name="last_name" id="lastName" placeholder="Last Name" required>
            </div>
            <div class="login-form-group">
                <i class="fas fa-phone login-icon"></i>
                <input type="tel" name="phone" id="phone" placeholder="Phone Number" required>
            </div>
            <div class="login-form-group">
                <i class="fas fa-envelope login-icon"></i>
                <input type="email" name="email" id="signupEmail" placeholder="Email address" required>
            </div>
            <div class="login-form-group">
                <i class="fas fa-lock login-icon"></i>
                <input type="password" name="password" id="signupPassword" placeholder="Password" required minlength="6">
                <i class="fas fa-eye-slash password-toggle" onclick="togglePassword('signupPassword', this)"></i>
            </div>
            <div class="login-form-group">
                <i class="fas fa-lock login-icon"></i>
                <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm Password" required minlength="6">
                <i class="fas fa-eye-slash password-toggle" onclick="togglePassword('confirmPassword', this)"></i>
            </div>
            <label class="checkbox-group">
                <input type="checkbox" name="terms" required> I agree to the <a href="#" class="terms-link">Terms & Conditions</a>
            </label>
            <button type="submit" class="login-btn signup-btn">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <div class="auth-switch">
            <p id="switchText">
                Don't have an account? <a href="#" onclick="switchTab('signup')">Sign up here</a>
            </p>
        </div>
    </div>
</div>
<?php endif; ?>

    <div class="hero-container" id="home">
        <section class="top">
            <div class="Top">
                <div class="fonter">
                    <h1>Welcome to Alexandra's Catering</h1>
                </div>
                <p>Choose the perfect catering solution for your needs</p>
            </div>
        </section>
    </div>

    <div class="cards">
        <div class="card">
            <img src="pictures/delivery.jpg" alt="Meal delivery">
            <div class="card-content">
                <h2>For Delivery</h2>
                <p class="subtitle">Convenient delivery to your location</p>
                <p>Freshly prepared meals delivered directly to your venue. Perfect for office lunches, family gatherings, and intimate celebrations.</p>
                <a href="meal-delivery.php" class="cta-button">Order Now</a>
            </div>
        </div>
        
        <div class="card">
            <img src="pictures/service.jpg" alt="Catering service">
            <div class="card-content">
                <h2>For Service</h2>
                <p class="subtitle">Full-service catering for your events</p>
                <p>Professional catering service with setup, serving staff, and complete event management for weddings, corporate events, and special occasions.</p>
                <a href="catering.php" class="cta-button">Book Service</a>
            </div>
        </div>
    </div>

    <section id="menu" class="menu-section" style="background: #fff;">
        <div class="container">
            <h2 class="section-title">Our Menu Choices</h2>
            <div class="menu-accordion">
                
                <details class="menu-group">
                    <summary>🐷 Pork</summary>
                    <p>Igado • Menudo • Afritada • Embutido • Mechado • Pork Steak • Teriyaki • Grilled Belly • Nilaga • Salt and Pepper Pork Ribs • Hamonado • Sweet and Sour • Lengua Estofado</p>
                </details>

                <details class="menu-group">
                    <summary>🐔 Chicken</summary>
                    <p>Buttered Chicken • Honey Glazed Chicken • Lemon Chicken • Korean Chicken • Fried • Curry • Cordon Bleu • Barbecue • Teriyaki • Native Tinola • Ginataan</p>
                </details>

                <details class="menu-group">
                    <summary>🥩 Beef</summary>
                    <p>With Brocolli • With Ampalaya • Caldereta • Beef Steak • Kare-kare • Imbaliktad • Singkutsar • Lengua Estofado • Lechon sa Kawali</p>
                </details>

                <details class="menu-group">
                    <summary>🦐 Fish & Seafood</summary>
                    <p>Fillet with Sweet & Sour Sauce • Seafood Kare-kare • Spicy Seafood • Bangus Belly Sinigang • Boneless Tinapang Bangus • Adobong Pusit • Seafood Mukbang • Fish Paksiw with Sili • Fish Salad • Fish Barbeque</p>
                </details>

                <details class="menu-group">
                    <summary>🥬 Vegetables</summary>
                    <p>Banana Blossom with Gata • Pinakbet • Chopsuey • Poqui-poqui • Talong with Oyster Sauce • Spring Beans with Oyster Sauce • Garden Salad • Mixed Leafy Ensalada • Ceasars Salad • Laing (Spicy/Non Spicy)</p>
                </details>

                <details class="menu-group">
                    <summary>🍜 Pancit & 🌟 Specials</summary>
                    <p><strong>Pancit:</strong> Mixed • Bihon • Canton • Sotanghon • Fresh • Pancit Puti</p>
                    <p style="margin-top: 10px;"><strong>Specials:</strong> Native Lechon Baboy • Chisise Ausisi with Tofu • Morcon Beef/Pork • Pata Tim • Steamed Fish with Sour Cream • Escabeche</p>
                </details>

                <details class="menu-group">
                    <summary>🍰 Desserts & Drinks</summary>
                    <p><strong>Desserts:</strong> Buko Salad • Fruit Salad • Macaroni Salad • Buko-Pandan • Coffee Jelly • Chicken Potato Salad • Minatamis na Saging • Maja Blanca • Fruity Jelly</p>
                    <p style="margin-top: 10px;"><strong>Drinks:</strong> Cucumber Lemonade • Iced Tea • Blue Lemonade • Red Tea • Coca-Cola Products • Bottled Water</p>
                </details>

            </div>
        </div>
    </section>

    <section id="gallery" class="gallery">
        <div class="container">
            <h2 class="section-title">Our Gallery</h2>
            <div class="gallery-grid">
                <img src="pictures/2.jpg" alt="Event 1">
                <img src="pictures/3.jpg" alt="Event 2">
                <img src="pictures/5.jpg" alt="Event 3">
                <img src="pictures/6.jpg" alt="Event 4">
                <img src="pictures/7.jpg" alt="Event 5">
                <img src="pictures/1.jpg" alt="Event 6">
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Alexandra's Catering</h3>
                    <p>Creating memorable dining experiences for every occasion.</p>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p><i class="fas fa-phone"></i> 0927 029 4421</p>
                    <p><i class="fas fa-envelope"></i> leicaalliezaarcangel@gmail.com</p>
                </div>
                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="https://www.facebook.com/profile.php?id=100070809625742" target="_blank"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Alexandra's Catering Services. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>

<?php
// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>