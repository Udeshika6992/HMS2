<?php
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

$patient_id = $_SESSION['user_id'];
$alert_id = isset($_POST['alert_id']) ? (int)$_POST['alert_id'] : 0;

if (!$alert_id) {
    echo json_encode(['success' => false, 'error' => 'No alert ID provided']);
    exit;
}

// Verify alert belongs to patient
$check_sql = "SELECT id FROM health_alerts WHERE id = $alert_id AND patient_id = $patient_id";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) == 0) {
    echo json_encode(['success' => false, 'error' => 'Alert not found']);
    exit;
}

// Dismiss the alert
$sql = "UPDATE health_alerts SET is_dismissed = 1, is_read = 1 WHERE id = $alert_id";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
}
?>