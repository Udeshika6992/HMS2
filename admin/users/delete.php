<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($user_id == $_SESSION['user_id']) {
    $_SESSION['error'] = 'You cannot delete your own account';
    redirect('index.php');
}

$user = getUserDetails($user_id);

if (!$user) {
    $_SESSION['error'] = 'User not found';
    redirect('index.php');
}

// Delete user (cascading will handle related records)
$sql = "DELETE FROM users WHERE id = $user_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted user: " . $user['username']);
    $_SESSION['success'] = 'User deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete user: ' . mysqli_error($conn);
}

redirect('index.php');
?>