<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get date range
$date_from = isset($_GET['from']) ? sanitize($_GET['from']) : date('Y-m-d', strtotime('-30 days'));
$date_to = isset($_GET['to']) ? sanitize($_GET['to']) : date('Y-m-d');

// Build query
$sql = "SELECT 
            mr.id,
            mr.record_date,
            pat.full_name as patient_name,
            pat.email as patient_email,
            pat.phone as patient_phone,
            doc.full_name as doctor_name,
            mr.diagnosis,
            mr.treatment,
            mr.notes,
            mr.follow_up_date,
            mr.created_at
        FROM medical_records mr
        JOIN users pat ON mr.patient_id = pat.id
        JOIN users doc ON mr.doctor_id = doc.id
        WHERE mr.record_date BETWEEN '$date_from' AND '$date_to'
        ORDER BY mr.record_date DESC";

$result = mysqli_query($conn, $sql);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="medical_records_' . $date_from . '_to_' . $date_to . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add headers
fputcsv($output, [
    'Record ID',
    'Record Date',
    'Patient Name',
    'Patient Email',
    'Patient Phone',
    'Doctor Name',
    'Diagnosis',
    'Treatment',
    'Notes',
    'Follow-up Date',
    'Created At'
]);

// Add data rows
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['record_date'],
        $row['patient_name'],
        $row['patient_email'],
        $row['patient_phone'] ?? '',
        $row['doctor_name'],
        $row['diagnosis'] ?? '',
        $row['treatment'] ?? '',
        $row['notes'] ?? '',
        $row['follow_up_date'] ?? '',
        $row['created_at']
    ]);
}

fclose($output);
exit;
?>