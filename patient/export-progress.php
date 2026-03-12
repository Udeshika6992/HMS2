<?php
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    die('Access denied');
}

$patient_id = $_SESSION['user_id'];
$format = isset($_GET['format']) ? $_GET['format'] : 'csv';
$period = isset($_GET['period']) ? $_GET['period'] : '30';

// Get date range
$start_date = $period == 'all' ? '1900-01-01' : date('Y-m-d', strtotime("-$period days"));
$end_date = date('Y-m-d');

// Get patient info
$patient_sql = "SELECT u.full_name, u.email, p.date_of_birth, p.blood_group
                FROM users u
                LEFT JOIN patients p ON u.id = p.user_id
                WHERE u.id = $patient_id";
$patient_result = mysqli_query($conn, $patient_sql);
$patient = mysqli_fetch_assoc($patient_result);

// Get progress data
$data_sql = "SELECT * FROM patient_progress 
             WHERE patient_id = $patient_id 
             AND recorded_date BETWEEN '$start_date' AND '$end_date'
             ORDER BY recorded_date ASC";
$data_result = mysqli_query($conn, $data_sql);

if ($format == 'csv') {
    // Export as CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="health_progress_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Add UTF-8 BOM for Excel compatibility
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Add headers
    fputcsv($output, [
        'Date',
        'Blood Pressure (Systolic)',
        'Blood Pressure (Diastolic)',
        'Heart Rate',
        'Weight (kg)',
        'Temperature (°F)',
        'Blood Sugar (mg/dL)',
        'Oxygen Saturation (%)',
        'Exercise (minutes)',
        'Sleep (hours)',
        'Water Intake (ml)',
        'Steps',
        'Mood (1-5)',
        'Notes'
    ]);
    
    // Add data rows
    while ($row = mysqli_fetch_assoc($data_result)) {
        fputcsv($output, [
            $row['recorded_date'],
            $row['blood_pressure_systolic'] ?? '',
            $row['blood_pressure_diastolic'] ?? '',
            $row['heart_rate'] ?? '',
            $row['weight'] ?? '',
            $row['temperature'] ?? '',
            $row['blood_sugar'] ?? '',
            $row['oxygen_saturation'] ?? '',
            $row['exercise_minutes'] ?? '',
            $row['sleep_hours'] ?? '',
            $row['water_intake'] ?? '',
            $row['steps'] ?? '',
            $row['mood'] ?? '',
            $row['notes'] ?? ''
        ]);
    }
    
    fclose($output);
    
} elseif ($format == 'pdf') {
    // For PDF, we'll generate HTML and use dompdf or similar
    // This is a simplified version - in production, use a PDF library
    
    header('Content-Type: text/html');
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Health Progress Report</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 30px; }
            h1 { color: #10b981; border-bottom: 2px solid #10b981; padding-bottom: 10px; }
            h2 { color: #1f2937; margin-top: 30px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th { background: #10b981; color: white; padding: 10px; text-align: left; }
            td { padding: 8px; border-bottom: 1px solid #e9ecef; }
            .header { display: flex; justify-content: space-between; margin-bottom: 20px; }
            .patient-info { background: #f8f9fa; padding: 15px; border-radius: 8px; }
            .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin: 20px 0; }
            .summary-item { background: #f8f9fa; padding: 15px; border-radius: 8px; text-align: center; }
            .summary-item .label { color: #6c757d; font-size: 0.85rem; }
            .summary-item .value { font-size: 1.3rem; font-weight: bold; color: #1f2937; }
            @media print { .no-print { display: none; } }
        </style>
    </head>
    <body>
        <div class="no-print" style="text-align: right; margin-bottom: 20px;">
            <button onclick="window.print()">Print</button>
            <button onclick="window.close()">Close</button>
        </div>
        
        <h1>Delthota Divisional Hospital</h1>
        <h2>Patient Health Progress Report</h2>
        
        <div class="header">
            <div>
                <p><strong>Patient:</strong> <?php echo $patient['full_name']; ?></p>
                <p><strong>Email:</strong> <?php echo $patient['email']; ?></p>
            </div>
            <div>
                <p><strong>Report Period:</strong> <?php echo date('d M Y', strtotime($start_date)); ?> - <?php echo date('d M Y', strtotime($end_date)); ?></p>
                <p><strong>Generated:</strong> <?php echo date('d M Y H:i'); ?></p>
            </div>
        </div>
        
        <div class="patient-info">
            <p><strong>Date of Birth:</strong> <?php echo $patient['date_of_birth'] ? date('d M Y', strtotime($patient['date_of_birth'])) : 'N/A'; ?></p>
            <p><strong>Blood Group:</strong> <?php echo $patient['blood_group'] ?? 'N/A'; ?></p>
        </div>
        
        <?php
        // Calculate summary statistics
        mysqli_data_seek($data_result, 0);
        $weights = [];
        $bp_systolic = [];
        $heart_rates = [];
        $count = 0;
        
        while ($row = mysqli_fetch_assoc($data_result)) {
            $count++;
            if ($row['weight']) $weights[] = $row['weight'];
            if ($row['blood_pressure_systolic']) $bp_systolic[] = $row['blood_pressure_systolic'];
            if ($row['heart_rate']) $heart_rates[] = $row['heart_rate'];
        }
        ?>
        
        <div class="summary">
            <div class="summary-item">
                <div class="label">Total Readings</div>
                <div class="value"><?php echo $count; ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Avg Weight</div>
                <div class="value"><?php echo !empty($weights) ? round(array_sum($weights) / count($weights), 1) . ' kg' : 'N/A'; ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Avg BP</div>
                <div class="value"><?php echo !empty($bp_systolic) ? round(array_sum($bp_systolic) / count($bp_systolic)) . ' mmHg' : 'N/A'; ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Avg Heart Rate</div>
                <div class="value"><?php echo !empty($heart_rates) ? round(array_sum($heart_rates) / count($heart_rates)) . ' bpm' : 'N/A'; ?></div>
            </div>
        </div>
        
        <h3>Detailed Readings</h3>
        
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>BP</th>
                    <th>Heart Rate</th>
                    <th>Weight</th>
                    <th>Blood Sugar</th>
                    <th>O2 Sat</th>
                    <th>Exercise</th>
                    <th>Sleep</th>
                </tr>
            </thead>
            <tbody>
                <?php
                mysqli_data_seek($data_result, 0);
                while ($row = mysqli_fetch_assoc($data_result)): 
                ?>
                <tr>
                    <td><?php echo date('d M Y', strtotime($row['recorded_date'])); ?></td>
                    <td>
                        <?php if ($row['blood_pressure_systolic'] && $row['blood_pressure_diastolic']): ?>
                            <?php echo $row['blood_pressure_systolic']; ?>/<?php echo $row['blood_pressure_diastolic']; ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo $row['heart_rate'] ?? '-'; ?></td>
                    <td><?php echo $row['weight'] ? $row['weight'] . ' kg' : '-'; ?></td>
                    <td><?php echo $row['blood_sugar'] ?? '-'; ?></td>
                    <td><?php echo $row['oxygen_saturation'] ?? '-'; ?>%</td>
                    <td><?php echo $row['exercise_minutes'] ?? '-'; ?> min</td>
                    <td><?php echo $row['sleep_hours'] ?? '-'; ?> hrs</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <p style="margin-top: 30px; text-align: center; color: #6c757d; font-size: 0.85rem;">
            This report was generated automatically. For any questions, please contact your healthcare provider.
        </p>
    </body>
    </html>
    <?php
}
?>