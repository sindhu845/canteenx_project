<?php
require_once 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if user already exists
    $check_sql = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($check_sql);
    
    if ($result->num_rows > 0) {
        $message = "Account already exists!";
        $messageType = "error";
    } else {
        // Insert new user
        $sql = "INSERT INTO users (full_name, email, password, created_at) 
                VALUES ('$full_name', '$email', '$password', NOW())";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Account created successfully! Please login.";
            $messageType = "success";
        } else {
            $message = "Error: " . $conn->error;
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?php echo getTheme(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Canteen-X</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="index.php" class="back-home">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
                <h2><i class="fas fa-user-plus"></i> Create Account</h2>
                <p>Join Canteen-X for seamless food ordering</p>
            </div>
            
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="full_name">
                        <i class="fas fa-user"></i> Full Name
                    </label>
                    <input type="text" id="full_name" name="full_name" required 
                           placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" required 
                           placeholder="Enter your college email">
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Create a strong password">
                    <div class="password-strength">
                        <div class="strength-bar"></div>
                        <span class="strength-text">Password strength</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i> Confirm Password
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                           placeholder="Confirm your password">
                    <div class="password-match">
                        <i class="fas fa-check hidden" id="passwordMatchIcon"></i>
                        <span id="passwordMatchText"></span>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Sign Up
                </button>
                
                <div class="auth-footer">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </form>
        </div>
        
        <div class="auth-illustration">
            <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Food Ordering">
            <div class="illustration-text">
                <h3>Skip the Queue!</h3>
                <p>Order online and pick up in 30 minutes</p>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        // Password validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const matchIcon = document.getElementById('passwordMatchIcon');
        const matchText = document.getElementById('passwordMatchText');
        
        function validatePassword() {
            if (password.value === '') {
                matchIcon.classList.add('hidden');
                matchText.textContent = '';
                return;
            }
            
            if (password.value === confirmPassword.value) {
                matchIcon.classList.remove('hidden');
                matchIcon.className = 'fas fa-check';
                matchText.textContent = 'Passwords match';
                matchText.style.color = '#4CAF50';
            } else {
                matchIcon.classList.remove('hidden');
                matchIcon.className = 'fas fa-times';
                matchText.textContent = 'Passwords do not match';
                matchText.style.color = '#f44336';
            }
        }
        
        password.addEventListener('input', validatePassword);
        confirmPassword.addEventListener('input', validatePassword);
    </script>
</body>
</html>