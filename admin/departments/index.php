<?php
$page_title = 'Manage Departments';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get search parameter
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$sql = "SELECT d.*, 
               COUNT(DISTINCT doc.user_id) as doctor_count,
               u.full_name as head_doctor_name
        FROM departments d
        LEFT JOIN doctors doc ON d.id = doc.department_id
        LEFT JOIN users u ON d.head_doctor_id = u.id
        WHERE 1=1";

if ($search) {
    $sql .= " AND (d.name LIKE '%$search%' OR d.description LIKE '%$search%')";
}

$sql .= " GROUP BY d.id ORDER BY d.name ASC";

$result = mysqli_query($conn, $sql);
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
                <h1 class="h2">Manage Departments</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="create.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Add New Department
                    </a>
                </div>
            </div>
            
            <!-- Search -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-10">
                            <input type="text" class="form-control" name="search" placeholder="Search departments..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Departments Grid -->
            <div class="row">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($dept = mysqli_fetch_assoc($result)): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-building me-2"></i>
                                        <?php echo $dept['name']; ?>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="card-text"><?php echo substr($dept['description'] ?? 'No description', 0, 100); ?></p>
                                    
                                    <div class="mb-2">
                                        <strong><i class="fas fa-user-md me-2"></i>Doctors:</strong>
                                        <span class="badge bg-info"><?php echo $dept['doctor_count']; ?></span>
                                    </div>
                                    
                                    <?php if ($dept['head_doctor_name']): ?>
                                        <div class="mb-2">
                                            <strong><i class="fas fa-user-tie me-2"></i>Head:</strong>
                                            <?php echo $dept['head_doctor_name']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-group w-100">
                                        <a href="view.php?id=<?php echo $dept['id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="edit.php?id=<?php echo $dept['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="assign-head.php?id=<?php echo $dept['id']; ?>" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-user-tie"></i> Assign Head
                                        </a>
                                        <a href="delete.php?id=<?php echo $dept['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this department?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            No departments found. <a href="create.php">Add your first department</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>