<?php
$page_title = 'Create Blog Post';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $excerpt = sanitize($_POST['excerpt']);
    $category = sanitize($_POST['category']);
    $status = sanitize($_POST['status']);
    $image = '';
    
    if (empty($title) || empty($content)) {
        $error = 'Please fill in all required fields';
    } else {
        // Handle image upload if provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = '../../assets/images/blog/';
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $image = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $image;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($file_extension, $allowed_types)) {
                $error = 'Only JPG, JPEG, PNG & GIF files are allowed for images';
            } elseif ($_FILES['image']['size'] > 2000000) {
                $error = 'Image size must be less than 2MB';
            } elseif (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $error = 'Failed to upload image';
            }
        }
        
        if (empty($error)) {
            $sql = "INSERT INTO blog_posts (title, content, excerpt, image, category, author_id, status, created_at) 
                    VALUES ('$title', '$content', " . ($excerpt ? "'$excerpt'" : "NULL") . ", 
                    " . ($image ? "'$image'" : "NULL") . ", " . ($category ? "'$category'" : "NULL") . ", 
                    {$_SESSION['user_id']}, '$status', NOW())";
            
            if (mysqli_query($conn, $sql)) {
                logActivity($_SESSION['user_id'], "Created blog post: $title");
                $_SESSION['success'] = 'Blog post created successfully';
                redirect('index.php');
            } else {
                $error = 'Failed to create blog post: ' . mysqli_error($conn);
                // Delete uploaded image if database insert fails
                if ($image && file_exists($target_file)) {
                    unlink($target_file);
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
                <h1 class="h2">Create New Blog Post</h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Blog
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label required-field">Title</label>
                            <input type="text" class="form-control" name="title" value="<?php echo $_POST['title'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Excerpt/Summary</label>
                            <textarea class="form-control" name="excerpt" rows="2"><?php echo $_POST['excerpt'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label required-field">Content</label>
                            <textarea class="form-control" name="content" rows="10" required><?php echo $_POST['content'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" name="category" value="<?php echo $_POST['category'] ?? ''; ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="draft" <?php echo (isset($_POST['status']) && $_POST['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="published" <?php echo (isset($_POST['status']) && $_POST['status'] == 'published') ? 'selected' : ''; ?>>Publish</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Featured Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <small class="text-muted">Optional. Max 2MB. Recommended size: 1200x630px</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Post
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>