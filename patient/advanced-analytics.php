<?php
$page_title = 'Advanced Health Analytics';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get date range
$range = isset($_GET['range']) ? (int)$_GET['range'] : 90;
$start_date = date('Y-m-d', strtotime("-$range days"));
$end_date = date('Y-m-d');

// Get patient details
$patient_sql = "SELECT u.*, p.blood_group, p.date_of_birth, p.gender,
                       TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age,
                       p.height
                FROM users u
                JOIN patients p ON u.id = p.user_id
                WHERE u.id = $patient_id";
$patient_result = mysqli_query($conn, $patient_sql);
$patient = mysqli_fetch_assoc($patient_result);

// ========== COMPREHENSIVE DATA COLLECTION ==========

// 1. ALL PROGRESS DATA
$progress_sql = "SELECT * FROM patient_progress 
                 WHERE patient_id = $patient_id 
                 AND recorded_date BETWEEN '$start_date' AND '$end_date'
                 ORDER BY recorded_date ASC";
$progress_result = mysqli_query($conn, $progress_sql);

$readings = [];
while ($row = mysqli_fetch_assoc($progress_result)) {
    $readings[] = $row;
}

// 2. SYMPTOM DATA
$symptom_sql = "SELECT * FROM symptom_tracker 
                 WHERE patient_id = $patient_id 
                 AND recorded_date BETWEEN '$start_date' AND '$end_date'
                 ORDER BY recorded_date ASC";
$symptom_result = mysqli_query($conn, $symptom_sql);

$symptoms = [];
while ($row = mysqli_fetch_assoc($symptom_result)) {
    $symptoms[] = $row;
}

// 3. MEDICATION ADHERENCE
$medication_sql = "SELECT * FROM medication_tracker 
                   WHERE patient_id = $patient_id 
                   AND recorded_date BETWEEN '$start_date' AND '$end_date'
                   ORDER BY recorded_date ASC";
$medication_result = mysqli_query($conn, $medication_sql);

$medications = [];
while ($row = mysqli_fetch_assoc($medication_result)) {
    $medications[] = $row;
}

// 4. GOALS DATA
$goals_sql = "SELECT * FROM health_goals 
              WHERE patient_id = $patient_id";
$goals_result = mysqli_query($conn, $goals_sql);
$goals = [];
while ($row = mysqli_fetch_assoc($goals_result)) {
    $goals[] = $row;
}

// ========== USE FUNCTIONS FROM FUNCTIONS.PHP ==========
$stats = calculateAdvancedStats($readings);
$predictive_data = predictFutureRisk($readings, $patient);
$correlations = findCorrelations($readings);
$seasonal_patterns = findSeasonalPatterns($readings);
$compliance_score = calculateComplianceScore($medications, $readings);
$health_score = calculateHealthScore($patient_id);

// ========== GENERATE INSIGHTS ==========
$insights = [];

// Add predictive insights
if (isset($predictive_data['predictions'])) {
    foreach ($predictive_data['predictions'] as $pred) {
        $insights[] = [
            'type' => 'warning',
            'icon' => 'fa-exclamation-triangle',
            'title' => "{$pred['probability']}% risk of {$pred['type']}",
            'description' => "Predicted within {$pred['timeframe']}. {$pred['action']}."
        ];
    }
}

// Add correlation insights
foreach ($correlations as $corr) {
    $insights[] = [
        'type' => 'info',
        'icon' => 'fa-link',
        'title' => ucfirst($corr['direction']) . " correlation found",
        'description' => "Strong correlation (" . round($corr['strength'], 2) . ") between {$corr['factor1']} and {$corr['factor2']}. {$corr['insight']}."
    ];
}

// Add seasonal insights
foreach ($seasonal_patterns as $pattern) {
    $insights[] = [
        'type' => 'info',
        'icon' => 'fa-calendar-alt',
        'title' => $pattern['pattern'],
        'description' => $pattern['description'] . ". {$pattern['recommendation']}."
    ];
}

// Add trend insights
if ($stats) {
    foreach ($stats as $metric => $data) {
        if (isset($data['trend']) && abs($data['trend']) > 0.5) {
            $direction = $data['trend'] > 0 ? 'increasing' : 'decreasing';
            $metric_name = str_replace('_', ' ', $metric);
            $insights[] = [
                'type' => $data['trend'] > 0 ? 'warning' : 'success',
                'icon' => $data['trend'] > 0 ? 'fa-arrow-up' : 'fa-arrow-down',
                'title' => ucfirst($metric_name) . " is {$direction}",
                'description' => "Trend: " . abs($data['trend']) . " units per reading. Volatility: {$data['volatility']}."
            ];
        }
    }
}

// ========== PREPARE CHART DATA ==========
$bp_labels = [];
$bp_actual = [];
$bp_predicted = [];
$weight_labels = [];
$weight_actual = [];
$weight_predicted = [];
$hr_labels = [];
$hr_values = [];
$sugar_labels = [];
$sugar_values = [];

if (!empty($readings)) {
    foreach ($readings as $r) {
        $date = date('d M', strtotime($r['recorded_date']));
        
        // BP data
        $bp_labels[] = $date;
        $bp_actual[] = isset($r['blood_pressure_systolic']) ? (float)$r['blood_pressure_systolic'] : null;
        
        // Weight data
        $weight_labels[] = $date;
        $weight_actual[] = isset($r['weight']) ? (float)$r['weight'] : null;
        
        // Heart Rate data
        $hr_labels[] = $date;
        $hr_values[] = isset($r['heart_rate']) ? (float)$r['heart_rate'] : null;
        
        // Blood Sugar data
        $sugar_labels[] = $date;
        $sugar_values[] = isset($r['blood_sugar']) ? (float)$r['blood_sugar'] : null;
    }
    
    // Add prediction points with future dates
    if (isset($predictive_data['risks']['bp']['predicted']) && !empty($bp_labels)) {
        $last_date = end($bp_labels);
        $future_date = date('d M', strtotime('+30 days', strtotime($last_date)));
        $bp_labels[] = $future_date;
        $bp_actual[] = null;
        $bp_predicted[] = (float)$predictive_data['risks']['bp']['predicted'];
    }
    
    if (isset($predictive_data['risks']['weight']['predicted']) && !empty($weight_labels)) {
        $last_date = end($weight_labels);
        $future_date = date('d M', strtotime('+90 days', strtotime($last_date)));
        $weight_labels[] = $future_date;
        $weight_actual[] = null;
        $weight_predicted[] = (float)$predictive_data['risks']['weight']['predicted'];
    }
}

// Check if data exists for charts
$has_bp_data = !empty(array_filter($bp_actual));
$has_weight_data = !empty(array_filter($weight_actual));
$has_hr_data = !empty(array_filter($hr_values));
$has_sugar_data = !empty(array_filter($sugar_values));

// Convert to JSON for JavaScript
$bp_labels_json = json_encode($bp_labels);
$bp_actual_json = json_encode($bp_actual);
$bp_predicted_json = json_encode($bp_predicted);
$weight_labels_json = json_encode($weight_labels);
$weight_actual_json = json_encode($weight_actual);
$weight_predicted_json = json_encode($weight_predicted);
$hr_labels_json = json_encode($hr_labels);
$hr_values_json = json_encode($hr_values);
$sugar_labels_json = json_encode($sugar_labels);
$sugar_values_json = json_encode($sugar_values);
?>
<?php include '../includes/patient-header.php'; ?>

<style>
:root {
    --primary: #10b981;
    --primary-dark: #059669;
    --primary-light: #34d399;
    --warning: #f59e0b;
    --danger: #ef4444;
    --info: #3b82f6;
    --success: #10b981;
    --dark: #1f2937;
    --light: #f8f9fa;
}

.analytics-page {
    padding: 20px;
}

/* Header */
.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 5px solid var(--primary);
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
}

.page-title i {
    color: var(--primary);
    margin-right: 12px;
}

.range-selector {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.range-btn {
    padding: 8px 16px;
    border: 2px solid #e9ecef;
    border-radius: 30px;
    background: white;
    color: #6c757d;
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.9rem;
}

.range-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.range-btn.active {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-pdf {
    background: #ef4444;
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.btn-pdf:hover {
    background: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
    color: white;
}

.btn-print {
    background: var(--info);
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.btn-print:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    color: white;
}

/* Health Score Card */
.health-score-card {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
    flex-wrap: wrap;
    gap: 20px;
}

.score-circle-large {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: 700;
    border: 4px solid white;
}

.score-details {
    flex: 1;
    min-width: 250px;
}

.score-details h2 {
    font-size: 1.8rem;
    margin-bottom: 5px;
}

.score-status {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 1rem;
    margin-bottom: 10px;
}

.score-factors {
    font-size: 0.9rem;
    opacity: 0.9;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border-left: 4px solid;
}

.stat-card.primary { border-left-color: var(--primary); }
.stat-card.warning { border-left-color: var(--warning); }
.stat-card.info { border-left-color: var(--info); }
.stat-card.success { border-left-color: var(--success); }

.stat-label {
    font-size: 0.8rem;
    color: #6c757d;
    text-transform: uppercase;
    margin-bottom: 5px;
}

.stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
}

.stat-trend {
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 5px;
}

.text-success { color: var(--success); }
.text-danger { color: var(--danger); }
.text-warning { color: var(--warning); }

/* Charts Grid */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 25px;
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
    color: var(--dark);
}

.chart-header h5 i {
    color: var(--primary);
    margin-right: 8px;
}

.chart-body {
    padding: 20px;
    height: 300px;
    position: relative;
}

.no-data-message {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #999;
    text-align: center;
    font-size: 0.9rem;
}

/* Risk Cards */
.risks-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.risk-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border-top: 4px solid;
}

.risk-card.high { border-top-color: var(--danger); }
.risk-card.medium { border-top-color: var(--warning); }
.risk-card.low { border-top-color: var(--success); }

.risk-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.risk-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
}

.risk-icon.high { background: var(--danger); }
.risk-icon.medium { background: var(--warning); }
.risk-icon.low { background: var(--success); }

.risk-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 3px;
}

.risk-value {
    font-size: 0.85rem;
    color: #6c757d;
}

.risk-probability {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 10px 0;
}

.risk-message {
    font-size: 0.9rem;
    color: #4b5563;
    line-height: 1.4;
}

/* Insights Section */
.insights-section {
    margin-bottom: 25px;
}

.insights-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.insight-item {
    background: white;
    border-radius: 12px;
    padding: 15px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    border-left: 4px solid;
}

.insight-item.warning { border-left-color: var(--warning); }
.insight-item.success { border-left-color: var(--success); }
.insight-item.info { border-left-color: var(--info); }

.insight-icon {
    width: 35px;
    height: 35px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: white;
    flex-shrink: 0;
}

.insight-icon.warning { background: var(--warning); }
.insight-icon.success { background: var(--success); }
.insight-icon.info { background: var(--info); }

.insight-content {
    flex: 1;
}

.insight-title {
    font-weight: 600;
    margin-bottom: 5px;
    font-size: 0.95rem;
}

.insight-description {
    font-size: 0.85rem;
    color: #6c757d;
    line-height: 1.4;
}

/* Correlations */
.correlations-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.correlation-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.correlation-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
}

.correlation-icon {
    width: 45px;
    height: 45px;
    background: #ecfdf5;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    font-size: 1.3rem;
    flex-shrink: 0;
}

.correlation-strength {
    width: 100%;
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    margin: 10px 0;
    overflow: hidden;
}

.strength-bar {
    height: 100%;
    background: var(--primary);
    border-radius: 4px;
}

/* Recommendations */
.recommendations-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.recommendations-list {
    list-style: none;
    padding: 0;
    margin: 15px 0 0;
}

.recommendation-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #e9ecef;
}

.recommendation-item:last-child {
    border-bottom: none;
}

.recommendation-item i {
    width: 24px;
    color: var(--primary);
    font-size: 1.1rem;
    margin-top: 2px;
    flex-shrink: 0;
}

.recommendation-text {
    flex: 1;
    color: #4b5563;
    line-height: 1.5;
}

/* Compliance Score */
.compliance-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    min-width: 200px;
}

.compliance-circle {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin: 15px auto;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 700;
    color: white;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
}

/* Print Styles */
@media print {
    .page-header,
    .range-selector,
    .action-buttons,
    .btn-pdf,
    .btn-print {
        display: none;
    }
    
    .analytics-page {
        padding: 0;
    }
    
    .chart-card {
        break-inside: avoid;
        page-break-inside: avoid;
    }
}

/* Responsive */
@media (max-width: 1200px) {
    .stats-grid,
    .risks-grid,
    .insights-grid,
    .correlations-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .stats-grid,
    .risks-grid,
    .insights-grid,
    .correlations-grid,
    .charts-grid {
        grid-template-columns: 1fr;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .health-score-card {
        flex-direction: column;
        text-align: center;
    }
    
    .score-details {
        margin-left: 0;
        margin-top: 15px;
    }
    
    .header-actions {
        width: 100%;
    }
    
    .range-selector,
    .action-buttons {
        justify-content: center;
    }
}
</style>

<div class="analytics-page" id="analytics-content">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-pie"></i>
            Advanced Health Analytics
        </h1>
        <div class="header-actions">
            <div class="range-selector">
                <a href="?range=30" class="range-btn <?php echo $range == 30 ? 'active' : ''; ?>">30 Days</a>
                <a href="?range=90" class="range-btn <?php echo $range == 90 ? 'active' : ''; ?>">90 Days</a>
                <a href="?range=180" class="range-btn <?php echo $range == 180 ? 'active' : ''; ?>">6 Months</a>
                <a href="?range=365" class="range-btn <?php echo $range == 365 ? 'active' : ''; ?>">1 Year</a>
            </div>
            <div class="action-buttons">
                <button onclick="downloadPDF()" class="btn-pdf">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>
                <button onclick="window.print()" class="btn-print">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>

    <!-- Health Score -->
    <div class="health-score-card">
        <div class="score-circle-large"><?php echo $health_score['score']; ?></div>
        <div class="score-details">
            <h2>Health Score: <?php echo $health_score['status']; ?></h2>
            <span class="score-status" style="background: <?php echo $health_score['color']; ?>20; color: <?php echo $health_score['color']; ?>">
                <?php echo $health_score['status']; ?> Health
            </span>
            <?php if (!empty($health_score['factors'])): ?>
                <div class="score-factors">
                    <strong>Key factors:</strong> <?php echo implode(', ', array_slice($health_score['factors'], 0, 3)); ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="compliance-card">
            <div>Tracking Compliance</div>
            <div class="compliance-circle"><?php echo $compliance_score; ?>%</div>
            <small>Based on medication & tracking consistency</small>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-label">Total Readings</div>
            <div class="stat-value"><?php echo count($readings); ?></div>
            <div class="stat-trend">Last <?php echo $range; ?> days</div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-label">Avg Blood Pressure</div>
            <div class="stat-value"><?php echo isset($stats['bp']['percentile_50']) ? $stats['bp']['percentile_50'] : 0; ?> mmHg</div>
            <div class="stat-trend <?php echo (isset($stats['bp']['trend']) && $stats['bp']['trend'] > 0) ? 'text-danger' : 'text-success'; ?>">
                <i class="fas fa-arrow-<?php echo (isset($stats['bp']['trend']) && $stats['bp']['trend'] > 0) ? 'up' : 'down'; ?>"></i>
                <?php echo isset($stats['bp']['trend']) ? abs($stats['bp']['trend']) : 0; ?> per reading
            </div>
        </div>
        
        <div class="stat-card info">
            <div class="stat-label">Avg Heart Rate</div>
            <div class="stat-value"><?php echo isset($stats['heart_rate']['percentile_50']) ? round($stats['heart_rate']['percentile_50']) : 0; ?> bpm</div>
            <div class="stat-trend">Volatility: ±<?php echo isset($stats['heart_rate']['volatility']) ? $stats['heart_rate']['volatility'] : 0; ?></div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-label">Avg Weight</div>
            <div class="stat-value"><?php echo isset($stats['weight']['percentile_50']) ? $stats['weight']['percentile_50'] : 0; ?> kg</div>
            <div class="stat-trend <?php echo (isset($stats['weight']['trend']) && $stats['weight']['trend'] > 0) ? 'text-danger' : 'text-success'; ?>">
                <i class="fas fa-arrow-<?php echo (isset($stats['weight']['trend']) && $stats['weight']['trend'] > 0) ? 'up' : 'down'; ?>"></i>
                <?php echo isset($stats['weight']['trend']) ? abs($stats['weight']['trend']) : 0; ?> per reading
            </div>
        </div>
    </div>

    <!-- Risk Predictions -->
    <?php if (!empty($predictive_data) && isset($predictive_data['risks']) && !empty($predictive_data['risks'])): ?>
    <h3><i class="fas fa-exclamation-triangle text-warning"></i> Risk Predictions</h3>
    <div class="risks-grid">
        <?php foreach ($predictive_data['risks'] as $key => $risk): ?>
            <div class="risk-card <?php echo $risk['risk_level']; ?>">
                <div class="risk-header">
                    <div class="risk-icon <?php echo $risk['risk_level']; ?>">
                        <i class="fas fa-<?php echo $key == 'bp' ? 'heartbeat' : ($key == 'weight' ? 'weight-scale' : 'droplet'); ?>"></i>
                    </div>
                    <div>
                        <div class="risk-title"><?php echo ucfirst($key); ?> Risk</div>
                        <div class="risk-value">Current: <?php echo $risk['current']; ?> | Predicted: <?php echo $risk['predicted']; ?></div>
                    </div>
                </div>
                <div class="risk-probability"><?php echo $risk['risk_level'] == 'high' ? '⚠️' : ($risk['risk_level'] == 'medium' ? '⚠' : '✓'); ?> <?php echo ucfirst($risk['risk_level']); ?> Risk</div>
                <div class="risk-message"><?php echo $risk['message']; ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Charts -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-heartbeat"></i> Blood Pressure Trends with Prediction</h5>
            </div>
            <div class="chart-body">
                <canvas id="bpPredictionChart"></canvas>
                <?php if (!$has_bp_data): ?>
                <div class="no-data-message">No blood pressure data available for this period</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-weight-scale"></i> Weight Trends with Prediction</h5>
            </div>
            <div class="chart-body">
                <canvas id="weightPredictionChart"></canvas>
                <?php if (!$has_weight_data): ?>
                <div class="no-data-message">No weight data available for this period</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-heart"></i> Heart Rate Variability</h5>
            </div>
            <div class="chart-body">
                <canvas id="heartRateChart"></canvas>
                <?php if (!$has_hr_data): ?>
                <div class="no-data-message">No heart rate data available for this period</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-droplet"></i> Blood Sugar Trends</h5>
            </div>
            <div class="chart-body">
                <canvas id="sugarChart"></canvas>
                <?php if (!$has_sugar_data): ?>
                <div class="no-data-message">No blood sugar data available for this period</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Correlations -->
    <?php if (!empty($correlations)): ?>
    <h3><i class="fas fa-link"></i> Key Correlations Found</h3>
    <div class="correlations-grid">
        <?php foreach ($correlations as $corr): ?>
            <div class="correlation-card">
                <div class="correlation-header">
                    <div class="correlation-icon">
                        <i class="fas fa-<?php echo $corr['direction'] == 'positive' ? 'arrow-up' : 'arrow-down'; ?>"></i>
                    </div>
                    <div>
                        <h6><?php echo $corr['factor1']; ?> vs <?php echo $corr['factor2']; ?></h6>
                        <small><?php echo ucfirst($corr['direction']); ?> correlation</small>
                    </div>
                </div>
                <div class="correlation-strength">
                    <div class="strength-bar" style="width: <?php echo $corr['strength'] * 100; ?>%"></div>
                </div>
                <p class="mt-2 small"><?php echo $corr['insight']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Smart Insights -->
    <?php if (!empty($insights)): ?>
    <h3><i class="fas fa-lightbulb"></i> Smart Insights</h3>
    <div class="insights-section">
        <div class="insights-grid">
            <?php foreach ($insights as $insight): ?>
                <div class="insight-item <?php echo $insight['type']; ?>">
                    <div class="insight-icon <?php echo $insight['type']; ?>">
                        <i class="fas <?php echo $insight['icon']; ?>"></i>
                    </div>
                    <div class="insight-content">
                        <div class="insight-title"><?php echo $insight['title']; ?></div>
                        <div class="insight-description"><?php echo $insight['description']; ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Seasonal Patterns -->
    <?php if (!empty($seasonal_patterns)): ?>
    <div class="recommendations-card">
        <h5><i class="fas fa-calendar-alt"></i> Seasonal Patterns Detected</h5>
        <div class="recommendations-list">
            <?php foreach ($seasonal_patterns as $pattern): ?>
                <div class="recommendation-item">
                    <i class="fas fa-check-circle text-success"></i>
                    <div class="recommendation-text">
                        <strong><?php echo $pattern['pattern']; ?>:</strong> <?php echo $pattern['description']; ?>
                        <br><small><?php echo $pattern['recommendation']; ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Personalized Recommendations -->
    <div class="recommendations-card">
        <h5><i class="fas fa-clipboard-list"></i> Personalized Recommendations</h5>
        <div class="recommendations-list">
            <?php if (isset($stats['bp']['trend']) && $stats['bp']['trend'] > 1): ?>
                <div class="recommendation-item">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    <div class="recommendation-text">
                        <strong>Blood pressure rising:</strong> Consider reducing sodium intake and increasing physical activity. Monitor BP daily.
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (isset($stats['weight']['trend']) && $stats['weight']['trend'] > 0.5): ?>
                <div class="recommendation-item">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    <div class="recommendation-text">
                        <strong>Weight gain trend:</strong> Review diet and exercise routine. Aim for 30 minutes of activity daily.
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (isset($stats['blood_sugar']['trend']) && $stats['blood_sugar']['trend'] > 2): ?>
                <div class="recommendation-item">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    <div class="recommendation-text">
                        <strong>Blood sugar rising:</strong> Monitor carbohydrate intake and consider consulting your doctor.
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($compliance_score < 70): ?>
                <div class="recommendation-item">
                    <i class="fas fa-bell text-danger"></i>
                    <div class="recommendation-text">
                        <strong>Low tracking compliance:</strong> Regular tracking helps detect issues early. Set daily reminders.
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($compliance_score >= 90): ?>
                <div class="recommendation-item">
                    <i class="fas fa-star text-warning"></i>
                    <div class="recommendation-text">
                        <strong>Excellent tracking!</strong> Your consistency in tracking health metrics is outstanding. Keep it up!
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="recommendation-item">
                <i class="fas fa-check-circle text-success"></i>
                <div class="recommendation-text">
                    <strong>Next checkup:</strong> Based on your trends, schedule a follow-up in <?php echo isset($predictive_data['predictions']) && !empty($predictive_data['predictions']) ? '2-3 months' : '6 months'; ?>.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
// Make chart data available to JavaScript
const chartData = {
    bpLabels: <?php echo $bp_labels_json; ?>,
    bpActual: <?php echo $bp_actual_json; ?>,
    bpPredicted: <?php echo $bp_predicted_json; ?>,
    weightLabels: <?php echo $weight_labels_json; ?>,
    weightActual: <?php echo $weight_actual_json; ?>,
    weightPredicted: <?php echo $weight_predicted_json; ?>,
    hrLabels: <?php echo $hr_labels_json; ?>,
    hrValues: <?php echo $hr_values_json; ?>,
    sugarLabels: <?php echo $sugar_labels_json; ?>,
    sugarValues: <?php echo $sugar_values_json; ?>
};

// Initialize charts when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initCharts();
});

function initCharts() {
    // Blood Pressure Chart
    const bpCtx = document.getElementById('bpPredictionChart')?.getContext('2d');
    if (bpCtx && chartData.bpLabels.length > 0) {
        new Chart(bpCtx, {
            type: 'line',
            data: {
                labels: chartData.bpLabels,
                datasets: [
                    {
                        label: 'Actual BP (mmHg)',
                        data: chartData.bpActual,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: false,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Predicted BP (mmHg)',
                        data: chartData.bpPredicted,
                        borderColor: '#ef4444',
                        borderDash: [5, 5],
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        pointRadius: 8,
                        pointStyle: 'circle',
                        pointBackgroundColor: '#ef4444',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { usePointStyle: true, boxWidth: 10 }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label && context.raw !== null) {
                                    return label + ': ' + context.raw + ' mmHg';
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        title: { display: true, text: 'Blood Pressure (mmHg)' }
                    }
                }
            }
        });
    }

    // Weight Chart
    const weightCtx = document.getElementById('weightPredictionChart')?.getContext('2d');
    if (weightCtx && chartData.weightLabels.length > 0) {
        new Chart(weightCtx, {
            type: 'line',
            data: {
                labels: chartData.weightLabels,
                datasets: [
                    {
                        label: 'Actual Weight (kg)',
                        data: chartData.weightActual,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: false,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    },
                    {
                        label: 'Predicted Weight (kg)',
                        data: chartData.weightPredicted,
                        borderColor: '#ef4444',
                        borderDash: [5, 5],
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        pointRadius: 8,
                        pointStyle: 'circle',
                        pointBackgroundColor: '#ef4444',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (context.raw !== null) {
                                    return context.dataset.label + ': ' + context.raw + ' kg';
                                }
                                return context.dataset.label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        title: { display: true, text: 'Weight (kg)' }
                    }
                }
            }
        });
    }

    // Heart Rate Chart
    const hrCtx = document.getElementById('heartRateChart')?.getContext('2d');
    if (hrCtx && chartData.hrLabels.length > 0) {
        new Chart(hrCtx, {
            type: 'line',
            data: {
                labels: chartData.hrLabels,
                datasets: [{
                    label: 'Heart Rate (bpm)',
                    data: chartData.hrValues,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#ef4444',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Heart Rate: ' + context.raw + ' bpm';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        title: { display: true, text: 'Heart Rate (bpm)' },
                        min: 40,
                        max: 120
                    }
                }
            }
        });
    }

    // Blood Sugar Chart
    const sugarCtx = document.getElementById('sugarChart')?.getContext('2d');
    if (sugarCtx && chartData.sugarLabels.length > 0) {
        new Chart(sugarCtx, {
            type: 'line',
            data: {
                labels: chartData.sugarLabels,
                datasets: [{
                    label: 'Blood Sugar (mg/dL)',
                    data: chartData.sugarValues,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#f59e0b',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Blood Sugar: ' + context.raw + ' mg/dL';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        title: { display: true, text: 'Blood Sugar (mg/dL)' }
                    }
                }
            }
        });
    }
}

// PDF Download Function
async function downloadPDF() {
    const { jsPDF } = window.jspdf;
    
    // Show loading indicator
    const loadingDiv = document.createElement('div');
    loadingDiv.style.cssText = 'position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:20px; border-radius:10px; box-shadow:0 0 20px rgba(0,0,0,0.2); z-index:9999;';
    loadingDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
    document.body.appendChild(loadingDiv);
    
    try {
        const pdf = new jsPDF('p', 'mm', 'a4');
        const content = document.getElementById('analytics-content');
        
        // Get all sections
        const sections = content.children;
        let yOffset = 10;
        
        for (let i = 0; i < sections.length; i++) {
            const section = sections[i];
            
            // Skip header section with buttons
            if (section.classList.contains('page-header')) continue;
            
            // Capture section as canvas
            const canvas = await html2canvas(section, {
                scale: 2,
                backgroundColor: '#ffffff',
                logging: false,
                allowTaint: true,
                useCORS: true
            });
            
            const imgData = canvas.toDataURL('image/png');
            const imgWidth = 190; // A4 width minus margins
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            
            // Add new page if needed
            if (yOffset + imgHeight > 280) {
                pdf.addPage();
                yOffset = 10;
            }
            
            pdf.addImage(imgData, 'PNG', 10, yOffset, imgWidth, imgHeight);
            yOffset += imgHeight + 10;
        }
        
        // Save PDF
        const fileName = `health-analytics-<?php echo $patient['full_name']; ?>-${new Date().toISOString().split('T')[0]}.pdf`;
        pdf.save(fileName);
        
    } catch (error) {
        console.error('PDF generation error:', error);
        alert('Error generating PDF. Please try again.');
    } finally {
        // Remove loading indicator
        document.body.removeChild(loadingDiv);
    }
}

// Function to capture chart as image
function captureChart(chartId) {
    return new Promise((resolve) => {
        const canvas = document.getElementById(chartId);
        if (canvas) {
            resolve(canvas.toDataURL('image/png'));
        } else {
            resolve(null);
        }
    });
}

// Export single chart as image
function exportChart(chartId, filename) {
    const canvas = document.getElementById(chartId);
    if (canvas) {
        const link = document.createElement('a');
        link.download = filename || 'chart.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
}

// Print function
function printReport() {
    window.print();
}
</script>

<?php include '../includes/patient-footer.php'; ?>