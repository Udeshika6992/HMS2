<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$patient = getPatientDetails($user_id);

if (!$patient) {
    $_SESSION['error'] = 'Patient not found';
    redirect('index.php');
}

// Delete user (cascading will handle patient record)
$sql = "DELETE FROM users WHERE id = $user_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted patient: " . $patient['full_name']);
    $_SESSION['success'] = 'Patient deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete patient: ' . mysqli_error($conn);
}

redirect('index.php');
?>