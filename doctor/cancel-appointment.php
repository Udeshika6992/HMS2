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

// Get cancellation reason from POST if available
$reason = isset($_POST['reason']) ? sanitize($_POST['reason']) : 'No reason provided';

// Update appointment status
$sql = "UPDATE appointments SET status = 'cancelled', notes = CONCAT(IFNULL(notes, ''), '\n\nCancelled: ', '$reason') WHERE id = $appointment_id";

if (mysqli_query($conn, $sql)) {
    // Create notification for patient
    $patient_id = $appointment['patient_id'];
    $title = "Appointment Cancelled";
    $message = "Your appointment with Dr. " . $_SESSION['user_name'] . " on " . 
               date('d M Y', strtotime($appointment['appointment_date'])) . " at " . 
               date('h:i A', strtotime($appointment['appointment_time'])) . " has been cancelled.\nReason: $reason";
    
    $notif_sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                  VALUES ($patient_id, '$title', '$message', 'appointment', NOW())";
    mysqli_query($conn, $notif_sql);
    
    // Log activity
    logActivity($doctor_id, "Cancelled appointment #$appointment_id for patient: " . $appointment['patient_name'] . " - Reason: $reason");
    
    $_SESSION['success'] = 'Appointment cancelled successfully';
} else {
    $_SESSION['error'] = 'Failed to cancel appointment';
}

redirect('appointments.php');
?>