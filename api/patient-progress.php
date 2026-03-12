<?php
// API endpoint for doctors to fetch patient progress
require_once '../functions.php';

if (!isDoctor()) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

$patient_id = $_GET['patient_id'] ?? 0;
$days = $_GET['days'] ?? 30;

$sql = "SELECT * FROM patient_progress 
        WHERE patient_id = $patient_id 
        ORDER BY recorded_date DESC 
        LIMIT $days";
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'data' => $data,
    'count' => count($data)
]);
?>