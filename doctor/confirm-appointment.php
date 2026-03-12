<?php
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify appointment belongs to this doctor
$check_sql = "SELECT a.*, u.full_name as patient_name 
              FROM appointments a
              JOIN users u ON a.patient_id = u.id
              WHERE a.id = $appointment_id AND a.doctor_id = $doctor_id";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('appointments.php');
}

$appointment = mysqli_fetch_assoc($check_result);

// Update appointment status
$sql = "UPDATE appointments SET status = 'confirmed' WHERE id = $appointment_id";

if (mysqli_query($conn, $sql)) {
    // Create notification for patient
    $patient_id = $appointment['patient_id'];
    $title = "Appointment Confirmed";
    $message = "Your appointment with Dr. " . $_SESSION['user_name'] . " on " . 
               date('d M Y', strtotime($appointment['appointment_date'])) . " at " . 
               date('h:i A', strtotime($appointment['appointment_time'])) . " has been confirmed.";
    
    $notif_sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                  VALUES ($patient_id, '$title', '$message', 'appointment', NOW())";
    mysqli_query($conn, $notif_sql);
    
    // Log activity
    logActivity($doctor_id, "Confirmed appointment #$appointment_id for patient: " . $appointment['patient_name']);
    
    $_SESSION['success'] = 'Appointment confirmed successfully';
} else {
    $_SESSION['error'] = 'Failed to confirm appointment';
}

redirect('view-appointment.php?id=' . $appointment_id);
?>