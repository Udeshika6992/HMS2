<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$dept_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Check if department has doctors
$check_sql = "SELECT COUNT(*) as count FROM doctors WHERE department_id = $dept_id";
$check_result = mysqli_query($conn, $check_sql);
$check = mysqli_fetch_assoc($check_result);

if ($check['count'] > 0) {
    $_SESSION['error'] = 'Cannot delete department with assigned doctors. Please reassign doctors first.';
    redirect('index.php');
}

$sql = "DELETE FROM departments WHERE id = $dept_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted department ID: $dept_id");
    $_SESSION['success'] = 'Department deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete department: ' . mysqli_error($conn);
}

redirect('index.php');
?>