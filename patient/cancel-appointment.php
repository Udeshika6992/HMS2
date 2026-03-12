<?php
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify appointment belongs to this patient
$check_sql = "SELECT a.*, u.full_name as doctor_name 
              FROM appointments a
              JOIN users u ON a.doctor_id = u.id
              WHERE a.id = $appointment_id AND a.patient_id = $patient_id";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('my-appointments.php');
}

$appointment = mysqli_fetch_assoc($check_result);

// Check if appointment can be cancelled (at least 2 hours before)
$appointment_time = strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time']);
if ($appointment_time - time() < 7200) { // 2 hours in seconds
    $_SESSION['error'] = 'Appointments can only be cancelled at least 2 hours before the scheduled time';
    redirect('my-appointments.php');
}

// Update appointment status
$sql = "UPDATE appointments SET status = 'cancelled' WHERE id = $appointment_id";

if (mysqli_query($conn, $sql)) {
    // Notify doctor
    $title = "Appointment Cancelled";
    $message = "An appointment on " . date('d M Y', strtotime($appointment['appointment_date'])) . " at " . 
               date('h:i A', strtotime($appointment['appointment_time'])) . " has been cancelled by the patient.";
    $notif_sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                  VALUES ({$appointment['doctor_id']}, '$title', '$message', 'appointment', NOW())";
    mysqli_query($conn, $notif_sql);
    
    logActivity($patient_id, "Cancelled appointment #$appointment_id");
    $_SESSION['success'] = 'Appointment cancelled successfully';
} else {
    $_SESSION['error'] = 'Failed to cancel appointment';
}

redirect('my-appointments.php');
?>