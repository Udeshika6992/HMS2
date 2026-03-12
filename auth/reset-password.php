<?php
$page_title = 'Reset Password';
require_once '../functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('../public/index.php');
}

$error = '';
$success = '';
$token = isset($_GET['token']) ? sanitize($_GET['token']) : '';

// Verify token
if (empty($token)) {
    $error = 'Invalid reset link';
} else {
    // Check if token exists and not expired
    $sql = "SELECT * FROM password_resets WHERE token = '$token' AND expires_at > NOW()";
    $result = mysqli_query($conn, $sql);
    
    if (!$result || mysqli_num_rows($result) == 0) {
        $error = 'Invalid or expired reset link';
    } else {
        $reset_data = mysqli_fetch_assoc($result);
        $email = $reset_data['email'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($error)) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Get user by email
        $user = getUserByEmail($email);
        
        if ($user) {
            // Hash new password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Update password
            $update_sql = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";
            
            if (mysqli_query($conn, $update_sql)) {
                // Delete used token
                $delete_sql = "DELETE FROM password_resets WHERE token = '$token'";
                mysqli_query($conn, $delete_sql);
                
                // Create notification
                createNotification($user['id'], 'Password Changed', 'Your password has been successfully changed.', 'system');
                
                $success = 'Password reset successful! You can now login with your new password.';
            } else {
                $error = 'Failed to reset password. Please try again.';
            }
        } else {
            $error = 'User not found';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<style>
.reset-section {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    padding: 50px 0;
}
.reset-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    max-width: 450px;
    margin: 0 auto;
}
.reset-header {
    text-align: center;
    margin-bottom: 30px;
}
.reset-header i {
    font-size: 3rem;
    color: #667eea;
    margin-bottom: 15px;
}
.reset-header h2 {
    color: #333;
    font-weight: bold;
}
.form-control {
    height: 50px;
    border-radius: 10px;
    border: 1px solid #e0e0e0;
    padding-left: 45px;
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.input-icon {
    position: relative;
}
.input-icon i {
    position: absolute;
    left: 15px;
    top: 17px;
    color: #999;
    z-index: 10;
}
.btn-reset {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    height: 50px;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    font-size: 1.1rem;
    width: 100%;
    transition: transform 0.3s;
}
.btn-reset:hover {
    transform: translateY(-2px);
    color: white;
}
.password-hint {
    font-size: 0.85rem;
    color: #666;
    margin-top: 5px;
}
</style>
</head>
<body>

<section class="reset-section">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-lg-6 mx-auto">
                <div class="reset-card">
                    <div class="reset-header">
                        <i class="fas fa-lock"></i>
                        <h2>Reset Password</h2>
                        <p>Enter your new password</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php if (!$token): ?>
                            <div class="text-center mt-3">
                                <a href="forgot-password.php" class="btn btn-primary">Request New Link</a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <div class="text-center mt-3">
                            <a href="login.php" class="btn btn-primary">Login Now</a>
                        </div>
                    <?php elseif (empty($error) && $token): ?>
                        <form method="POST" action="">
                            <div class="mb-3 input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control" name="password" id="password" placeholder="New Password" required>
                            </div>
                            <div class="password-hint mb-3">Minimum 6 characters</div>
                            
                            <div class="mb-4 input-icon">
                                <i class="fas fa-check-circle"></i>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm New Password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-reset">
                                <i class="fas fa-save me-2"></i>Reset Password
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p><a href="login.php"><i class="fas fa-arrow-left me-1"></i>Back to Login</a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Optional: Add password match validation
document.querySelector('form')?.addEventListener('submit', function(e) {
    var password = document.getElementById('password').value;
    var confirm = document.getElementById('confirm_password').value;
    
    if (password.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters long');
    } else if (password !== confirm) {
        e.preventDefault();
        alert('Passwords do not match');
    }
});
</script>

<?php include '../includes/footer.php'; ?>