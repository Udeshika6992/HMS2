<?php
$page_title = 'Add Patient';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $date_of_birth = sanitize($_POST['date_of_birth']);
    $gender = sanitize($_POST['gender']);
    $blood_group = sanitize($_POST['blood_group']);
    $emergency_name = sanitize($_POST['emergency_name']);
    $emergency_contact = sanitize($_POST['emergency_contact']);
    $allergies = sanitize($_POST['allergies']);
    $chronic_diseases = sanitize($_POST['chronic_diseases']);
    $current_medications = sanitize($_POST['current_medications']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'Please fill in all required fields';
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
                // Start transaction
                mysqli_begin_transaction($conn);
                
                try {
                    // Hash password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert into users table
                    $sql = "INSERT INTO users (username, email, password, full_name, phone, address, role, created_at) 
                            VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone', '$address', 'patient', NOW())";
                    
                    if (!mysqli_query($conn, $sql)) {
                        throw new Exception('Failed to create user');
                    }
                    
                    $user_id = mysqli_insert_id($conn);
                    
                    // Insert into patients table
                    $sql2 = "INSERT INTO patients (user_id, date_of_birth, gender, blood_group, emergency_name, 
                             emergency_contact, allergies, chronic_diseases, current_medications) 
                             VALUES ($user_id, " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ", 
                             " . ($gender ? "'$gender'" : "NULL") . ", " . ($blood_group ? "'$blood_group'" : "NULL") . ",
                             " . ($emergency_name ? "'$emergency_name'" : "NULL") . ",
                             " . ($emergency_contact ? "'$emergency_contact'" : "NULL") . ",
                             " . ($allergies ? "'$allergies'" : "NULL") . ",
                             " . ($chronic_diseases ? "'$chronic_diseases'" : "NULL") . ",
                             " . ($current_medications ? "'$current_medications'" : "NULL") . ")";
                    
                    if (!mysqli_query($conn, $sql2)) {
                        throw new Exception('Failed to create patient record');
                    }
                    
                    mysqli_commit($conn);
                    logActivity($_SESSION['user_id'], "Added new patient: $full_name");
                    $_SESSION['success'] = 'Patient added successfully';
                    redirect('index.php');
                    
                } catch (Exception $e) {
                    mysqli_rollback($conn);
                    $error = $e->getMessage();
                }
            }
        }
    }
}
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Add New Patient</h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Patients
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <h5 class="mb-3">Account Information</h5>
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
                                <label class="form-label required-field">Password</label>
                                <input type="password" class="form-control" name="password" id="password" required>
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" value="<?php echo $_POST['phone'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="date_of_birth" value="<?php echo $_POST['date_of_birth'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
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
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"><?php echo $_POST['address'] ?? ''; ?></textarea>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Emergency Contact</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Name</label>
                                <input type="text" class="form-control" name="emergency_name" value="<?php echo $_POST['emergency_name'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Number</label>
                                <input type="text" class="form-control" name="emergency_contact" value="<?php echo $_POST['emergency_contact'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Medical Information</h5>
                        <div class="mb-3">
                            <label class="form-label">Allergies</label>
                            <textarea class="form-control" name="allergies" rows="2"><?php echo $_POST['allergies'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Chronic Diseases</label>
                            <textarea class="form-control" name="chronic_diseases" rows="2"><?php echo $_POST['chronic_diseases'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Current Medications</label>
                            <textarea class="form-control" name="current_medications" rows="2"><?php echo $_POST['current_medications'] ?? ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Patient
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
function validateForm() {
    var password = document.getElementById('password').value;
    if (password.length < 6) {
        alert('Password must be at least 6 characters long');
        return false;
    }
    return true;
}
</script>

<?php include '../../includes/footer.php'; ?>