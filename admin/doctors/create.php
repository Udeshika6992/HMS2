<?php
$page_title = 'Add Doctor';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$error = '';

// Get departments for dropdown
$dept_sql = "SELECT * FROM departments ORDER BY name ASC";
$dept_result = mysqli_query($conn, $dept_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $specialization = sanitize($_POST['specialization']);
    $qualification = sanitize($_POST['qualification']);
    $experience = (int)$_POST['experience'];
    $department_id = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : 'NULL';
    $about = sanitize($_POST['about']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name) || empty($specialization)) {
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
                            VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone', '$address', 'doctor', NOW())";
                    
                    if (!mysqli_query($conn, $sql)) {
                        throw new Exception('Failed to create user');
                    }
                    
                    $user_id = mysqli_insert_id($conn);
                    
                    // Insert into doctors table
                    $sql2 = "INSERT INTO doctors (user_id, specialization, qualification, experience, department_id, about) 
                             VALUES ($user_id, '$specialization', '$qualification', $experience, $department_id, '$about')";
                    
                    if (!mysqli_query($conn, $sql2)) {
                        throw new Exception('Failed to create doctor record');
                    }
                    
                    mysqli_commit($conn);
                    logActivity($_SESSION['user_id'], "Added new doctor: $full_name");
                    $_SESSION['success'] = 'Doctor added successfully';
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
                <h1 class="h2">Add New Doctor</h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Doctors
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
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
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" value="<?php echo $_POST['phone'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Specialization</label>
                                <input type="text" class="form-control" name="specialization" value="<?php echo $_POST['specialization'] ?? ''; ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" class="form-control" name="qualification" value="<?php echo $_POST['qualification'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience (Years)</label>
                                <input type="number" class="form-control" name="experience" value="<?php echo $_POST['experience'] ?? '0'; ?>" min="0">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <select class="form-select" name="department_id">
                                    <option value="">Select Department</option>
                                    <?php mysqli_data_seek($dept_result, 0); ?>
                                    <?php while($dept = mysqli_fetch_assoc($dept_result)): ?>
                                        <option value="<?php echo $dept['id']; ?>" <?php echo (isset($_POST['department_id']) && $_POST['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                            <?php echo $dept['name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2"><?php echo $_POST['address'] ?? ''; ?></textarea>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">About Doctor</label>
                            <textarea class="form-control" name="about" rows="3"><?php echo $_POST['about'] ?? ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Doctor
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