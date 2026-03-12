<?php
$page_title = 'View Blog Post';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT b.*, u.full_name as author_name 
        FROM blog_posts b
        JOIN users u ON b.author_id = u.id
        WHERE b.id = $post_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Blog post not found';
    redirect('index.php');
}

$post = mysqli_fetch_assoc($result);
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
                <h1 class="h2">View Blog Post</h1>
                <div>
                    <a href="edit.php?id=<?php echo $post_id; ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="index.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <!-- Post Header -->
            <div class="card mb-4">
                <?php if ($post['image']): ?>
                    <img src="../../assets/images/blog/<?php echo $post['image']; ?>" class="card-img-top" alt="<?php echo $post['title']; ?>" style="max-height: 400px; object-fit: cover;">
                <?php endif; ?>
                <div class="card-body">
                    <h2 class="card-title"><?php echo $post['title']; ?></h2>
                    
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <small class="text-muted">
                                <i class="fas fa-user"></i> <?php echo $post['author_name']; ?>
                            </small>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar"></i> <?php echo formatDate($post['created_at'], 'd M Y'); ?>
                            </small>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">
                                <i class="fas fa-folder"></i> <?php echo $post['category'] ?? 'Uncategorized'; ?>
                            </small>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted">
                                <i class="fas fa-eye"></i> <?php echo $post['views']; ?> views
                            </small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <?php if ($post['status'] == 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php else: ?>
                            <span class="badge bg-warning">Draft</span>
                        <?php endif; ?>
                        
                        <?php if ($post['updated_at'] != $post['created_at']): ?>
                            <small class="text-muted ms-3">
                                Last updated: <?php echo formatDate($post['updated_at'], 'd M Y H:i'); ?>
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($post['excerpt']): ?>
                        <div class="alert alert-info">
                            <strong>Excerpt:</strong> <?php echo $post['excerpt']; ?>
                        </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="blog-content">
                        <?php echo nl2br($post['content']); ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>