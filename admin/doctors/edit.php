<?php
$page_title = 'Edit Doctor';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctor = getDoctorDetails($user_id);

if (!$doctor) {
    $_SESSION['error'] = 'Doctor not found';
    redirect('index.php');
}

// Get departments for dropdown
$dept_sql = "SELECT * FROM departments ORDER BY name ASC";
$dept_result = mysqli_query($conn, $dept_sql);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $specialization = sanitize($_POST['specialization']);
    $qualification = sanitize($_POST['qualification']);
    $experience = (int)$_POST['experience'];
    $department_id = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : 'NULL';
    $about = sanitize($_POST['about']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($full_name) || empty($specialization)) {
        $error = 'Please fill in all required fields';
    } else {
        // Update users table
        $sql1 = "UPDATE users SET full_name = '$full_name', phone = '$phone', address = '$address', is_active = $is_active WHERE id = $user_id";
        
        // Update doctors table
        $sql2 = "UPDATE doctors SET specialization = '$specialization', qualification = '$qualification', 
                 experience = $experience, department_id = $department_id, about = '$about' WHERE user_id = $user_id";
        
        if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
            logActivity($_SESSION['user_id'], "Updated doctor: $full_name");
            $_SESSION['success'] = 'Doctor updated successfully';
            redirect('index.php');
        } else {
            $error = 'Failed to update doctor: ' . mysqli_error($conn);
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
                <h1 class="h2">Edit Doctor: <?php echo $doctor['full_name']; ?></h1>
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
                                <input type="text" class="form-control" name="full_name" value="<?php echo $doctor['full_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo $doctor['username']; ?>" readonly disabled>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo $doctor['email']; ?>" readonly disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" value="<?php echo $doctor['phone'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Specialization</label>
                                <input type="text" class="form-control" name="specialization" value="<?php echo $doctor['specialization'] ?? ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" class="form-control" name="qualification" value="<?php echo $doctor['qualification'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience (Years)</label>
                                <input type="number" class="form-control" name="experience" value="<?php echo $doctor['experience'] ?? '0'; ?>" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <select class="form-select" name="department_id">
                                    <option value="">Select Department</option>
                                    <?php mysqli_data_seek($dept_result, 0); ?>
                                    <?php while($dept = mysqli_fetch_assoc($dept_result)): ?>
                                        <option value="<?php echo $dept['id']; ?>" <?php echo ($doctor['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                            <?php echo $dept['name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"><?php echo $doctor['address'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">About Doctor</label>
                            <textarea class="form-control" name="about" rows="3"><?php echo $doctor['about'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" <?php echo $doctor['is_active'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">Active Account</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Doctor
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>