<?php
$page_title = 'Register';
require_once '../functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('../public/index.php');
}

$error = '';
$success = '';
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $date_of_birth = sanitize($_POST['date_of_birth']);
    $gender = sanitize($_POST['gender']);
    $blood_group = sanitize($_POST['blood_group']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // Check if username exists
        $check_sql = "SELECT id FROM users WHERE username = '$username'";
        $check_result = mysqli_query($conn, $check_sql);
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Username already taken';
        } else {
            // Check if email exists
            $check_sql = "SELECT id FROM users WHERE email = '$email'";
            $check_result = mysqli_query($conn, $check_sql);
            if (mysqli_num_rows($check_result) > 0) {
                $error = 'Email already registered';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Start transaction
                mysqli_begin_transaction($conn);
                
                try {
                    // Insert into users table
                    $sql = "INSERT INTO users (username, email, password, full_name, phone, address, role, created_at) 
                            VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone', '$address', 'patient', NOW())";
                    
                    if (mysqli_query($conn, $sql)) {
                        $user_id = mysqli_insert_id($conn);
                        
                        // Insert into patients table
                        $sql2 = "INSERT INTO patients (user_id, date_of_birth, gender, blood_group) 
                                 VALUES ('$user_id', '$date_of_birth', '$gender', '$blood_group')";
                        
                        if (mysqli_query($conn, $sql2)) {
                            mysqli_commit($conn);
                            
                            // Create welcome notification
                            createNotification($user_id, 'Welcome to Delthota Hospital', 'Thank you for registering. You can now book appointments online.', 'system');
                            
                            $success = 'Registration successful! You can now login.';
                            
                            // Clear POST data
                            $_POST = array();
                        } else {
                            throw new Exception('Error inserting patient details');
                        }
                    } else {
                        throw new Exception('Error creating user');
                    }
                } catch (Exception $e) {
                    mysqli_rollback($conn);
                    $error = 'Registration failed: ' . $e->getMessage();
                }
            }
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<style>
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.register-section {
    min-height: 100vh;
    background: linear-gradient(145deg, #2b6c8f 0%, #4aa3c2 50%, #6bc5e0 100%);
    padding: 30px 0;
    position: relative;
    overflow: hidden;
}

.register-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: pulse 8s ease-in-out infinite;
}

.register-card {
    background: rgba(239, 246, 252, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 30px;
    box-shadow: 0 30px 60px rgba(0, 20, 30, 0.3);
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    border: 1px solid rgba(255,255,255,0.2);
    animation: slideIn 0.8s ease-out;
}

/* Steps Container - Visible Without Scroll */
.steps-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    background: linear-gradient(90deg, s#f8faff, #eef2ff);
    border-radius: 60px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.step-item {
    flex: 1;
    text-align: center;
    position: relative;
}

.step-item:not(:last-child)::after {
    content: '';
    position: absolute;
    right: -10px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 2px;
    background: linear-gradient(90deg, #4aa3c2, transparent);
}

.step-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 10px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #2b6c8f;
    box-shadow: 0 5px 15px rgba(43,108,143,0.2);
    transition: all 0.3s ease;
    animation: float 3s ease-in-out infinite;
    animation-delay: calc(var(--i) * 0.5s);
}

.step-item.active .step-icon {
    background: linear-gradient(145deg, #2b6c8f, #4aa3c2);
    color: white;
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(43,108,143,0.4);
    animation: pulse 2s ease-in-out infinite;
}

.step-item.completed .step-icon {
    background: linear-gradient(145deg, #28a745, #34ce57);
    color: white;
}

.step-title {
    font-size: 14px;
    font-weight: 600;
    color: #2b6c8f;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.step-item.active .step-title {
    color: #1e4a66;
    font-weight: 700;
}

/* Medical Icon Header */
.medical-header {
    text-align: center;
    margin-bottom: 20px;
    position: relative;
}

.medical-icon-group {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 15px;
}

.medical-icon {
    width: 70px;
    height: 70px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: #2b6c8f;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    animation: float 3s ease-in-out infinite;
}

.medical-icon:nth-child(1) { animation-delay: 0s; }
.medical-icon:nth-child(2) { animation-delay: 0.2s; }
.medical-icon:nth-child(3) { animation-delay: 0.4s; }

.medical-header h2 {
    color: white;
    font-weight: 800;
    font-size: 2.2rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    margin: 10px 0 5px;
}

.medical-header p {
    color: rgba(255, 255, 255, 0.95);
    font-size: 1.1rem;
    font-weight: 500;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

.form-control, .form-select {
    height: 45px;
    border-radius: 12px;
    border: 1px solid #a9c4de;
    transition: all 0.3s ease;
    background: white;
}

.form-control:focus, .form-select:focus {
    border-color: #4aa3c2;
    box-shadow: 0 0 0 0.2rem rgba(74, 163, 194, 0.25);
    transform: translateY(-2px);
}

.btn-register {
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
}

.btn-register::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-register:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(43,108,143,0.4);
}

.btn-register:hover::before {
    left: 100%;
}

/* Form Step Animations */
.form-step {
    display: none;
    animation: slideIn 0.6s ease-out;
}

.form-step.active {
    display: block;
}

.required-field::after {
    content: ' *';
    color: #dc3545;
    font-weight: bold;
}

.password-hint {
    font-size: 0.85rem;
    color: #6c757d;
    margin-top: 5px;
    padding-left: 10px;
}
</style>
</head>
<body>

<section class="register-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-11 mx-auto">
                <!-- Medical Icons Header - Visible Without Scroll -->
                <div class="medical-header">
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
                    <h2>Delthota Divisional Hospital</h2>
                    <p>Your Health, Our Priority - Join Our Medical Family Today</p>
                </div>

                <div class="register-card">
                    <!-- 3-Step Progress Bar -->
                    <div class="steps-container">
                        <div class="step-item <?php echo $step == 1 ? 'active' : ''; ?> <?php echo $step > 1 ? 'completed' : ''; ?>" style="--i:0">
                            <div class="step-icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="step-title">Personal Info</div>
                        </div>
                        <div class="step-item <?php echo $step == 2 ? 'active' : ''; ?> <?php echo $step > 2 ? 'completed' : ''; ?>" style="--i:1">
                            <div class="step-icon">
                                <i class="fas fa-notes-medical"></i>
                            </div>
                            <div class="step-title">Medical Details</div>
                        </div>
                        <div class="step-item <?php echo $step == 3 ? 'active' : ''; ?>" style="--i:2">
                            <div class="step-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="step-title">Confirmation</div>
                        </div>
                    </div>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success text-center"><?php echo $success; ?></div>
                        <div class="text-center mt-3">
                            <a href="login.php" class="btn btn-primary">Login Now</a>
                        </div>
                    <?php else: ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" id="registrationForm">
                            <!-- Step 1: Personal Information -->
                            <div class="form-step <?php echo $step == 1 ? 'active' : ''; ?>" id="step1">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Full Name</label>
                                        <input type="text" class="form-control" name="full_name" value="<?php echo $_POST['full_name'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Username</label>
                                        <input type="text" class="form-control" name="username" value="<?php echo $_POST['username'] ?? ''; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" name="phone" value="<?php echo $_POST['phone'] ?? ''; ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address" rows="2"><?php echo $_POST['address'] ?? ''; ?></textarea>
                                </div>
                                
                                <button type="button" class="btn btn-register" onclick="nextStep(2)">
                                    Next Step <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                            
                            <!-- Step 2: Medical Information -->
                            <div class="form-step <?php echo $step == 2 ? 'active' : ''; ?>" id="step2">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Password</label>
                                        <input type="password" class="form-control" name="password" id="password" required>
                                        <div class="password-hint">Minimum 6 characters</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Confirm Password</label>
                                        <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" name="date_of_birth" value="<?php echo $_POST['date_of_birth'] ?? ''; ?>">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                                            <option value="other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Blood Group</label>
                                        <select class="form-select" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            <option value="A+" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                                            <option value="A-" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                                            <option value="B+" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                                            <option value="B-" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                                            <option value="O+" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                                            <option value="O-" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                                            <option value="AB+" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                                            <option value="AB-" <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep(1)">
                                        <i class="fas fa-arrow-left me-2"></i>Previous
                                    </button>
                                    <button type="button" class="btn btn-register" onclick="nextStep(3)">
                                        Next Step <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Step 3: Confirmation -->
                            <div class="form-step <?php echo $step == 3 ? 'active' : ''; ?>" id="step3">
                                <div class="text-center mb-4">
                                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                                    <h4 class="mt-3">Almost There!</h4>
                                    <p>Please review and confirm your registration</p>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="terms" required>
                                    <label class="form-check-label" for="terms">I agree to the <a href="../public/terms.php" target="_blank">Terms and Conditions</a> and <a href="../public/privacy-policy.php" target="_blank">Privacy Policy</a></label>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep(2)">
                                        <i class="fas fa-arrow-left me-2"></i>Previous
                                    </button>
                                    <button type="submit" class="btn btn-register" onclick="return validateForm()">
                                        <i class="fas fa-user-plus me-2"></i>Complete Registration
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p>Already have an account? <a href="login.php" style="color: #2b6c8f; font-weight: 600;">Login here</a></p>
                            <p><a href="../public/index.php" style="color: #6c757d;"><i class="fas fa-home me-1"></i>Back to Home</a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
let currentStep = <?php echo $step; ?>;

function nextStep(step) {
    // Validate step 1 fields
    if (currentStep === 1) {
        const fullName = document.querySelector('input[name="full_name"]').value;
        const username = document.querySelector('input[name="username"]').value;
        const email = document.querySelector('input[name="email"]').value;
        
        if (!fullName || !username || !email) {
            alert('Please fill in all required fields in Personal Information');
            return false;
        }
    }
    
    // Validate step 2 fields
    if (currentStep === 2) {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        
        if (password.length < 6) {
            alert('Password must be at least 6 characters long');
            return false;
        }
        
        if (password !== confirm) {
            alert('Passwords do not match');
            return false;
        }
    }
    
    // Update step display
    document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
    document.getElementById('step' + step).classList.add('active');
    
    // Update step indicators
    document.querySelectorAll('.step-item').forEach((el, index) => {
        if (index + 1 === step) {
            el.classList.add('active');
        } else {
            el.classList.remove('active');
        }
        if (index + 1 < step) {
            el.classList.add('completed');
        } else {
            el.classList.remove('completed');
        }
    });
    
    currentStep = step;
    
    // Update URL without page reload
    const url = new URL(window.location.href);
    url.searchParams.set('step', step);
    window.history.pushState({}, '', url);
}

function prevStep(step) {
    nextStep(step);
}

function validateForm() {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    const terms = document.getElementById('terms').checked;
    
    if (password.length < 6) {
        alert('Password must be at least 6 characters long');
        return false;
    }
    
    if (password !== confirm) {
        alert('Passwords do not match');
        return false;
    }
    
    if (!terms) {
        alert('Please agree to the Terms and Conditions');
        return false;
    }
    
    return true;
}
</script>

<?php include '../includes/footer.php'; ?>