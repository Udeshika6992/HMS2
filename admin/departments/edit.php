<?php
$page_title = 'Edit Department';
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

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $icon = sanitize($_POST['icon']);
    
    if (empty($name)) {
        $error = 'Department name is required';
    } else {
        $sql = "UPDATE departments SET 
                name = '$name',
                description = " . ($description ? "'$description'" : "NULL") . ",
                icon = " . ($icon ? "'$icon'" : "'fa-building'") . "
                WHERE id = $dept_id";
        
        if (mysqli_query($conn, $sql)) {
            logActivity($_SESSION['user_id'], "Updated department: $name");
            $_SESSION['success'] = 'Department updated successfully';
            redirect('index.php');
        } else {
            $error = 'Failed to update department: ' . mysqli_error($conn);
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
                <h1 class="h2">Edit Department: <?php echo $department['name']; ?></h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Departments
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label required-field">Department Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo $department['name']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4"><?php echo $department['description'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Icon (Font Awesome class)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-icons"></i></span>
                                <input type="text" class="form-control" name="icon" value="<?php echo $department['icon'] ?? 'fa-building'; ?>">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Department
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>