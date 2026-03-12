<?php
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$record_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get record details
$sql = "SELECT mr.*, 
               u.full_name as doctor_name,
               d.specialization,
               pat.full_name as patient_name,
               p.blood_group,
               p.date_of_birth,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as patient_age
        FROM medical_records mr
        JOIN users u ON mr.doctor_id = u.id
        LEFT JOIN doctors d ON u.id = d.user_id
        JOIN users pat ON mr.patient_id = pat.id
        LEFT JOIN patients p ON pat.id = p.user_id
        WHERE mr.id = $record_id AND mr.patient_id = $patient_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Medical record not found';
    redirect('medical-history.php');
}

$record = mysqli_fetch_assoc($result);

// Set headers for file download
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="medical_record_' . $record_id . '_' . date('Y-m-d', strtotime($record['record_date'])) . '.txt"');

// Create content
$content = "========================================\n";
$content .= "       DELTHOTA DIVISIONAL HOSPITAL      \n";
$content .= "========================================\n\n";
$content .= "           MEDICAL RECORD                 \n";
$content .= "========================================\n\n";
$content .= "Record ID: #" . str_pad($record['id'], 6, '0', STR_PAD_LEFT) . "\n";
$content .= "Date: " . date('l, d F Y', strtotime($record['record_date'])) . "\n\n";
$content .= "PATIENT INFORMATION:\n";
$content .= "--------------------\n";
$content .= "Name: " . $record['patient_name'] . "\n";
$content .= "Age: " . ($record['patient_age'] ?? 'N/A') . " years\n";
$content .= "Blood Group: " . ($record['blood_group'] ?? 'N/A') . "\n\n";
$content .= "DOCTOR INFORMATION:\n";
$content .= "--------------------\n";
$content .= "Doctor: Dr. " . $record['doctor_name'] . "\n";
$content .= "Specialization: " . ($record['specialization'] ?? 'General') . "\n\n";
$content .= "CLINICAL DETAILS:\n";
$content .= "------------------\n";
$content .= "Diagnosis:\n" . ($record['diagnosis'] ?? 'N/A') . "\n\n";
$content .= "Treatment:\n" . ($record['treatment'] ?? 'N/A') . "\n\n";
if ($record['notes']) {
    $content .= "Additional Notes:\n" . $record['notes'] . "\n\n";
}
if ($record['follow_up_date']) {
    $content .= "Follow-up Date: " . date('l, d F Y', strtotime($record['follow_up_date'])) . "\n\n";
}
$content .= "========================================\n";
$content .= "This is a computer generated document.\n";
$content .= "Valid only with doctor's signature.\n";
$content .= "========================================\n";

echo $content;
exit;
?>