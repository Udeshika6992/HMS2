<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$prescription_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get prescription details for log
$sql = "SELECT id FROM prescriptions WHERE id = $prescription_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Prescription not found';
    redirect('index.php');
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Delete prescription items first (foreign key constraint)
    $delete_items = "DELETE FROM prescription_items WHERE prescription_id = $prescription_id";
    if (!mysqli_query($conn, $delete_items)) {
        throw new Exception('Failed to delete prescription items');
    }
    
    // Delete prescription
    $delete_presc = "DELETE FROM prescriptions WHERE id = $prescription_id";
    if (!mysqli_query($conn, $delete_presc)) {
        throw new Exception('Failed to delete prescription');
    }
    
    mysqli_commit($conn);
    logActivity($_SESSION['user_id'], "Deleted prescription #$prescription_id");
    $_SESSION['success'] = 'Prescription deleted successfully';
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] = $e->getMessage();
}

redirect('index.php');
?>