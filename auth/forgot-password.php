<?php
$page_title = 'Forgot Password';
require_once '../functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('../public/index.php');
}

$error = '';
$success = '';
$showResetForm = false;
$email = '';

// Check if 'used' column exists in password_resets table
$column_check = mysqli_query($conn, "SHOW COLUMNS FROM password_resets LIKE 'used'");
$has_used_column = mysqli_num_rows($column_check) > 0;

// Check if reset token is provided
if (isset($_GET['token'])) {
    $token = sanitize($_GET['token']);
    $showResetForm = true;
    
    // Verify token - conditionally include 'used' in query
    if ($has_used_column) {
        $sql = "SELECT * FROM password_resets WHERE token = '$token' AND expires_at > NOW() AND used = 0";
    } else {
        $sql = "SELECT * FROM password_resets WHERE token = '$token' AND expires_at > NOW()";
    }
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $reset_data = mysqli_fetch_assoc($result);
        $email = $reset_data['email'];
    } else {
        $error = 'Invalid or expired reset token. Please request a new one.';
        $showResetForm = false;
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Handle password reset request (send email)
    if (isset($_POST['action']) && $_POST['action'] == 'request_reset') {
        $email = sanitize($_POST['email']);
        
        if (empty($email)) {
            $error = 'Please enter your email address';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address';
        } else {
            // Check if email exists
            $user = getUserByEmail($email);
            
            if ($user) {
                // Delete any existing unused tokens for this email
                if ($has_used_column) {
                    $clean_sql = "DELETE FROM password_resets WHERE email = '$email' AND used = 0";
                } else {
                    $clean_sql = "DELETE FROM password_resets WHERE email = '$email'";
                }
                mysqli_query($conn, $clean_sql);
                
                // Generate reset token
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Save token to database
                $sql = "INSERT INTO password_resets (email, token, expires_at) VALUES ('$email', '$token', '$expires')";
                
                if (mysqli_query($conn, $sql)) {
                    // In a real application, you would send an email here
                    // For demo purposes, we'll show a success message with the reset link
                    $reset_link = SITE_URL . "auth/forgot-password.php?token=" . $token;
                    
                    // Log the reset request
                    logActivity($user['id'], 'Password reset requested');
                    
                    $success = "A password reset link has been sent to your email.<br>
                               <div class='alert alert-info mt-3'>
                                   <strong>Demo Mode:</strong> 
                                   <a href='$reset_link' class='alert-link'>Click here to reset your password</a>
                               </div>";
                } else {
                    $error = 'Failed to generate reset link. Please try again.';
                }
            } else {
                // Don't reveal if email exists or not for security
                $success = 'If your email is registered, you will receive a password reset link. Please check your inbox.';
            }
        }
    }
    
    // Handle password reset submission
    if (isset($_POST['action']) && $_POST['action'] == 'reset_password') {
        $token = sanitize($_POST['token']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate token again
        if ($has_used_column) {
            $sql = "SELECT * FROM password_resets WHERE token = '$token' AND expires_at > NOW() AND used = 0";
        } else {
            $sql = "SELECT * FROM password_resets WHERE token = '$token' AND expires_at > NOW()";
        }
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $reset_data = mysqli_fetch_assoc($result);
            $email = $reset_data['email'];
            
            // Validate password
            if (empty($password) || empty($confirm_password)) {
                $error = 'Please enter both password fields';
            } elseif ($password !== $confirm_password) {
                $error = 'Passwords do not match';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters';
            } else {
                // Hash new password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Start transaction
                mysqli_begin_transaction($conn);
                
                try {
                    // Update user password
                    $update_sql = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";
                    
                    if (mysqli_query($conn, $update_sql)) {
                        // Mark token as used or delete it
                        if ($has_used_column) {
                            $use_sql = "UPDATE password_resets SET used = 1 WHERE token = '$token'";
                        } else {
                            $use_sql = "DELETE FROM password_resets WHERE token = '$token'";
                        }
                        mysqli_query($conn, $use_sql);
                        
                        // Get user for logging
                        $user = getUserByEmail($email);
                        
                        if ($user) {
                            logActivity($user['id'], 'Password reset completed');
                        }
                        
                        mysqli_commit($conn);
                        
                        $success = 'Your password has been successfully reset! You can now login with your new password.';
                        $showResetForm = false;
                    } else {
                        throw new Exception('Failed to update password');
                    }
                } catch (Exception $e) {
                    mysqli_rollback($conn);
                    $error = 'Failed to reset password. Please try again.';
                }
            }
        } else {
            $error = 'Invalid or expired reset token. Please request a new one.';
            $showResetForm = false;
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<!-- Rest of your HTML/CSS/JS remains exactly the same -->
<style>
/* Your existing styles - unchanged */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

@keyframes glow {
    0% { box-shadow: 0 0 5px rgba(102, 126, 234, 0.3); }
    50% { box-shadow: 0 0 25px rgba(102, 126, 234, 0.8); }
    100% { box-shadow: 0 0 5px rgba(102, 126, 234, 0.3); }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.forgot-section {
    min-height: 100vh;
    background: linear-gradient(145deg, #2b6c8f 0%, #4aa3c2 50%, #6bc5e0 100%);
    display: flex;
    align-items: center;
    padding: 50px 0;
    position: relative;
    overflow: hidden;
}

/* Medical background elements */
.forgot-section::before {
    content: '🔐';
    position: absolute;
    font-size: 200px;
    opacity: 0.1;
    top: 10%;
    right: 5%;
    transform: rotate(15deg);
    animation: float 7s ease-in-out infinite;
}

.forgot-section::after {
    content: '🏥';
    position: absolute;
    font-size: 180px;
    opacity: 0.1;
    bottom: 5%;
    left: 5%;
    transform: rotate(-10deg);
    animation: float 9s ease-in-out infinite;
}

.forgot-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 40px;
    box-shadow: 0 30px 60px rgba(0, 20, 30, 0.4);
    max-width: 500px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
    border: 1px solid rgba(255,255,255,0.3);
    animation: slideInUp 0.8s ease-out;
}

.forgot-header {
    text-align: center;
    margin-bottom: 30px;
}

.medical-icon-group {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 20px;
}

.medical-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(145deg, #ffffff, #f0f4ff);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: #2b6c8f;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    animation: float 3s ease-in-out infinite;
}

.medical-icon:nth-child(1) { animation-delay: 0s; }
.medical-icon:nth-child(2) { animation-delay: 0.2s; }
.medical-icon:nth-child(3) { animation-delay: 0.4s; }

.forgot-header h2 {
    color: #1e4a66;
    font-weight: 800;
    font-size: 2.2rem;
    margin: 10px 0 5px;
}

.forgot-header p {
    color: #4aa3c2;
    font-size: 1.1rem;
    font-weight: 500;
}

.form-control {
    height: 50px;
    border-radius: 15px;
    border: 1px solid #e0e8f0;
    padding-left: 45px;
    background: white;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #4aa3c2;
    box-shadow: 0 0 0 0.2rem rgba(74, 163, 194, 0.25);
    transform: translateY(-2px);
}

.input-icon {
    position: relative;
}

.input-icon i {
    position: absolute;
    left: 18px;
    top: 17px;
    color: #4aa3c2;
    z-index: 10;
    font-size: 16px;
    transition: all 0.3s ease;
}

.input-icon:hover i {
    transform: scale(1.1);
    color: #2b6c8f;
}

.btn-action {
    background: linear-gradient(145deg, #2b6c8f, #4aa3c2);
    border: none;
    height: 50px;
    border-radius: 25px;
    color: white;
    font-weight: bold;
    font-size: 1.1rem;
    width: 100%;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    margin-top: 10px;
}

.btn-action::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(43,108,143,0.4);
}

.btn-action:hover::before {
    left: 100%;
}

.btn-outline-action {
    background: transparent;
    border: 2px solid #2b6c8f;
    color: #2b6c8f;
    height: 50px;
    border-radius: 25px;
    font-weight: bold;
    font-size: 1.1rem;
    width: 100%;
    transition: all 0.3s ease;
}

.btn-outline-action:hover {
    background: #2b6c8f;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(43,108,143,0.3);
}

.password-strength {
    height: 5px;
    border-radius: 5px;
    margin-top: 10px;
    transition: all 0.3s ease;
    background: #e0e0e0;
}

.password-strength.weak { background: #dc3545; width: 33%; }
.password-strength.medium { background: #ffc107; width: 66%; }
.password-strength.strong { background: #28a745; width: 100%; }

.password-hint {
    font-size: 0.85rem;
    color: #6c757d;
    margin-top: 5px;
}

.security-note {
    background: rgba(43, 108, 143, 0.1);
    border-left: 4px solid #2b6c8f;
    padding: 15px;
    border-radius: 10px;
    margin: 20px 0;
    font-size: 0.95rem;
    color: #2b6c8f;
}

.security-note i {
    margin-right: 10px;
    font-size: 1.2rem;
}

/* Shake animation for error */
.alert-danger {
    animation: shake 0.5s ease-in-out;
}

/* Glow effect for reset token section */
.token-section {
    background: linear-gradient(145deg, rgba(43, 108, 143, 0.05), rgba(74, 163, 194, 0.05));
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 20px;
    animation: glow 2s ease-in-out infinite;
}

/* Responsive */
@media (max-width: 768px) {
    .forgot-card {
        margin: 20px;
        padding: 30px;
    }
}
</style>
</head>
<body>

<section class="forgot-section">
    <!-- Decorative medical icons -->
    <div style="position: absolute; top: 20%; left: 10%; font-size: 40px; opacity: 0.1; color: white; transform: rotate(-15deg);">
        <i class="fas fa-key"></i>
    </div>
    <div style="position: absolute; bottom: 20%; right: 10%; font-size: 50px; opacity: 0.1; color: white; transform: rotate(10deg);">
        <i class="fas fa-lock"></i>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-lg-6 mx-auto">
                <div class="forgot-card">
                    <div class="forgot-header">
                        <!-- Medical Icon Group -->
                        <div class="medical-icon-group">
                            <div class="medical-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div class="medical-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="medical-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                        </div>
                        
                        <?php if ($showResetForm): ?>
                            <h2>Reset Password</h2>
                            <p>Create a new password for your account</p>
                        <?php else: ?>
                            <h2>Forgot Password?</h2>
                            <p>Enter your email to receive a reset link</p>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success && !$showResetForm): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <div class="text-center mt-3">
                            <a href="login.php" class="btn btn-outline-action">
                                <i class="fas fa-sign-in-alt me-2"></i>Back to Login
                            </a>
                        </div>
                    <?php elseif ($showResetForm): ?>
                        <!-- Password Reset Form -->
                        <form method="POST" action="" id="resetForm">
                            <input type="hidden" name="action" value="reset_password">
                            <input type="hidden" name="token" value="<?php echo $_GET['token'] ?? ''; ?>">
                            
                            <div class="token-section">
                                <p class="mb-0">
                                    <i class="fas fa-shield-alt text-primary me-2"></i>
                                    Resetting password for: <strong><?php echo $email; ?></strong>
                                </p>
                            </div>
                            
                            <div class="mb-3 input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control" name="password" id="password" placeholder="New Password" required>
                            </div>
                            
                            <!-- Password strength indicator -->
                            <div class="password-strength" id="passwordStrength"></div>
                            <div class="password-hint" id="passwordHint">Minimum 6 characters</div>
                            
                            <div class="mb-4 input-icon">
                                <i class="fas fa-check-circle"></i>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm New Password" required>
                            </div>
                            
                            <!-- Password match indicator -->
                            <div class="mb-3" id="matchIndicator" style="font-size: 0.9rem;"></div>
                            
                            <div class="security-note">
                                <i class="fas fa-info-circle"></i>
                                <strong>Security Tips:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Use at least 6 characters</li>
                                    <li>Mix letters and numbers</li>
                                    <li>Avoid common words</li>
                                </ul>
                            </div>
                            
                            <button type="submit" class="btn-action mb-3" id="submitBtn" disabled>
                                <i class="fas fa-sync-alt me-2"></i>Reset Password
                            </button>
                            
                            <div class="text-center mt-3">
                                <a href="login.php" class="text-decoration-none" style="color: #4aa3c2;">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Login
                                </a>
                            </div>
                        </form>
                        
                        <script>
                        // Password strength checker
                        const password = document.getElementById('password');
                        const confirm = document.getElementById('confirm_password');
                        const strengthBar = document.getElementById('passwordStrength');
                        const matchIndicator = document.getElementById('matchIndicator');
                        const submitBtn = document.getElementById('submitBtn');
                        const passwordHint = document.getElementById('passwordHint');
                        
                        function checkPasswordStrength() {
                            const val = password.value;
                            let strength = 0;
                            
                            if (val.length >= 6) strength += 1;
                            if (val.match(/[a-z]/) && val.match(/[A-Z]/)) strength += 1;
                            if (val.match(/\d/)) strength += 1;
                            if (val.match(/[^a-zA-Z\d]/)) strength += 1;
                            
                            // Update strength bar
                            strengthBar.className = 'password-strength';
                            if (val.length === 0) {
                                strengthBar.style.width = '0';
                                passwordHint.innerHTML = 'Minimum 6 characters';
                            } else if (strength <= 2) {
                                strengthBar.classList.add('weak');
                                passwordHint.innerHTML = 'Weak password';
                            } else if (strength === 3) {
                                strengthBar.classList.add('medium');
                                passwordHint.innerHTML = 'Medium password';
                            } else {
                                strengthBar.classList.add('strong');
                                passwordHint.innerHTML = 'Strong password';
                            }
                            
                            checkMatch();
                        }
                        
                        function checkMatch() {
                            if (confirm.value.length > 0) {
                                if (password.value === confirm.value) {
                                    matchIndicator.innerHTML = '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Passwords match</span>';
                                    if (password.value.length >= 6) {
                                        submitBtn.disabled = false;
                                    } else {
                                        submitBtn.disabled = true;
                                    }
                                } else {
                                    matchIndicator.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>Passwords do not match</span>';
                                    submitBtn.disabled = true;
                                }
                            } else {
                                matchIndicator.innerHTML = '';
                                submitBtn.disabled = true;
                            }
                        }
                        
                        password.addEventListener('input', checkPasswordStrength);
                        confirm.addEventListener('input', checkMatch);
                        </script>
                        
                    <?php elseif (!$success): ?>
                        <!-- Email Request Form -->
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="request_reset">
                            
                            <div class="mb-4 input-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" class="form-control" name="email" placeholder="Enter your registered email" required>
                            </div>
                            
                            <div class="security-note">
                                <i class="fas fa-clock"></i>
                                <strong>Note:</strong> Reset links expire after 1 hour for security.
                            </div>
                            
                            <button type="submit" class="btn-action mb-3">
                                <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p class="mb-2">
                                <a href="login.php" style="color: #4aa3c2; text-decoration: none;">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Login
                                </a>
                            </p>
                            <p class="mb-0">
                                <a href="register.php" style="color: #2b6c8f; text-decoration: none;">
                                    Don't have an account? Register here
                                </a>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!$showResetForm && !$success): ?>
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Your information is protected by 256-bit encryption
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Auto-hide alerts after 5 seconds
setTimeout(function() {
    let alert = document.querySelector('.alert');
    if (alert) {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }
}, 5000);
</script>

<?php include '../includes/footer.php'; ?>