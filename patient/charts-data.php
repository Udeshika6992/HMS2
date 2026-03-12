<?php
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

$patient_id = $_SESSION['user_id'];
$metric = isset($_GET['metric']) ? $_GET['metric'] : 'weight';
$days = isset($_GET['days']) ? (int)$_GET['days'] : 30;

$start_date = date('Y-m-d', strtotime("-$days days"));
$end_date = date('Y-m-d');

$sql = "SELECT recorded_date, $metric as value 
        FROM patient_progress 
        WHERE patient_id = $patient_id 
        AND recorded_date BETWEEN '$start_date' AND '$end_date'
        AND $metric IS NOT NULL
        ORDER BY recorded_date ASC";

$result = mysqli_query($conn, $sql);

$data = [
    'labels' => [],
    'values' => []
];

while ($row = mysqli_fetch_assoc($result)) {
    $data['labels'][] = date('d M', strtotime($row['recorded_date']));
    $data['values'][] = (float)$row['value'];
}

// Calculate statistics
if (!empty($data['values'])) {
    $data['stats'] = [
        'min' => min($data['values']),
        'max' => max($data['values']),
        'avg' => round(array_sum($data['values']) / count($data['values']), 1),
        'change' => round(end($data['values']) - $data['values'][0], 1)
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
?>