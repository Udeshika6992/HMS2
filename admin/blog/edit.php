<?php
$page_title = 'Edit Blog Post';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM blog_posts WHERE id = $post_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Blog post not found';
    redirect('index.php');
}

$post = mysqli_fetch_assoc($result);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $excerpt = sanitize($_POST['excerpt']);
    $category = sanitize($_POST['category']);
    $status = sanitize($_POST['status']);
    $image = $post['image']; // Keep existing image by default
    
    if (empty($title) || empty($content)) {
        $error = 'Please fill in all required fields';
    } else {
        // Handle new image upload if provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = '../../assets/images/blog/';
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $new_image = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_image;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($file_extension, $allowed_types)) {
                $error = 'Only JPG, JPEG, PNG & GIF files are allowed for images';
            } elseif ($_FILES['image']['size'] > 2000000) {
                $error = 'Image size must be less than 2MB';
            } elseif (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Delete old image
                if ($post['image'] && file_exists($target_dir . $post['image'])) {
                    unlink($target_dir . $post['image']);
                }
                $image = $new_image;
            } else {
                $error = 'Failed to upload image';
            }
        }
        
        if (empty($error)) {
            $sql = "UPDATE blog_posts SET 
                    title = '$title',
                    content = '$content',
                    excerpt = " . ($excerpt ? "'$excerpt'" : "NULL") . ",
                    image = " . ($image ? "'$image'" : "NULL") . ",
                    category = " . ($category ? "'$category'" : "NULL") . ",
                    status = '$status'
                    WHERE id = $post_id";
            
            if (mysqli_query($conn, $sql)) {
                logActivity($_SESSION['user_id'], "Updated blog post: $title");
                $_SESSION['success'] = 'Blog post updated successfully';
                redirect('index.php');
            } else {
                $error = 'Failed to update blog post: ' . mysqli_error($conn);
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
                <h1 class="h2">Edit Blog Post</h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Blog
                </a>
            </div>
            
            <div class="row">
                <?php if ($post['image']): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="../../assets/images/blog/<?php echo $post['image']; ?>" 
                                 alt="<?php echo $post['title']; ?>" 
                                 style="max-width: 100%; max-height: 200px; object-fit: cover;">
                            <p class="mt-2">
                                <small class="text-muted">Current featured image</small>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="<?php echo $post['image'] ? 'col-md-8' : 'col-md-12'; ?>">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label required-field">Title</label>
                                    <input type="text" class="form-control" name="title" value="<?php echo $post['title']; ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Excerpt/Summary</label>
                                    <textarea class="form-control" name="excerpt" rows="2"><?php echo $post['excerpt'] ?? ''; ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Content</label>
                                    <textarea class="form-control" name="content" rows="10" required><?php echo $post['content']; ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category</label>
                                        <input type="text" class="form-control" name="category" value="<?php echo $post['category'] ?? ''; ?>">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label required-field">Status</label>
                                        <select class="form-select" name="status" required>
                                            <option value="draft" <?php echo $post['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                                            <option value="published" <?php echo $post['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Featured Image</label>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                    <small class="text-muted">Leave empty to keep current image. New image will replace old one.</small>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Post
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