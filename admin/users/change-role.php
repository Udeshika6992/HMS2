<?php
$page_title = 'Change User Role';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = getUserDetails($user_id);

if (!$user) {
    $_SESSION['error'] = 'User not found';
    redirect('index.php');
}

if ($user_id == $_SESSION['user_id']) {
    $_SESSION['error'] = 'You cannot change your own role';
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_role = sanitize($_POST['new_role']);
    
    if ($new_role == $user['role']) {
        $error = 'New role is the same as current role';
    } else {
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Update user role
            $sql = "UPDATE users SET role = '$new_role' WHERE id = $user_id";
            if (!mysqli_query($conn, $sql)) {
                throw new Exception('Failed to update user role');
            }
            
            // Handle role-specific tables
            if ($new_role == 'doctor') {
                // Check if doctor record exists
                $check = mysqli_query($conn, "SELECT id FROM doctors WHERE user_id = $user_id");
                if (mysqli_num_rows($check) == 0) {
                    // Create doctor record
                    $insert = "INSERT INTO doctors (user_id) VALUES ($user_id)";
                    if (!mysqli_query($conn, $insert)) {
                        throw new Exception('Failed to create doctor record');
                    }
                }
            } elseif ($new_role == 'patient') {
                // Check if patient record exists
                $check = mysqli_query($conn, "SELECT id FROM patients WHERE user_id = $user_id");
                if (mysqli_num_rows($check) == 0) {
                    // Create patient record
                    $insert = "INSERT INTO patients (user_id) VALUES ($user_id)";
                    if (!mysqli_query($conn, $insert)) {
                        throw new Exception('Failed to create patient record');
                    }
                }
            }
            
            mysqli_commit($conn);
            logActivity($_SESSION['user_id'], "Changed role for user " . $user['username'] . " from " . $user['role'] . " to $new_role");
            $_SESSION['success'] = 'User role changed successfully';
            redirect('index.php');
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = $e->getMessage();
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
                <h1 class="h2">Change Role: <?php echo $user['full_name']; ?></h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Users
                </a>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <div class="alert alert-info">
                                <strong>Current Role:</strong> 
                                <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'doctor' ? 'success' : 'info'); ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </div>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Select New Role</label>
                                    <select class="form-select" name="new_role" required>
                                        <option value="">Select Role</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'disabled' : ''; ?>>Admin</option>
                                        <option value="doctor" <?php echo $user['role'] == 'doctor' ? 'disabled' : ''; ?>>Doctor</option>
                                        <option value="patient" <?php echo $user['role'] == 'patient' ? 'disabled' : ''; ?>>Patient</option>
                                    </select>
                                </div>
                                
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Changing user role may affect their permissions and access to the system.
                                </div>
                                
                                <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to change this user\'s role?')">
                                    <i class="fas fa-save"></i> Change Role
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