<?php
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$record_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify record belongs to this doctor
$check_sql = "SELECT mr.*, u.full_name as patient_name 
              FROM medical_records mr
              JOIN users u ON mr.patient_id = u.id
              WHERE mr.id = $record_id AND mr.doctor_id = $doctor_id";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = 'Medical record not found';
    redirect('my-patients.php');
}

$record = mysqli_fetch_assoc($check_result);
$patient_id = $record['patient_id'];

// Delete record
$sql = "DELETE FROM medical_records WHERE id = $record_id";

if (mysqli_query($conn, $sql)) {
    logActivity($doctor_id, "Deleted medical record #$record_id for patient: " . $record['patient_name']);
    $_SESSION['success'] = 'Medical record deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete medical record';
}

redirect('patient-medical-history.php?patient_id=' . $patient_id);
?>