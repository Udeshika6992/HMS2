<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$doctor = getDoctorDetails($user_id);

if (!$doctor) {
    $_SESSION['error'] = 'Doctor not found';
    redirect('index.php');
}

// Delete user (cascading will handle doctor record)
$sql = "DELETE FROM users WHERE id = $user_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted doctor: " . $doctor['full_name']);
    $_SESSION['success'] = 'Doctor deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete doctor: ' . mysqli_error($conn);
}

redirect('index.php');
?>