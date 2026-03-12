<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Set backup directory
$backup_dir = '../../backups/';
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0777, true);
}

$filename = 'medical_records_backup_' . date('Y-m-d_H-i-s') . '.sql';
$filepath = $backup_dir . $filename;

// Get all tables
$tables = ['medical_records', 'prescriptions', 'prescription_items', 'patient_progress'];

$output = "-- Medical Records Backup\n";
$output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$output .= "-- Database: hospital_db\n\n";

foreach ($tables as $table) {
    // Get create table syntax
    $create = mysqli_query($conn, "SHOW CREATE TABLE $table");
    $create_row = mysqli_fetch_assoc($create);
    $output .= "\n\n" . $create_row['Create Table'] . ";\n\n";
    
    // Get table data
    $result = mysqli_query($conn, "SELECT * FROM $table");
    $num_fields = mysqli_num_fields($result);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= "INSERT INTO $table VALUES(";
        $values = [];
        foreach ($row as $value) {
            $values[] = "'" . mysqli_real_escape_string($conn, $value) . "'";
        }
        $output .= implode(', ', $values);
        $output .= ");\n";
    }
}

// Save to file
if (file_put_contents($filepath, $output)) {
    logActivity($_SESSION['user_id'], "Created medical records backup: $filename");
    $_SESSION['success'] = 'Backup created successfully';
    
    // Provide download link
    $_SESSION['backup_file'] = $filename;
} else {
    $_SESSION['error'] = 'Failed to create backup';
}

redirect('index.php');
?>