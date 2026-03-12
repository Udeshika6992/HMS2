<?php
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$symptom_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify symptom belongs to patient
$check_sql = "SELECT id FROM symptom_tracker WHERE id = $symptom_id AND patient_id = $patient_id";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = 'Symptom not found';
    redirect('progress-dashboard.php');
}

// Delete symptom
$sql = "DELETE FROM symptom_tracker WHERE id = $symptom_id";

if (mysqli_query($conn, $sql)) {
    $_SESSION['success'] = 'Symptom deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete symptom';
}

redirect('progress-dashboard.php');
?>