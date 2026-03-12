<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$image_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get image details
$sql = "SELECT * FROM gallery WHERE id = $image_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Image not found';
    redirect('index.php');
}

$image = mysqli_fetch_assoc($result);

// Delete file from server
$file_path = '../../assets/images/gallery/' . $image['image_path'];
if (file_exists($file_path)) {
    unlink($file_path);
}

// Delete from database
$sql = "DELETE FROM gallery WHERE id = $image_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted gallery image: " . $image['title']);
    $_SESSION['success'] = 'Image deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete image';
}

redirect('index.php');
?>