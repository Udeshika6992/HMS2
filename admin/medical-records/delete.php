<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$record_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get record details for log
$sql = "SELECT id FROM medical_records WHERE id = $record_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Medical record not found';
    redirect('index.php');
}

$sql = "DELETE FROM medical_records WHERE id = $record_id";

if (mysqli_query($conn, $sql)) {
    logActivity($_SESSION['user_id'], "Deleted medical record #$record_id");
    $_SESSION['success'] = 'Medical record deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete medical record: ' . mysqli_error($conn);
}

redirect('index.php');
?>