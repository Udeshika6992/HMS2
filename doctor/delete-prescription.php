<?php
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$prescription_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify prescription belongs to this doctor
$check_sql = "SELECT p.*, u.full_name as patient_name 
              FROM prescriptions p
              JOIN users u ON p.patient_id = u.id
              WHERE p.id = $prescription_id AND p.doctor_id = $doctor_id";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = 'Prescription not found';
    redirect('my-patients.php');
}

$prescription = mysqli_fetch_assoc($check_result);

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Delete prescription items first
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
    
    logActivity($doctor_id, "Deleted prescription #$prescription_id for patient: " . $prescription['patient_name']);
    
    $_SESSION['success'] = 'Prescription deleted successfully';
    redirect('patient-medical-history.php?patient_id=' . $prescription['patient_id']);
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] = $e->getMessage();
    redirect('view-prescription.php?id=' . $prescription_id);
}
?>