<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo getTheme(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Canteen-X</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="modal-overlay active">
        <div class="modal-content about-modal">
            <div class="modal-header">
                <h2><i class="fas fa-info-circle"></i> About Canteen-X</h2>
                <a href="index.php" class="close-modal">
                    <i class="fas fa-times"></i>
                </a>
            </div>
            
            <div class="modal-body">
                <div class="about-hero">
                    <h3>Canteen-X: Automated Canteen Ordering & Billing System</h3>
                    <p class="subtitle">Revolutionizing the campus food experience</p>
                </div>
                
                <div class="about-content">
                    <div class="about-section">
                        <div class="about-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div class="about-text">
                            <h4>What is Canteen-X?</h4>
                            <p>Canteen-X is an automated canteen ordering and billing system designed to revolutionize the campus food experience. Our platform eliminates the hassle of long queues and miscommunication by providing a seamless digital ordering experience.</p>
                        </div>
                    </div>
                    
                    <div class="about-section">
                        <div class="about-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="about-text">
                            <h4>For Students & Faculty</h4>
                            <p>Students and faculty can browse available menu items, place orders online, make secure digital payments, and collect their freshly prepared meals at their convenience. The system ensures efficiency, accuracy, and customer satisfaction.</p>
                        </div>
                    </div>
                    
                    <div class="features-grid">
                        <h4 class="features-title">Key Features:</h4>
                        <div class="features-container">
                            <div class="feature-card">
                                <i class="fas fa-shopping-cart"></i>
                                <h5>Online Ordering</h5>
                                <p>Browse and order from our digital menu</p>
                            </div>
                            
                            <div class="feature-card">
                                <i class="fas fa-credit-card"></i>
                                <h5>Digital Payments Only</h5>
                                <p>Secure online payments - No cash accepted</p>
                            </div>
                            
                            <div class="feature-card">
                                <i class="fas fa-bell"></i>
                                <h5>Real-time Availability</h5>
                                <p>Live updates on menu items</p>
                            </div>
                            
                            <div class="feature-card">
                                <i class="fas fa-clock"></i>
                                <h5>30-Minute Pickup</h5>
                                <p>Collect your order within 30 minutes</p>
                            </div>
                            
                            <div class="feature-card">
                                <i class="fas fa-palette"></i>
                                <h5>Dark/Light Mode</h5>
                                <p>Customizable interface themes</p>
                            </div>
                            
                            <div class="feature-card">
                                <i class="fas fa-mobile-alt"></i>
                                <h5>User-Friendly Interface</h5>
                                <p>Intuitive design for all users</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="about-cta">
                        <p>Ready to experience hassle-free food ordering?</p>
                        <div class="cta-buttons">
                            <a href="signup.php" class="btn btn-primary">
                                <i class="fas fa-user-plus"></i> Sign Up Now
                            </a>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-home"></i> Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>