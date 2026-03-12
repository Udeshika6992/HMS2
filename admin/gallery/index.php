<?php
$page_title = 'Gallery Management';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get filter
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';

// Build query
$sql = "SELECT * FROM gallery";
if ($category) {
    $sql .= " WHERE category = '$category'";
}
$sql .= " ORDER BY created_at DESC";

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
                <h1 class="h2">Gallery Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="upload.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-upload"></i> Upload New Image
                    </a>
                </div>
            </div>
            
            <!-- Category Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Filter by Category</label>
                            <select class="form-select" name="category" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <option value="facility" <?php echo $category == 'facility' ? 'selected' : ''; ?>>Facilities</option>
                                <option value="department" <?php echo $category == 'department' ? 'selected' : ''; ?>>Departments</option>
                                <option value="staff" <?php echo $category == 'staff' ? 'selected' : ''; ?>>Staff</option>
                                <option value="equipment" <?php echo $category == 'equipment' ? 'selected' : ''; ?>>Equipment</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="index.php" class="btn btn-secondary">Clear Filter</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Gallery Grid -->
            <div class="row">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($image = mysqli_fetch_assoc($result)): ?>
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card h-100">
                                <img src="../../assets/images/gallery/<?php echo $image['image_path']; ?>" 
                                     class="card-img-top" alt="<?php echo $image['title']; ?>"
                                     style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo $image['title']; ?></h6>
                                    <p class="card-text small text-muted">
                                        <?php echo substr($image['description'] ?? '', 0, 50); ?>
                                    </p>
                                    <p class="small">
                                        <span class="badge bg-info"><?php echo ucfirst($image['category']); ?></span>
                                    </p>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="btn-group w-100">
                                        <a href="edit.php?id=<?php echo $image['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?php echo $image['id']; ?>" class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this image?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            No images found. <a href="upload.php">Upload your first image</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>