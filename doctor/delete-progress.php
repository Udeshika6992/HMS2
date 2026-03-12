<?php
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$progress_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify record belongs to this doctor
$check_sql = "SELECT p.*, u.full_name as patient_name 
              FROM patient_progress p
              JOIN users u ON p.patient_id = u.id
              WHERE p.id = $progress_id AND p.recorded_by = $doctor_id";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = 'Progress record not found';
    redirect('my-patients.php');
}

$progress = mysqli_fetch_assoc($check_result);
$patient_id = $progress['patient_id'];

// Delete record
$sql = "DELETE FROM patient_progress WHERE id = $progress_id";

if (mysqli_query($conn, $sql)) {
    logActivity($doctor_id, "Deleted progress reading for patient: " . $progress['patient_name']);
    $_SESSION['success'] = 'Progress reading deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete progress reading';
}

redirect('patient-progress.php?patient_id=' . $patient_id);
?>