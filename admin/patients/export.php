<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get all patients
$sql = "SELECT u.id, u.username, u.email, u.full_name, u.phone, u.address, u.created_at,
               p.date_of_birth, p.gender, p.blood_group, p.emergency_name, p.emergency_contact,
               p.allergies, p.chronic_diseases, p.current_medications,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age,
               (SELECT COUNT(*) FROM appointments WHERE patient_id = u.id) as total_appointments,
               (SELECT COUNT(*) FROM medical_records WHERE patient_id = u.id) as total_records
        FROM users u 
        JOIN patients p ON u.id = p.user_id 
        WHERE u.role = 'patient'
        ORDER BY u.full_name ASC";

$result = mysqli_query($conn, $sql);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="patients_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add headers
fputcsv($output, [
    'ID',
    'Username',
    'Email',
    'Full Name',
    'Phone',
    'Address',
    'Date of Birth',
    'Age',
    'Gender',
    'Blood Group',
    'Emergency Contact Name',
    'Emergency Contact Phone',
    'Allergies',
    'Chronic Diseases',
    'Current Medications',
    'Total Appointments',
    'Total Medical Records',
    'Registered Date'
]);

// Add data rows
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['username'],
        $row['email'],
        $row['full_name'],
        $row['phone'] ?? '',
        $row['address'] ?? '',
        $row['date_of_birth'] ?? '',
        $row['age'] ?? '',
        ucfirst($row['gender'] ?? ''),
        $row['blood_group'] ?? '',
        $row['emergency_name'] ?? '',
        $row['emergency_contact'] ?? '',
        $row['allergies'] ?? '',
        $row['chronic_diseases'] ?? '',
        $row['current_medications'] ?? '',
        $row['total_appointments'],
        $row['total_records'],
        $row['created_at']
    ]);
}

fclose($output);
exit;
?>