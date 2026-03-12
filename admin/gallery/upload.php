<?php
$page_title = 'Upload Image';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $category = sanitize($_POST['category']);
    
    if (empty($title) || empty($category)) {
        $error = 'Please fill in all required fields';
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        $error = 'Please select an image to upload';
    } else {
        // Upload image
        $target_dir = '../../assets/images/gallery/';
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $filename = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $filename;
        
        // Check file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_extension, $allowed_types)) {
            $error = 'Only JPG, JPEG, PNG & GIF files are allowed';
        } elseif ($_FILES['image']['size'] > 5000000) {
            $error = 'File size must be less than 5MB';
        } elseif (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // Save to database
            $sql = "INSERT INTO gallery (title, description, image_path, category, created_at) 
                    VALUES ('$title', " . ($description ? "'$description'" : "NULL") . ", '$filename', '$category', NOW())";
            
            if (mysqli_query($conn, $sql)) {
                logActivity($_SESSION['user_id'], "Uploaded gallery image: $title");
                $_SESSION['success'] = 'Image uploaded successfully';
                redirect('index.php');
            } else {
                $error = 'Failed to save image information';
                // Delete uploaded file if database insert fails
                unlink($target_file);
            }
        } else {
            $error = 'Failed to upload image';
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
                <h1 class="h2">Upload New Image</h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Gallery
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label required-field">Image Title</label>
                            <input type="text" class="form-control" name="title" value="<?php echo $_POST['title'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo $_POST['description'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label required-field">Category</label>
                            <select class="form-select" name="category" required>
                                <option value="">Select Category</option>
                                <option value="facility" <?php echo (isset($_POST['category']) && $_POST['category'] == 'facility') ? 'selected' : ''; ?>>Facilities</option>
                                <option value="department" <?php echo (isset($_POST['category']) && $_POST['category'] == 'department') ? 'selected' : ''; ?>>Departments</option>
                                <option value="staff" <?php echo (isset($_POST['category']) && $_POST['category'] == 'staff') ? 'selected' : ''; ?>>Staff</option>
                                <option value="equipment" <?php echo (isset($_POST['category']) && $_POST['category'] == 'equipment') ? 'selected' : ''; ?>>Equipment</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label required-field">Select Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*" required>
                            <small class="text-muted">Allowed: JPG, JPEG, PNG, GIF (Max 5MB)</small>
                        </div>
                        
                        <div class="mb-3">
                            <div id="imagePreview" class="mt-2" style="display: none;">
                                <img src="#" alt="Preview" style="max-width: 200px; max-height: 200px;">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Image
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.querySelector('input[name="image"]').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    const img = preview.querySelector('img');
    const file = e.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});
</script>

<?php include '../../includes/footer.php'; ?>