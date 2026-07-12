<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo getTheme(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen-X - Automated Campus Food Ordering</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-utensils logo-icon"></i>
                <h1>Canteen-<span class="brand-x">X</span></h1>
            </div>
            
            <div class="nav-menu">
                <a href="about.php" class="nav-link"><i class="fas fa-info-circle"></i> About</a>
                <a href="contact.php" class="nav-link"><i class="fas fa-address-book"></i> Contact</a>
                <button id="themeToggle" class="theme-btn">
                    <i class="fas fa-moon"></i> <span id="themeText"><?php echo getTheme() === 'dark' ? 'Light Mode' : 'Dark Mode'; ?></span>
                </button>
                <a href="login.php" class="nav-link"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="signup.php" class="nav-btn"><i class="fas fa-user-plus"></i> Sign Up</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h2 class="hero-title">Welcome to <span class="brand-highlight">Canteen-X</span></h2>
                <p class="hero-subtitle">Revolutionizing campus food ordering with smart technology, quick service, and delicious meals delivered to your table.</p>
                
                <div class="hero-features">
                    <div class="feature">
                        <i class="fas fa-bolt"></i>
                        <p>Instant Ordering</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-clock"></i>
                        <p>30-Minute Pickup</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-shield-alt"></i>
                        <p>Secure Payments</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-mobile-alt"></i>
                        <p>Digital Only</p>
                    </div>
                </div>
                
                <div class="hero-buttons">
                    <a href="login.php" class="btn btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="signup.php" class="btn btn-signup">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </a>
                </div>
            </div>
            
            <div class="hero-image">
                <div class="image-container">
                    <img src="https://images.unsplash.com/photo-1578474846511-04ba529f0b88?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Canteen Food">
                    <div class="floating-card">
                        <i class="fas fa-database"></i>
                        <div>
                            <p>Database Status</p>
                            <p class="status-connected"><i class="fas fa-check-circle"></i> Connected Successfully</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Animated Background Elements -->
        <div class="bg-element el1"></div>
        <div class="bg-element el2"></div>
        <div class="bg-element el3"></div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 Canteen-X. All rights reserved. | College Canteen, Ground Floor, Main Campus Building</p>
        <p class="footer-note">No Cash Payments - Digital Payments Only</p>
    </footer>

    <script src="js/script.js"></script>
    <script>
        // Theme Toggle
        document.getElementById('themeToggle').addEventListener('click', function() {
            fetch('toggle_theme.php')
                .then(response => response.text())
                .then(data => {
                    document.documentElement.setAttribute('data-theme', data);
                    const themeText = document.getElementById('themeText');
                    themeText.textContent = data === 'dark' ? 'Light Mode' : 'Dark Mode';
                    const icon = this.querySelector('i');
                    icon.className = data === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                });
        });
    </script>
</body>
</html>