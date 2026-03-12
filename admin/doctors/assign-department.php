<?php
$page_title = 'Assign Department';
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

// Get departments
$dept_sql = "SELECT * FROM departments ORDER BY name ASC";
$dept_result = mysqli_query($conn, $dept_sql);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $department_id = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : 'NULL';
    
    $sql = "UPDATE doctors SET department_id = $department_id WHERE user_id = $user_id";
    
    if (mysqli_query($conn, $sql)) {
        logActivity($_SESSION['user_id'], "Assigned department to doctor: " . $doctor['full_name']);
        $_SESSION['success'] = 'Department assigned successfully';
        redirect('index.php');
    } else {
        $error = 'Failed to assign department: ' . mysqli_error($conn);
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
                <h1 class="h2">Assign Department: <?php echo $doctor['full_name']; ?></h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <div class="alert alert-info mb-4">
                                <strong>Current Department:</strong> 
                                <?php echo $doctor['department_name'] ?? 'Not assigned'; ?>
                            </div>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Select Department</label>
                                    <select class="form-select" name="department_id">
                                        <option value="">None (Remove from department)</option>
                                        <?php while($dept = mysqli_fetch_assoc($dept_result)): ?>
                                            <option value="<?php echo $dept['id']; ?>" <?php echo ($doctor['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                                <?php echo $dept['name']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Assign Department
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>