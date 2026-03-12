<?php
$page_title = 'Login';
require_once '../functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('../admin/dashboard.php');
    } elseif (isDoctor()) {
        redirect('../doctor/dashboard.php');
    } elseif (isPatient()) {
        redirect('../patient/dashboard.php');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter username/email and password';
    } else {
        // Check if user exists with username or email
        $sql = "SELECT * FROM users WHERE (username = '$username' OR email = '$username') AND is_active = 1";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                
                // Update last login
                updateLastLogin($user['id']);
                
                // Log activity
                logActivity($user['id'], 'User logged in');
                
                // Redirect based on role
                if ($user['role'] == 'admin') {
                    redirect('../admin/dashboard.php');
                } elseif ($user['role'] == 'doctor') {
                    redirect('../doctor/dashboard.php');
                } else {
                    redirect('../patient/dashboard.php');
                }
            } else {
                $error = 'Invalid password';
            }
        } else {
            $error = 'User not found or inactive';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<style>
@keyframes float {
    0% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-15px) rotate(2deg); }
    100% { transform: translateY(0px) rotate(0deg); }
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 0.6; }
    50% { transform: scale(1.05); opacity: 1; }
    100% { transform: scale(1); opacity: 0.6; }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes glow {
    0% { box-shadow: 0 0 5px rgba(102, 126, 234, 0.5); }
    50% { box-shadow: 0 0 20px rgba(102, 126, 234, 0.8); }
    100% { box-shadow: 0 0 5px rgba(102, 126, 234, 0.5); }
}

.login-section {
    min-height: 100vh;
    background: linear-gradient(145deg, #2b6c8f 0%, #4aa3c2 50%, #6bc5e0 100%);
    display: flex;
    align-items: center;
    padding: 50px 0;
    position: relative;
    overflow: hidden;
}

/* Animated medical background elements */
.login-section::before {
    content: '❤️';
    position: absolute;
    font-size: 150px;
    opacity: 0.1;
    top: 10%;
    left: 5%;
    animation: float 6s ease-in-out infinite;
}

.login-section::after {
    content: '🏥';
    position: absolute;
    font-size: 200px;
    opacity: 0.1;
    bottom: 5%;
    right: 5%;
    animation: float 8s ease-in-out infinite;
}

.medical-bg-icon {
    position: absolute;
    font-size: 100px;
    opacity: 0.08;
    color: white;
    pointer-events: none;
}

.icon-1 {
    top: 20%;
    right: 10%;
    transform: rotate(15deg);
    animation: float 7s ease-in-out infinite;
}

.icon-2 {
    bottom: 15%;
    left: 8%;
    transform: rotate(-10deg);
    animation: float 9s ease-in-out infinite;
}

.icon-3 {
    top: 40%;
    left: 15%;
    font-size: 80px;
    animation: pulse 5s ease-in-out infinite;
}

.login-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 40px;
    box-shadow: 0 30px 60px rgba(0, 20, 30, 0.4);
    max-width: 450px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
    border: 1px solid rgba(255,255,255,0.3);
    animation: slideInRight 0.8s ease-out;
}

.login-header {
    text-align: center;
    margin-bottom: 30px;
    position: relative;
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

.login-header h2 {
    color: #1e4a66;
    font-weight: 800;
    font-size: 2.2rem;
    margin: 10px 0 5px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
}

.login-header p {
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

.btn-login {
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

.btn-login::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(43,108,143,0.4);
}

.btn-login:hover::before {
    left: 100%;
}

.form-check {
    margin: 20px 0;
    color: #4a5568;
}

.form-check-input:checked {
    background-color: #2b6c8f;
    border-color: #2b6c8f;
}

.form-check a {
    color: #2b6c8f;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

.form-check a:hover {
    color: #4aa3c2;
    text-decoration: underline;
}

.separator {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 25px 0;
    color: #718096;
}

.separator::before,
.separator::after {
    content: '';
    flex: 1;
    border-bottom: 2px solid #e2e8f0;
    background: linear-gradient(90deg, transparent, #4aa3c2, transparent);
    height: 2px;
}

.separator span {
    padding: 0 15px;
    font-weight: 600;
    color: #4aa3c2;
    background: rgba(74, 163, 194, 0.1);
    border-radius: 20px;
    padding: 5px 20px;
}

.login-footer {
    text-align: center;
    margin-top: 20px;
}

.login-footer a {
    color: #2b6c8f;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    position: relative;
}

.login-footer a:hover {
    color: #4aa3c2;
}

.login-footer a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #2b6c8f, #4aa3c2);
    transition: width 0.3s;
}

.login-footer a:hover::after {
    width: 100%;
}

/* Pulse animation for the lock icon on hover */
.input-icon input:focus + i {
    animation: pulse 1s ease-in-out;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .login-card {
        margin: 20px;
        padding: 30px;
    }
    
    .medical-bg-icon {
        font-size: 60px;
    }
}
</style>
</head>
<body>

<section class="login-section">
    <!-- Animated Medical Background Icons -->
    <div class="medical-bg-icon icon-1">
        <i class="fas fa-stethoscope"></i>
    </div>
    <div class="medical-bg-icon icon-2">
        <i class="fas fa-heartbeat"></i>
    </div>
    <div class="medical-bg-icon icon-3">
        <i class="fas fa-hospital"></i>
    </div>
    
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-lg-6 mx-auto">
                <div class="login-card">
                    <div class="login-header">
                        <!-- Medical Icon Group -->
                        <div class="medical-icon-group">
                            <div class="medical-icon">
                                <i class="fas fa-stethoscope"></i>
                            </div>
                            <div class="medical-icon">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div class="medical-icon">
                                <i class="fas fa-notes-medical"></i>
                            </div>
                        </div>
                        <h2>Welcome Back!</h2>
                        <p>Access your medical dashboard</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-4 input-icon">
                            <i class="fas fa-user-md"></i>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username or Email" required>
                        </div>
                        
                        <div class="mb-4 input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember my device</label>
                            <a href="forgot-password.php" class="float-end">
                                <i class="fas fa-question-circle me-1"></i>Forgot Password?
                            </a>
                        </div>
                        
                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
                        </button>
                    </form>
                    
                    <div class="separator">
                        <span>New Patient?</span>
                    </div>
                    
                    <div class="login-footer">
                        <p class="mb-3">
                            <a href="register.php" class="btn btn-outline-primary" style="border-radius: 25px; padding: 10px 30px; border: 2px solid #2b6c8f; color: #2b6c8f;">
                                <i class="fas fa-user-plus me-2"></i>Create New Account
                            </a>
                        </p>
                        <p>
                            <a href="../public/index.php">
                                <i class="fas fa-home me-1"></i>Back to Home
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Add subtle animation to form inputs
document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.querySelector('i').style.color = '#2b6c8f';
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.querySelector('i').style.color = '#4aa3c2';
    });
});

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