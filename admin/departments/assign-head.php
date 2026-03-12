<?php
$page_title = 'Assign Department Head';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$dept_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM departments WHERE id = $dept_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Department not found';
    redirect('index.php');
}

$department = mysqli_fetch_assoc($result);

// Get doctors in this department
$doctors_sql = "SELECT u.id, u.full_name, d.specialization
                FROM users u
                JOIN doctors d ON u.id = d.user_id
                WHERE d.department_id = $dept_id AND u.role = 'doctor'
                ORDER BY u.full_name";
$doctors_result = mysqli_query($conn, $doctors_sql);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $head_doctor_id = !empty($_POST['head_doctor_id']) ? (int)$_POST['head_doctor_id'] : 'NULL';
    
    $sql = "UPDATE departments SET head_doctor_id = $head_doctor_id WHERE id = $dept_id";
    
    if (mysqli_query($conn, $sql)) {
        logActivity($_SESSION['user_id'], "Assigned head to department: " . $department['name']);
        $_SESSION['success'] = 'Department head assigned successfully';
        redirect('view.php?id=' . $dept_id);
    } else {
        $error = 'Failed to assign department head: ' . mysqli_error($conn);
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
                <h1 class="h2">Assign Department Head: <?php echo $department['name']; ?></h1>
                <a href="view.php?id=<?php echo $dept_id; ?>" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Select Head of Department</label>
                            <select class="form-select" name="head_doctor_id">
                                <option value="">None (Remove current head)</option>
                                <?php while($doc = mysqli_fetch_assoc($doctors_result)): ?>
                                    <option value="<?php echo $doc['id']; ?>" <?php echo $department['head_doctor_id'] == $doc['id'] ? 'selected' : ''; ?>>
                                        <?php echo $doc['full_name']; ?> (<?php echo $doc['specialization']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Assign Head
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>