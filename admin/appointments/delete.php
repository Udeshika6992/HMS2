<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get appointment details for log
$sql = "SELECT id FROM appointments WHERE id = $appointment_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('index.php');
}

$sql = "DELETE FROM appointments WHERE id = $appointment_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted appointment #$appointment_id");
    $_SESSION['success'] = 'Appointment deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete appointment: ' . mysqli_error($conn);
}

redirect('index.php');
?>