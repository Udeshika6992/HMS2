<?php
$page_title = 'Edit Image';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$image_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM gallery WHERE id = $image_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Image not found';
    redirect('index.php');
}

$image = mysqli_fetch_assoc($result);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $category = sanitize($_POST['category']);
    
    if (empty($title) || empty($category)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "UPDATE gallery SET 
                title = '$title',
                description = " . ($description ? "'$description'" : "NULL") . ",
                category = '$category'
                WHERE id = $image_id";
        
        if (mysqli_query($conn, $sql)) {
            logActivity($_SESSION['user_id'], "Updated gallery image: $title");
            $_SESSION['success'] = 'Image information updated successfully';
            redirect('index.php');
        } else {
            $error = 'Failed to update image information';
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
                <h1 class="h2">Edit Image: <?php echo $image['title']; ?></h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Gallery
                </a>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="../../assets/images/gallery/<?php echo $image['image_path']; ?>" 
                                 alt="<?php echo $image['title']; ?>" 
                                 style="max-width: 100%; max-height: 300px; object-fit: contain;">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label required-field">Image Title</label>
                                    <input type="text" class="form-control" name="title" value="<?php echo $image['title']; ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3"><?php echo $image['description'] ?? ''; ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Category</label>
                                    <select class="form-select" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="facility" <?php echo $image['category'] == 'facility' ? 'selected' : ''; ?>>Facilities</option>
                                        <option value="department" <?php echo $image['category'] == 'department' ? 'selected' : ''; ?>>Departments</option>
                                        <option value="staff" <?php echo $image['category'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                                        <option value="equipment" <?php echo $image['category'] == 'equipment' ? 'selected' : ''; ?>>Equipment</option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Information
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