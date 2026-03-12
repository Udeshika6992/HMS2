<?php
$page_title = 'Progress Reports';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get available report periods
$periods = [
    '7' => 'Last 7 Days',
    '30' => 'Last 30 Days',
    '90' => 'Last 3 Months',
    '180' => 'Last 6 Months',
    '365' => 'Last Year',
    'all' => 'All Time'
];

$selected_period = isset($_GET['period']) ? $_GET['period'] : '30';
$start_date = $selected_period == 'all' ? '1900-01-01' : date('Y-m-d', strtotime("-$selected_period days"));
$end_date = date('Y-m-d');

// Get progress data for report
$sql = "SELECT * FROM patient_progress 
        WHERE patient_id = $patient_id 
        AND recorded_date BETWEEN '$start_date' AND '$end_date'
        ORDER BY recorded_date ASC";
$result = mysqli_query($conn, $sql);

// Calculate statistics
$readings = [];
$bp_readings = [];
$weights = [];
$heart_rates = [];

while ($row = mysqli_fetch_assoc($result)) {
    $readings[] = $row;
    if ($row['blood_pressure_systolic']) $bp_readings[] = $row['blood_pressure_systolic'];
    if ($row['weight']) $weights[] = $row['weight'];
    if ($row['heart_rate']) $heart_rates[] = $row['heart_rate'];
}

$stats = [
    'total_readings' => count($readings),
    'avg_bp' => !empty($bp_readings) ? round(array_sum($bp_readings) / count($bp_readings)) : 0,
    'avg_weight' => !empty($weights) ? round(array_sum($weights) / count($weights), 1) : 0,
    'avg_heart_rate' => !empty($heart_rates) ? round(array_sum($heart_rates) / count($heart_rates)) : 0,
    'min_weight' => !empty($weights) ? min($weights) : 0,
    'max_weight' => !empty($weights) ? max($weights) : 0,
    'weight_change' => !empty($weights) ? round(end($weights) - $weights[0], 1) : 0
];

// Get symptoms in period
$symptoms_sql = "SELECT COUNT(*) as count, severity 
                 FROM symptom_tracker 
                 WHERE patient_id = $patient_id 
                 AND recorded_date BETWEEN '$start_date' AND '$end_date'
                 GROUP BY severity";
$symptoms_result = mysqli_query($conn, $symptoms_sql);
$symptoms = [];
while ($row = mysqli_fetch_assoc($symptoms_result)) {
    $symptoms[$row['severity']] = $row['count'];
}

// Get medication adherence
$med_sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN taken = 1 THEN 1 ELSE 0 END) as taken
            FROM medication_tracker
            WHERE patient_id = $patient_id 
            AND recorded_date BETWEEN '$start_date' AND '$end_date'";
$med_result = mysqli_query($conn, $med_sql);
$med_stats = mysqli_fetch_assoc($med_result);
$adherence = $med_stats['total'] > 0 ? round(($med_stats['taken'] / $med_stats['total']) * 100) : 0;
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.reports-page {
    padding: 20px;
}

.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 5px solid #3b82f6;
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1f2937;
}

.page-title i {
    color: #3b82f6;
    margin-right: 12px;
}

.period-selector {
    display: flex;
    gap: 10px;
}

.period-btn {
    padding: 8px 16px;
    border: 2px solid #e9ecef;
    border-radius: 30px;
    background: white;
    color: #6c757d;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.period-btn:hover {
    border-color: #3b82f6;
    color: #3b82f6;
}

.period-btn.active {
    background: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

.report-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.summary-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 4px solid;
}

.summary-card.blue { border-left-color: #3b82f6; }
.summary-card.green { border-left-color: #10b981; }
.summary-card.purple { border-left-color: #8b5cf6; }
.summary-card.orange { border-left-color: #f59e0b; }

.summary-label {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 8px;
}

.summary-value {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1.2;
    margin-bottom: 5px;
}

.summary-trend {
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 4px;
}

.trend-up { color: #ef4444; }
.trend-down { color: #10b981; }

.report-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.chart-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
}

.chart-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chart-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.chart-header h5 i {
    color: #3b82f6;
    margin-right: 8px;
}

.chart-body {
    padding: 20px;
    height: 300px;
}

.stats-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
}

.stats-list {
    padding: 20px;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #e9ecef;
}

.stat-row:last-child {
    border-bottom: none;
}

.stat-name {
    color: #6c757d;
}

.stat-value {
    font-weight: 600;
    color: #1f2937;
}

.data-table {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 30px;
}

.table-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.table-header h5 i {
    color: #3b82f6;
    margin-right: 8px;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-size: 0.85rem;
    font-weight: 600;
    color: #495057;
}

td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    font-size: 0.9rem;
}

tr:last-child td {
    border-bottom: none;
}

.export-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 20px;
}

.btn-export {
    padding: 12px 25px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    background: white;
    color: #495057;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.btn-export:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.btn-export.pdf:hover { background: #ef4444; border-color: #ef4444; }
.btn-export.csv:hover { background: #10b981; border-color: #10b981; }
.btn-export.print:hover { background: #f59e0b; border-color: #f59e0b; }

@media (max-width: 992px) {
    .report-summary {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .report-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .period-selector {
        flex-wrap: wrap;
    }
    
    .export-actions {
        flex-wrap: wrap;
    }
}
</style>

<div class="reports-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-file-alt"></i>
            Progress Reports
        </h1>
        <div class="period-selector">
            <?php foreach ($periods as $days => $label): ?>
                <a href="?period=<?php echo $days; ?>" class="period-btn <?php echo $selected_period == $days ? 'active' : ''; ?>">
                    <?php echo $label; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($stats['total_readings'] > 0): ?>
        <!-- Summary Cards -->
        <div class="report-summary">
            <div class="summary-card blue">
                <div class="summary-label">Total Readings</div>
                <div class="summary-value"><?php echo $stats['total_readings']; ?></div>
            </div>

            <div class="summary-card green">
                <div class="summary-label">Avg. Weight</div>
                <div class="summary-value"><?php echo $stats['avg_weight']; ?> kg</div>
                <?php if ($stats['weight_change'] != 0): ?>
                    <div class="summary-trend <?php echo $stats['weight_change'] > 0 ? 'trend-up' : 'trend-down'; ?>">
                        <i class="fas fa-arrow-<?php echo $stats['weight_change'] > 0 ? 'up' : 'down'; ?>"></i>
                        <?php echo abs($stats['weight_change']); ?> kg change
                    </div>
                <?php endif; ?>
            </div>

            <div class="summary-card purple">
                <div class="summary-label">Avg. Blood Pressure</div>
                <div class="summary-value"><?php echo $stats['avg_bp']; ?> mmHg</div>
            </div>

            <div class="summary-card orange">
                <div class="summary-label">Avg. Heart Rate</div>
                <div class="summary-value"><?php echo $stats['avg_heart_rate']; ?> bpm</div>
            </div>
        </div>

        <!-- Detailed Stats -->
        <div class="report-grid">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-line"></i> Weight Trend</h5>
                </div>
                <div class="chart-body">
                    <canvas id="weightChart"></canvas>
                </div>
            </div>

            <div class="stats-card">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-pie"></i> Health Summary</h5>
                </div>
                <div class="stats-list">
                    <div class="stat-row">
                        <span class="stat-name">Min Weight</span>
                        <span class="stat-value"><?php echo $stats['min_weight']; ?> kg</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-name">Max Weight</span>
                        <span class="stat-value"><?php echo $stats['max_weight']; ?> kg</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-name">Weight Change</span>
                        <span class="stat-value <?php echo $stats['weight_change'] > 0 ? 'text-danger' : 'text-success'; ?>">
                            <?php echo $stats['weight_change'] > 0 ? '+' : ''; ?><?php echo $stats['weight_change']; ?> kg
                        </span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-name">Symptoms Reported</span>
                        <span class="stat-value">
                            <?php echo array_sum($symptoms); ?> 
                            (M: <?php echo $symptoms['mild'] ?? 0; ?>, 
                             Md: <?php echo $symptoms['moderate'] ?? 0; ?>, 
                             S: <?php echo $symptoms['severe'] ?? 0; ?>)
                        </span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-name">Medication Adherence</span>
                        <span class="stat-value"><?php echo $adherence; ?>%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="data-table">
            <div class="table-header">
                <h5><i class="fas fa-table"></i> Detailed Readings</h5>
                <span><?php echo count($readings); ?> records found</span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Blood Pressure</th>
                            <th>Heart Rate</th>
                            <th>Weight</th>
                            <th>Blood Sugar</th>
                            <th>O2 Sat</th>
                            <th>Mood</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($readings as $reading): ?>
                            <tr>
                                <td><?php echo date('d M Y', strtotime($reading['recorded_date'])); ?></td>
                                <td>
                                    <?php if ($reading['blood_pressure_systolic'] && $reading['blood_pressure_diastolic']): ?>
                                        <?php echo $reading['blood_pressure_systolic']; ?>/<?php echo $reading['blood_pressure_diastolic']; ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $reading['heart_rate'] ?? '-'; ?> bpm</td>
                                <td><?php echo $reading['weight'] ? $reading['weight'] . ' kg' : '-'; ?></td>
                                <td><?php echo $reading['blood_sugar'] ?? '-'; ?> mg/dL</td>
                                <td><?php echo $reading['oxygen_saturation'] ?? '-'; ?>%</td>
                                <td>
                                    <?php if ($reading['mood']): ?>
                                        <?php 
                                        $mood_icons = ['😞', '😕', '😐', '🙂', '😊'];
                                        echo str_repeat($mood_icons[$reading['mood']-1], 1);
                                        ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Export Actions -->
        <div class="export-actions">
            <a href="export-progress.php?format=pdf&period=<?php echo $selected_period; ?>" class="btn-export pdf">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
            <a href="export-progress.php?format=csv&period=<?php echo $selected_period; ?>" class="btn-export csv">
                <i class="fas fa-file-csv"></i> Download CSV
            </a>
            <a href="#" onclick="window.print()" class="btn-export print">
                <i class="fas fa-print"></i> Print Report
            </a>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            No health data found for the selected period. <a href="log-progress.php" class="alert-link">Log your first reading</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($readings)): 
    $chart_labels = [];
    $chart_weights = [];
    foreach ($readings as $r) {
        $chart_labels[] = date('d M', strtotime($r['recorded_date']));
        $chart_weights[] = $r['weight'];
    }
?>
    new Chart(document.getElementById('weightChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Weight (kg)',
                data: <?php echo json_encode($chart_weights); ?>,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });
<?php endif; ?>
</script>

<?php include '../includes/patient-footer.php'; ?>