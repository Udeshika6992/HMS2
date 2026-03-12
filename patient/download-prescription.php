<?php
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$prescription_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get prescription details
$sql = "SELECT p.*, 
               u.full_name as doctor_name,
               d.specialization,
               d.qualification,
               pat.full_name as patient_name,
               pat.email as patient_email,
               p2.date_of_birth,
               p2.blood_group,
               TIMESTAMPDIFF(YEAR, p2.date_of_birth, CURDATE()) as patient_age
        FROM prescriptions p
        JOIN users u ON p.doctor_id = u.id
        LEFT JOIN doctors d ON u.id = d.user_id
        JOIN users pat ON p.patient_id = pat.id
        LEFT JOIN patients p2 ON pat.id = p2.user_id
        WHERE p.id = $prescription_id AND p.patient_id = $patient_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Prescription not found';
    redirect('prescriptions.php');
}

$prescription = mysqli_fetch_assoc($result);

// Get prescription items
$items_sql = "SELECT * FROM prescription_items WHERE prescription_id = $prescription_id";
$items_result = mysqli_query($conn, $items_sql);

// Set headers for file download
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="prescription_' . $prescription_id . '_' . date('Y-m-d', strtotime($prescription['prescribed_date'])) . '.txt"');

// Create content
$content = "========================================\n";
$content .= "       DELTHOTA DIVISIONAL HOSPITAL      \n";
$content .= "========================================\n\n";
$content .= "Delthota Road, Delthota, Sri Lanka\n";
$content .= "Tel: +94 81 123 4567 | Emergency: 1990\n\n";
$content .= "========================================\n";
$content .= "            PRESCRIPTION                 \n";
$content .= "========================================\n\n";
$content .= "Prescription #: " . str_pad($prescription['id'], 6, '0', STR_PAD_LEFT) . "\n";
$content .= "Date: " . date('l, d F Y', strtotime($prescription['prescribed_date'])) . "\n";
if ($prescription['valid_until']) {
    $content .= "Valid Until: " . date('l, d F Y', strtotime($prescription['valid_until'])) . "\n";
}
$content .= "\n";

$content .= "PATIENT INFORMATION:\n";
$content .= "--------------------\n";
$content .= "Name: " . $prescription['patient_name'] . "\n";
$content .= "Age: " . ($prescription['patient_age'] ?? 'N/A') . " years\n";
$content .= "Blood Group: " . ($prescription['blood_group'] ?? 'N/A') . "\n";
$content .= "Email: " . $prescription['patient_email'] . "\n\n";

$content .= "DOCTOR INFORMATION:\n";
$content .= "--------------------\n";
$content .= "Doctor: Dr. " . $prescription['doctor_name'] . "\n";
$content .= "Specialization: " . ($prescription['specialization'] ?? 'General') . "\n";
$content .= "Qualification: " . ($prescription['qualification'] ?? 'MBBS') . "\n\n";

if ($prescription['diagnosis']) {
    $content .= "DIAGNOSIS:\n";
    $content .= "----------\n";
    $content .= $prescription['diagnosis'] . "\n\n";
}

$content .= "PRESCRIBED MEDICINES:\n";
$content .= "---------------------\n";

$count = 1;
while ($item = mysqli_fetch_assoc($items_result)) {
    $content .= $count++ . ". " . $item['medicine_name'] . "\n";
    $content .= "   Dosage: " . ($item['dosage'] ?? 'N/A') . "\n";
    $content .= "   Frequency: " . ($item['frequency'] ?? 'N/A') . "\n";
    $content .= "   Duration: " . ($item['duration'] ?? 'N/A') . "\n";
    if ($item['instructions']) {
        $content .= "   Instructions: " . $item['instructions'] . "\n";
    }
    $content .= "\n";
}

if ($prescription['notes']) {
    $content .= "ADDITIONAL NOTES:\n";
    $content .= "-----------------\n";
    $content .= $prescription['notes'] . "\n\n";
}

$content .= "========================================\n";
$content .= "This is a computer generated prescription.\n";
$content .= "Valid only with doctor's signature.\n";
$content .= "========================================\n";

echo $content;
exit;
?>