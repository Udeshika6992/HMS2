<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get post details
$sql = "SELECT * FROM blog_posts WHERE id = $post_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Blog post not found';
    redirect('index.php');
}

$post = mysqli_fetch_assoc($result);

// Delete featured image if exists
if ($post['image']) {
    $image_path = '../../assets/images/blog/' . $post['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }
}

// Delete from database
$sql = "DELETE FROM blog_posts WHERE id = $post_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted blog post: " . $post['title']);
    $_SESSION['success'] = 'Blog post deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete blog post: ' . mysqli_error($conn);
}

redirect('index.php');
?>