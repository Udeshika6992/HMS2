<?php
$page_title = 'Compare Progress';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get periods to compare
$period1_start = isset($_GET['period1_start']) ? $_GET['period1_start'] : date('Y-m-d', strtotime('-60 days'));
$period1_end = isset($_GET['period1_end']) ? $_GET['period1_end'] : date('Y-m-d', strtotime('-31 days'));
$period2_start = isset($_GET['period2_start']) ? $_GET['period2_start'] : date('Y-m-d', strtotime('-30 days'));
$period2_end = isset($_GET['period2_end']) ? $_GET['period2_end'] : date('Y-m-d');

// Get data for period 1
$sql1 = "SELECT * FROM patient_progress 
         WHERE patient_id = $patient_id 
         AND recorded_date BETWEEN '$period1_start' AND '$period1_end'
         ORDER BY recorded_date ASC";
$result1 = mysqli_query($conn, $sql1);

// Get data for period 2
$sql2 = "SELECT * FROM patient_progress 
         WHERE patient_id = $patient_id 
         AND recorded_date BETWEEN '$period2_start' AND '$period2_end'
         ORDER BY recorded_date ASC";
$result2 = mysqli_query($conn, $sql2);

// Calculate statistics for period 1
$stats1 = calculatePeriodStats($result1);
// Calculate statistics for period 2
$stats2 = calculatePeriodStats($result2);

function calculatePeriodStats($result) {
    $stats = [
        'count' => 0,
        'avg_weight' => 0,
        'avg_bp_systolic' => 0,
        'avg_bp_diastolic' => 0,
        'avg_heart_rate' => 0,
        'avg_blood_sugar' => 0,
        'weights' => [],
        'bp_systolic' => []
    ];
    
    $weights = [];
    $bp_systolic = [];
    $heart_rates = [];
    $blood_sugar = [];
    
    mysqli_data_seek($result, 0);
    while ($row = mysqli_fetch_assoc($result)) {
        $stats['count']++;
        
        if ($row['weight']) {
            $weights[] = $row['weight'];
            $stats['weights'][] = $row['weight'];
        }
        if ($row['blood_pressure_systolic']) {
            $bp_systolic[] = $row['blood_pressure_systolic'];
            $stats['bp_systolic'][] = $row['blood_pressure_systolic'];
        }
        if ($row['heart_rate']) $heart_rates[] = $row['heart_rate'];
        if ($row['blood_sugar']) $blood_sugar[] = $row['blood_sugar'];
    }
    
    $stats['avg_weight'] = !empty($weights) ? round(array_sum($weights) / count($weights), 1) : 0;
    $stats['avg_bp_systolic'] = !empty($bp_systolic) ? round(array_sum($bp_systolic) / count($bp_systolic)) : 0;
    $stats['avg_heart_rate'] = !empty($heart_rates) ? round(array_sum($heart_rates) / count($heart_rates)) : 0;
    $stats['avg_blood_sugar'] = !empty($blood_sugar) ? round(array_sum($blood_sugar) / count($blood_sugar)) : 0;
    
    if (!empty($weights)) {
        $stats['min_weight'] = min($weights);
        $stats['max_weight'] = max($weights);
        $stats['weight_change'] = end($weights) - $weights[0];
    }
    
    return $stats;
}

// Calculate differences
$diff = [
    'count' => $stats2['count'] - $stats1['count'],
    'avg_weight' => round($stats2['avg_weight'] - $stats1['avg_weight'], 1),
    'avg_bp' => $stats2['avg_bp_systolic'] - $stats1['avg_bp_systolic'],
    'avg_heart_rate' => $stats2['avg_heart_rate'] - $stats1['avg_heart_rate'],
    'avg_blood_sugar' => $stats2['avg_blood_sugar'] - $stats1['avg_blood_sugar']
];
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.compare-page {
    padding: 20px;
}

.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 5px solid #8b5cf6;
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1f2937;
}

.page-title i {
    color: #8b5cf6;
    margin-right: 12px;
}

.period-form {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    align-items: flex-end;
}

.form-group {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #4b5563;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
}

.btn-compare {
    padding: 10px 20px;
    background: #8b5cf6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    height: 42px;
}

.btn-compare:hover {
    background: #7c3aed;
}

.comparison-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.period-badge {
    background: #f8f9fa;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 0.9rem;
}

.period-badge.primary {
    background: #8b5cf6;
    color: white;
}

.comparison-table {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    overflow: hidden;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-size: 0.9rem;
    font-weight: 600;
    color: #495057;
}

td {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
}

.metric-name {
    font-weight: 500;
    color: #1f2937;
}

.period-value {
    font-weight: 600;
    color: #1f2937;
}

.diff-value {
    font-weight: 600;
}

.diff-positive {
    color: #10b981;
}

.diff-negative {
    color: #ef4444;
}

.chart-container {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-top: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
}

.chart-box {
    height: 300px;
    margin-bottom: 30px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .comparison-header {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }
}
</style>

<div class="compare-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-bar"></i>
            Compare Progress Periods
        </h1>
    </div>

    <!-- Period Selection Form -->
    <div class="period-form">
        <form method="GET" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>Period 1 Start</label>
                    <input type="date" name="period1_start" class="form-control" value="<?php echo $period1_start; ?>" required>
                </div>
                <div class="form-group">
                    <label>Period 1 End</label>
                    <input type="date" name="period1_end" class="form-control" value="<?php echo $period1_end; ?>" required>
                </div>
                <div class="form-group">
                    <label>Period 2 Start</label>
                    <input type="date" name="period2_start" class="form-control" value="<?php echo $period2_start; ?>" required>
                </div>
                <div class="form-group">
                    <label>Period 2 End</label>
                    <input type="date" name="period2_end" class="form-control" value="<?php echo $period2_end; ?>" required>
                </div>
                <button type="submit" class="btn-compare">Compare</button>
            </div>
        </form>
    </div>

    <!-- Comparison Results -->
    <?php if ($stats1['count'] > 0 || $stats2['count'] > 0): ?>
        <div class="comparison-header">
            <h3>Comparison Results</h3>
            <div>
                <span class="period-badge">Period 1: <?php echo date('d M Y', strtotime($period1_start)); ?> - <?php echo date('d M Y', strtotime($period1_end)); ?></span>
                <span class="period-badge primary">Period 2: <?php echo date('d M Y', strtotime($period2_start)); ?> - <?php echo date('d M Y', strtotime($period2_end)); ?></span>
            </div>
        </div>

        <div class="comparison-table">
            <table>
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Period 1</th>
                        <th>Period 2</th>
                        <th>Change</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="metric-name">Number of Readings</td>
                        <td class="period-value"><?php echo $stats1['count']; ?></td>
                        <td class="period-value"><?php echo $stats2['count']; ?></td>
                        <td class="diff-value <?php echo $diff['count'] > 0 ? 'diff-positive' : ($diff['count'] < 0 ? 'diff-negative' : ''); ?>">
                            <?php echo $diff['count'] > 0 ? '+' . $diff['count'] : $diff['count']; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="metric-name">Average Weight (kg)</td>
                        <td class="period-value"><?php echo $stats1['avg_weight']; ?></td>
                        <td class="period-value"><?php echo $stats2['avg_weight']; ?></td>
                        <td class="diff-value <?php echo $diff['avg_weight'] < 0 ? 'diff-positive' : ($diff['avg_weight'] > 0 ? 'diff-negative' : ''); ?>">
                            <?php echo $diff['avg_weight'] > 0 ? '+' . $diff['avg_weight'] : $diff['avg_weight']; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="metric-name">Average BP Systolic (mmHg)</td>
                        <td class="period-value"><?php echo $stats1['avg_bp_systolic']; ?></td>
                        <td class="period-value"><?php echo $stats2['avg_bp_systolic']; ?></td>
                        <td class="diff-value <?php echo $diff['avg_bp'] < 0 ? 'diff-positive' : ($diff['avg_bp'] > 0 ? 'diff-negative' : ''); ?>">
                            <?php echo $diff['avg_bp'] > 0 ? '+' . $diff['avg_bp'] : $diff['avg_bp']; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="metric-name">Average Heart Rate (bpm)</td>
                        <td class="period-value"><?php echo $stats1['avg_heart_rate']; ?></td>
                        <td class="period-value"><?php echo $stats2['avg_heart_rate']; ?></td>
                        <td class="diff-value <?php echo $diff['avg_heart_rate'] < 0 ? 'diff-positive' : ($diff['avg_heart_rate'] > 0 ? 'diff-negative' : ''); ?>">
                            <?php echo $diff['avg_heart_rate'] > 0 ? '+' . $diff['avg_heart_rate'] : $diff['avg_heart_rate']; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="metric-name">Average Blood Sugar (mg/dL)</td>
                        <td class="period-value"><?php echo $stats1['avg_blood_sugar']; ?></td>
                        <td class="period-value"><?php echo $stats2['avg_blood_sugar']; ?></td>
                        <td class="diff-value <?php echo $diff['avg_blood_sugar'] < 0 ? 'diff-positive' : ($diff['avg_blood_sugar'] > 0 ? 'diff-negative' : ''); ?>">
                            <?php echo $diff['avg_blood_sugar'] > 0 ? '+' . $diff['avg_blood_sugar'] : $diff['avg_blood_sugar']; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Chart Comparison -->
        <?php if (!empty($stats1['weights']) && !empty($stats2['weights'])): ?>
        <div class="chart-container">
            <h4>Weight Comparison</h4>
            <div class="chart-box">
                <canvas id="weightCompareChart"></canvas>
            </div>
            
            <h4>Blood Pressure Comparison</h4>
            <div class="chart-box">
                <canvas id="bpCompareChart"></canvas>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Weight Comparison Chart
            new Chart(document.getElementById('weightCompareChart'), {
                type: 'bar',
                data: {
                    labels: ['Period 1', 'Period 2'],
                    datasets: [{
                        label: 'Average Weight (kg)',
                        data: [<?php echo $stats1['avg_weight']; ?>, <?php echo $stats2['avg_weight']; ?>],
                        backgroundColor: ['#8b5cf6', '#10b981']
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

            // BP Comparison Chart
            new Chart(document.getElementById('bpCompareChart'), {
                type: 'bar',
                data: {
                    labels: ['Period 1', 'Period 2'],
                    datasets: [{
                        label: 'Average BP Systolic',
                        data: [<?php echo $stats1['avg_bp_systolic']; ?>, <?php echo $stats2['avg_bp_systolic']; ?>],
                        backgroundColor: ['#ef4444', '#ef4444']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        </script>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            No data found for the selected periods. Please select different dates.
        </div>
    <?php endif; ?>
</div>

