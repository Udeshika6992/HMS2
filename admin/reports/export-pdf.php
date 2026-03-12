<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get parameters
$type = isset($_GET['type']) ? sanitize($_GET['type']) : 'appointments';
$from_date = isset($_GET['from']) ? sanitize($_GET['from']) : date('Y-m-d', strtotime('-30 days'));
$to_date = isset($_GET['to']) ? sanitize($_GET['to']) : date('Y-m-d');

// Set headers for CSV download (simpler than PDF for this example)
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $type . '_report_' . $from_date . '_to_' . $to_date . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add UTF-8 BOM for Excel compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Generate report based on type
switch($type) {
    case 'appointments':
        // Appointments report
        fputcsv($output, ['Date', 'Patient', 'Doctor', 'Time', 'Status', 'Symptoms']);
        
        $sql = "SELECT 
                    a.appointment_date,
                    pat.full_name as patient,
                    doc.full_name as doctor,
                    a.appointment_time,
                    a.status,
                    a.symptoms
                FROM appointments a
                JOIN users pat ON a.patient_id = pat.id
                JOIN users doc ON a.doctor_id = doc.id
                WHERE a.appointment_date BETWEEN '$from_date' AND '$to_date'
                ORDER BY a.appointment_date DESC";
        break;
        
    case 'patients':
        // Patients report
        fputcsv($output, ['Patient Name', 'Email', 'Phone', 'Blood Group', 'Gender', 'Age', 'Registered Date']);
        
        $sql = "SELECT 
                    u.full_name,
                    u.email,
                    u.phone,
                    p.blood_group,
                    p.gender,
                    TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age,
                    u.created_at
                FROM users u
                JOIN patients p ON u.id = p.user_id
                WHERE u.role = 'patient'
                ORDER BY u.created_at DESC";
        break;
        
    case 'doctors':
        // Doctors report
        fputcsv($output, ['Doctor Name', 'Specialization', 'Email', 'Phone', 'Experience', 'Total Appointments', 'Avg Rating']);
        
        $sql = "SELECT 
                    u.full_name,
                    d.specialization,
                    u.email,
                    u.phone,
                    d.experience,
                    COUNT(a.id) as total_appointments,
                    AVG(f.rating) as avg_rating
                FROM users u
                JOIN doctors d ON u.id = d.user_id
                LEFT JOIN appointments a ON u.id = a.doctor_id
                    AND a.appointment_date BETWEEN '$from_date' AND '$to_date'
                LEFT JOIN feedback f ON u.id = f.doctor_id
                WHERE u.role = 'doctor'
                GROUP BY u.id
                ORDER BY total_appointments DESC";
        break;
        
    case 'departments':
        // Departments report
        fputcsv($output, ['Department', 'Head Doctor', 'Total Doctors', 'Total Appointments']);
        
        $sql = "SELECT 
                    dep.name,
                    u.full_name as head_doctor,
                    COUNT(DISTINCT d.user_id) as doctor_count,
                    COUNT(a.id) as appointment_count
                FROM departments dep
                LEFT JOIN users u ON dep.head_doctor_id = u.id
                LEFT JOIN doctors d ON dep.id = d.department_id
                LEFT JOIN appointments a ON d.user_id = a.doctor_id
                    AND a.appointment_date BETWEEN '$from_date' AND '$to_date'
                GROUP BY dep.id
                ORDER BY appointment_count DESC";
        break;
        
    default:
        die('Invalid report type');
}

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Clean data for CSV
        foreach ($row as $key => $value) {
            if (is_null($value)) {
                $row[$key] = '';
            }
        }
        fputcsv($output, $row);
    }
}

fclose($output);
exit;
?>