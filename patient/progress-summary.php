<?php
$page_title = 'Complete Health Summary';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get date range from URL or default to 90 days
$range = isset($_GET['range']) ? (int)$_GET['range'] : 90;
$start_date = date('Y-m-d', strtotime("-$range days"));
$end_date = date('Y-m-d');

// ==================== 1. VITAL SIGNS PROGRESS ====================
$vitals_sql = "SELECT 
                recorded_date,
                blood_pressure_systolic,
                blood_pressure_diastolic,
                heart_rate,
                blood_sugar,
                oxygen_saturation,
                temperature
               FROM patient_progress 
               WHERE patient_id = $patient_id 
               AND recorded_date BETWEEN '$start_date' AND '$end_date'
               ORDER BY recorded_date ASC";
$vitals_result = mysqli_query($conn, $vitals_sql);

$vitals_data = [
    'dates' => [],
    'bp_systolic' => [],
    'bp_diastolic' => [],
    'heart_rate' => [],
    'blood_sugar' => [],
    'oxygen' => [],
    'temperature' => []
];

while ($row = mysqli_fetch_assoc($vitals_result)) {
    $vitals_data['dates'][] = date('d M', strtotime($row['recorded_date']));
    $vitals_data['bp_systolic'][] = $row['blood_pressure_systolic'] ? (int)$row['blood_pressure_systolic'] : null;
    $vitals_data['bp_diastolic'][] = $row['blood_pressure_diastolic'] ? (int)$row['blood_pressure_diastolic'] : null;
    $vitals_data['heart_rate'][] = $row['heart_rate'] ? (int)$row['heart_rate'] : null;
    $vitals_data['blood_sugar'][] = $row['blood_sugar'] ? (int)$row['blood_sugar'] : null;
    $vitals_data['oxygen'][] = $row['oxygen_saturation'] ? (int)$row['oxygen_saturation'] : null;
    $vitals_data['temperature'][] = $row['temperature'] ? (float)$row['temperature'] : null;
}

// ==================== 2. WEIGHT PROGRESS ====================
$weight_sql = "SELECT recorded_date, weight 
               FROM patient_progress 
               WHERE patient_id = $patient_id 
               AND weight IS NOT NULL
               AND recorded_date BETWEEN '$start_date' AND '$end_date'
               ORDER BY recorded_date ASC";
$weight_result = mysqli_query($conn, $weight_sql);

$weight_data = [
    'dates' => [],
    'values' => []
];

while ($row = mysqli_fetch_assoc($weight_result)) {
    $weight_data['dates'][] = date('d M', strtotime($row['recorded_date']));
    $weight_data['values'][] = (float)$row['weight'];
}

// ==================== 3. SYMPTOM ANALYSIS ====================
$symptom_sql = "SELECT 
                symptom_name,
                COUNT(*) as frequency,
                SUM(CASE WHEN severity = 'severe' THEN 1 ELSE 0 END) as severe_count,
                SUM(CASE WHEN severity = 'moderate' THEN 1 ELSE 0 END) as moderate_count,
                SUM(CASE WHEN severity = 'mild' THEN 1 ELSE 0 END) as mild_count
               FROM symptom_tracker 
               WHERE patient_id = $patient_id 
               AND recorded_date BETWEEN '$start_date' AND '$end_date'
               GROUP BY symptom_name
               ORDER BY frequency DESC
               LIMIT 10";
$symptom_result = mysqli_query($conn, $symptom_sql);

$symptom_names = [];
$symptom_frequencies = [];
$symptom_severe = [];
$symptom_moderate = [];
$symptom_mild = [];

while ($row = mysqli_fetch_assoc($symptom_result)) {
    $symptom_names[] = $row['symptom_name'];
    $symptom_frequencies[] = (int)$row['frequency'];
    $symptom_severe[] = (int)$row['severe_count'];
    $symptom_moderate[] = (int)$row['moderate_count'];
    $symptom_mild[] = (int)$row['mild_count'];
}

// ==================== 4. MEDICATION ADHERENCE ====================
$medication_sql = "SELECT 
                    DATE(recorded_date) as date,
                    COUNT(*) as total,
                    SUM(CASE WHEN taken = 1 THEN 1 ELSE 0 END) as taken
                   FROM medication_tracker 
                   WHERE patient_id = $patient_id 
                   AND recorded_date BETWEEN '$start_date' AND '$end_date'
                   GROUP BY DATE(recorded_date)
                   ORDER BY date ASC";
$medication_result = mysqli_query($conn, $medication_sql);

$medication_dates = [];
$medication_adherence = [];

while ($row = mysqli_fetch_assoc($medication_result)) {
    $medication_dates[] = date('d M', strtotime($row['date']));
    $adherence = $row['total'] > 0 ? round(($row['taken'] / $row['total']) * 100) : 0;
    $medication_adherence[] = $adherence;
}

// ==================== 5. GOALS PROGRESS ====================
$goals_sql = "SELECT 
                goal_type,
                goal_name,
                current_value,
                target_value,
                unit,
                status,
                start_date,
                target_date
              FROM health_goals 
              WHERE patient_id = $patient_id 
              AND status IN ('active', 'achieved')
              ORDER BY 
                CASE status WHEN 'active' THEN 1 ELSE 2 END,
                target_date ASC";
$goals_result = mysqli_query($conn, $goals_sql);

$goals_data = [];
$goals_progress = [];
while ($row = mysqli_fetch_assoc($goals_result)) {
    $progress = $row['target_value'] > 0 ? 
        min(100, round(($row['current_value'] / $row['target_value']) * 100)) : 0;
    $row['progress'] = $progress;
    $goals_data[] = $row;
    
    if ($row['status'] == 'active') {
        $goals_progress[] = $progress;
    }
}

// ==================== 6. HEALTH SCORE TREND ====================
$score_sql = "SELECT 
                recorded_date,
                blood_pressure_systolic,
                heart_rate,
                weight,
                blood_sugar,
                oxygen_saturation
              FROM patient_progress 
              WHERE patient_id = $patient_id 
              AND recorded_date BETWEEN '$start_date' AND '$end_date'
              ORDER BY recorded_date ASC";
$score_result = mysqli_query($conn, $score_sql);

$score_dates = [];
$health_scores = [];

while ($row = mysqli_fetch_assoc($score_result)) {
    $score = 100;
    
    // BP score
    if (!empty($row['blood_pressure_systolic'])) {
        if ($row['blood_pressure_systolic'] > 140) $score -= 15;
        elseif ($row['blood_pressure_systolic'] > 130) $score -= 10;
    }
    
    // Heart rate score
    if (!empty($row['heart_rate'])) {
        if ($row['heart_rate'] > 100) $score -= 10;
        elseif ($row['heart_rate'] < 60) $score -= 5;
    }
    
    // Blood sugar score
    if (!empty($row['blood_sugar'])) {
        if ($row['blood_sugar'] > 180) $score -= 15;
        elseif ($row['blood_sugar'] > 140) $score -= 10;
    }
    
    // Oxygen score
    if (!empty($row['oxygen_saturation']) && $row['oxygen_saturation'] < 95) {
        $score -= 10;
    }
    
    $score_dates[] = date('d M', strtotime($row['recorded_date']));
    $health_scores[] = max(0, $score);
}

// ==================== 7. ACHIEVEMENTS SUMMARY ====================
$badges_sql = "SELECT COUNT(*) as total_badges FROM achievement_badges WHERE patient_id = $patient_id";
$badges_result = mysqli_query($conn, $badges_sql);
$total_badges = mysqli_fetch_assoc($badges_result)['total_badges'];

// ==================== 8. OVERALL STATISTICS ====================
$stats_sql = "SELECT 
                COUNT(DISTINCT recorded_date) as total_days,
                AVG(blood_pressure_systolic) as avg_bp_systolic,
                AVG(heart_rate) as avg_heart_rate,
                AVG(weight) as avg_weight,
                MAX(weight) - MIN(weight) as weight_change,
                COUNT(CASE WHEN exercise_minutes > 0 THEN 1 END) as exercise_days,
                AVG(sleep_hours) as avg_sleep
              FROM patient_progress 
              WHERE patient_id = $patient_id 
              AND recorded_date BETWEEN '$start_date' AND '$end_date'";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
?>
<?php include '../includes/patient-header.php'; ?>

<style>
:root {
    --primary: #10b981;
    --primary-dark: #059669;
    --primary-light: #34d399;
    --secondary: #6c757d;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --info: #3b82f6;
    --purple: #8b5cf6;
    --pink: #ec4899;
    --light: #f8f9fa;
    --dark: #1f2937;
}

.summary-page {
    padding: 20px;
}

/* Page Header */
.page-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    color: white;
    box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page-title {
    margin: 0;
    font-size: 2rem;
    font-weight: 700;
}

.page-title i {
    margin-right: 15px;
    background: rgba(255,255,255,0.2);
    padding: 12px;
    border-radius: 15px;
}

.range-selector {
    display: flex;
    gap: 10px;
    background: rgba(255,255,255,0.2);
    padding: 5px;
    border-radius: 10px;
}

.range-btn {
    padding: 8px 16px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
}

.range-btn:hover {
    background: rgba(255,255,255,0.3);
}

.range-btn.active {
    background: white;
    color: var(--primary);
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.15);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
}

.stat-icon.blue { background: var(--info); }
.stat-icon.green { background: var(--success); }
.stat-icon.orange { background: var(--warning); }
.stat-icon.purple { background: var(--purple); }

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.85rem;
    color: var(--secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
    line-height: 1.2;
}

.stat-trend {
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}

/* Chart Grid */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.chart-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: all 0.3s;
}

.chart-card:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.chart-card.full-width {
    grid-column: 1 / -1;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8f9fa;
}

.card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark);
}

.card-header h5 i {
    color: var(--primary);
    margin-right: 8px;
}

.chart-legend {
    display: flex;
    gap: 15px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.8rem;
    color: var(--secondary);
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 3px;
}

.chart-body {
    padding: 20px;
    height: 300px;
    position: relative;
}

/* Metrics Grid */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.metric-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.metric-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.metric-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
}

.metric-icon.blue { background: var(--info); }
.metric-icon.green { background: var(--success); }
.metric-icon.orange { background: var(--warning); }

.metric-title {
    font-weight: 600;
    color: var(--dark);
}

.metric-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 10px;
}

.metric-range {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: var(--secondary);
}

/* Goals Grid */
.goals-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-top: 15px;
}

.goal-item {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 15px;
    border-left: 4px solid;
}

.goal-item.active { border-left-color: var(--primary); }
.goal-item.achieved { border-left-color: var(--purple); }

.goal-name {
    font-weight: 600;
    margin-bottom: 10px;
}

.goal-progress {
    margin-bottom: 8px;
}

.progress-bar {
    height: 6px;
    background: #e9ecef;
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 5px;
}

.progress-fill {
    height: 100%;
    background: var(--primary);
    border-radius: 3px;
    transition: width 0.3s;
}

.goal-stats {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
    color: var(--secondary);
}

/* Badge */
.badge-container {
    display: flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, var(--purple), #6d28d9);
    color: white;
    padding: 15px 25px;
    border-radius: 50px;
}

.badge-icon {
    font-size: 2rem;
}

.badge-text h6 {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

.badge-text span {
    font-size: 1.5rem;
    font-weight: 700;
}

/* Responsive */
@media (max-width: 1200px) {
    .stats-grid,
    .metrics-grid,
    .goals-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .charts-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .stats-grid,
    .metrics-grid,
    .goals-grid {
        grid-template-columns: 1fr;
    }
    
    .page-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .range-selector {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="summary-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-pie"></i>
            Complete Health Summary
        </h1>
        <div class="range-selector">
            <a href="?range=30" class="range-btn <?php echo $range == 30 ? 'active' : ''; ?>">30 Days</a>
            <a href="?range=90" class="range-btn <?php echo $range == 90 ? 'active' : ''; ?>">90 Days</a>
            <a href="?range=180" class="range-btn <?php echo $range == 180 ? 'active' : ''; ?>">6 Months</a>
            <a href="?range=365" class="range-btn <?php echo $range == 365 ? 'active' : ''; ?>">1 Year</a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>Days Tracked</h3>
                <div class="stat-value"><?php echo $stats['total_days'] ?? 0; ?></div>
                <div class="stat-trend">
                    <i class="fas fa-clock"></i> Last <?php echo $range; ?> days
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-weight-scale"></i>
            </div>
            <div class="stat-info">
                <h3>Avg Weight</h3>
                <div class="stat-value"><?php echo round($stats['avg_weight'] ?? 0, 1); ?> kg</div>
                <?php if (!empty($stats['weight_change'])): ?>
                <div class="stat-trend <?php echo $stats['weight_change'] > 0 ? 'text-danger' : 'text-success'; ?>">
                    <i class="fas fa-arrow-<?php echo $stats['weight_change'] > 0 ? 'up' : 'down'; ?>"></i>
                    <?php echo abs(round($stats['weight_change'], 1)); ?> kg change
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-heartbeat"></i>
            </div>
            <div class="stat-info">
                <h3>Avg BP</h3>
                <div class="stat-value"><?php echo round($stats['avg_bp_systolic'] ?? 0); ?> mmHg</div>
                <div class="stat-trend">
                    <i class="fas fa-heart"></i> Systolic
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-medal"></i>
            </div>
            <div class="stat-info">
                <h3>Achievements</h3>
                <div class="stat-value"><?php echo $total_badges; ?></div>
                <div class="stat-trend">
                    <i class="fas fa-star"></i> Badges earned
                </div>
            </div>
        </div>
    </div>

    <!-- Health Score Trend Chart -->
    <?php if (!empty($score_dates)): ?>
    <div class="chart-card full-width">
        <div class="card-header">
            <h5><i class="fas fa-heart"></i> Overall Health Score Trend</h5>
            <div class="chart-legend">
                <span class="legend-item"><span class="legend-color" style="background: #10b981;"></span> Health Score</span>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="healthScoreChart"></canvas>
        </div>
    </div>
    <?php endif; ?>

    <!-- Vital Signs Charts -->
    <div class="charts-grid">
        <!-- Blood Pressure Chart -->
        <?php if (!empty($vitals_data['bp_systolic'])): ?>
        <div class="chart-card">
            <div class="card-header">
                <h5><i class="fas fa-heartbeat"></i> Blood Pressure Trend</h5>
                <div class="chart-legend">
                    <span class="legend-item"><span class="legend-color" style="background: #ef4444;"></span> Systolic</span>
                    <span class="legend-item"><span class="legend-color" style="background: #3b82f6;"></span> Diastolic</span>
                </div>
            </div>
            <div class="chart-body">
                <canvas id="bpChart"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <!-- Heart Rate Chart -->
        <?php if (!empty($vitals_data['heart_rate'])): ?>
        <div class="chart-card">
            <div class="card-header">
                <h5><i class="fas fa-heart"></i> Heart Rate Trend</h5>
                <div class="chart-legend">
                    <span class="legend-item"><span class="legend-color" style="background: #ef4444;"></span> bpm</span>
                </div>
            </div>
            <div class="chart-body">
                <canvas id="heartRateChart"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <!-- Blood Sugar Chart -->
        <?php if (!empty($vitals_data['blood_sugar'])): ?>
        <div class="chart-card">
            <div class="card-header">
                <h5><i class="fas fa-droplet"></i> Blood Sugar Trend</h5>
                <div class="chart-legend">
                    <span class="legend-item"><span class="legend-color" style="background: #f59e0b;"></span> mg/dL</span>
                </div>
            </div>
            <div class="chart-body">
                <canvas id="bloodSugarChart"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <!-- Oxygen Saturation Chart -->
        <?php if (!empty($vitals_data['oxygen'])): ?>
        <div class="chart-card">
            <div class="card-header">
                <h5><i class="fas fa-lungs"></i> Oxygen Saturation</h5>
                <div class="chart-legend">
                    <span class="legend-item"><span class="legend-color" style="background: #3b82f6;"></span> SpO2 %</span>
                </div>
            </div>
            <div class="chart-body">
                <canvas id="oxygenChart"></canvas>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Weight Chart -->
    <?php if (!empty($weight_data['values'])): ?>
    <div class="chart-card full-width">
        <div class="card-header">
            <h5><i class="fas fa-weight-scale"></i> Weight Trend</h5>
            <div class="chart-legend">
                <span class="legend-item"><span class="legend-color" style="background: #10b981;"></span> Weight (kg)</span>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="weightChart"></canvas>
        </div>
    </div>
    <?php endif; ?>

    <!-- Metrics Row -->
    <div class="metrics-grid">
        <!-- Sleep Summary -->
        <div class="metric-card">
            <div class="metric-header">
                <div class="metric-icon blue">
                    <i class="fas fa-bed"></i>
                </div>
                <div class="metric-title">Sleep Quality</div>
            </div>
            <div class="metric-value"><?php echo round($stats['avg_sleep'] ?? 0, 1); ?> hrs</div>
            <div class="metric-range">
                <span>Min: 7 hrs</span>
                <span>Max: 9 hrs</span>
            </div>
            <?php if (($stats['avg_sleep'] ?? 0) < 7): ?>
            <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Below recommended</small>
            <?php endif; ?>
        </div>

        <!-- Exercise Summary -->
        <div class="metric-card">
            <div class="metric-header">
                <div class="metric-icon green">
                    <i class="fas fa-running"></i>
                </div>
                <div class="metric-title">Exercise</div>
            </div>
            <div class="metric-value"><?php echo $stats['exercise_days'] ?? 0; ?> days</div>
            <div class="metric-range">
                <span>Out of <?php echo $stats['total_days'] ?? 0; ?> days</span>
            </div>
            <?php if (($stats['exercise_days'] ?? 0) < ($stats['total_days'] ?? 0) * 0.3): ?>
            <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Low activity</small>
            <?php endif; ?>
        </div>

        <!-- Medication Adherence -->
        <?php if (!empty($medication_adherence)): ?>
        <div class="metric-card">
            <div class="metric-header">
                <div class="metric-icon orange">
                    <i class="fas fa-pills"></i>
                </div>
                <div class="metric-title">Medication Adherence</div>
            </div>
            <div class="metric-value"><?php echo round(array_sum($medication_adherence) / count($medication_adherence)); ?>%</div>
            <div class="metric-range">
                <span>Target: 90%</span>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Symptom Analysis Chart -->
    <?php if (!empty($symptom_names)): ?>
    <div class="chart-card full-width">
        <div class="card-header">
            <h5><i class="fas fa-notes-medical"></i> Most Common Symptoms</h5>
            <div class="chart-legend">
                <span class="legend-item"><span class="legend-color" style="background: #ef4444;"></span> Severe</span>
                <span class="legend-item"><span class="legend-color" style="background: #f59e0b;"></span> Moderate</span>
                <span class="legend-item"><span class="legend-color" style="background: #10b981;"></span> Mild</span>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="symptomChart"></canvas>
        </div>
    </div>
    <?php endif; ?>

    <!-- Medication Adherence Chart -->
    <?php if (!empty($medication_dates)): ?>
    <div class="chart-card">
        <div class="card-header">
            <h5><i class="fas fa-pills"></i> Daily Medication Adherence</h5>
        </div>
        <div class="chart-body">
            <canvas id="medicationChart"></canvas>
        </div>
    </div>
    <?php endif; ?>

    <!-- Health Goals Progress -->
    <?php if (!empty($goals_data)): ?>
    <div class="chart-card">
        <div class="card-header">
            <h5><i class="fas fa-bullseye"></i> Health Goals Progress</h5>
        </div>
        <div class="card-body">
            <div class="goals-grid">
                <?php foreach ($goals_data as $goal): ?>
                <div class="goal-item <?php echo $goal['status']; ?>">
                    <div class="goal-name"><?php echo $goal['goal_name']; ?></div>
                    <div class="goal-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $goal['progress']; ?>%"></div>
                        </div>
                        <div class="goal-stats">
                            <span><?php echo $goal['current_value']; ?> <?php echo $goal['unit']; ?></span>
                            <span><?php echo $goal['progress']; ?>%</span>
                        </div>
                    </div>
                    <div class="goal-stats">
                        <span><i class="fas fa-bullseye"></i> Target: <?php echo $goal['target_value']; ?> <?php echo $goal['unit']; ?></span>
                        <span class="badge bg-<?php echo $goal['status'] == 'active' ? 'success' : 'purple'; ?>">
                            <?php echo ucfirst($goal['status']); ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Achievements Badge -->
    <?php if ($total_badges > 0): ?>
    <div class="badge-container">
        <div class="badge-icon">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="badge-text">
            <h6>You've earned</h6>
            <span><?php echo $total_badges; ?> Achievement Badges</span>
        </div>
        <a href="achievement-badges.php" class="btn btn-light ms-auto">View All</a>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($score_dates)): ?>
    // Health Score Chart
    new Chart(document.getElementById('healthScoreChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($score_dates); ?>,
            datasets: [{
                label: 'Health Score',
                data: <?php echo json_encode($health_scores); ?>,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: { display: true, text: 'Score' }
                }
            }
        }
    });
<?php endif; ?>

<?php if (!empty($vitals_data['bp_systolic'])): ?>
    // Blood Pressure Chart
    new Chart(document.getElementById('bpChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($vitals_data['dates']); ?>,
            datasets: [{
                label: 'Systolic',
                data: <?php echo json_encode($vitals_data['bp_systolic']); ?>,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 4
            }, {
                label: 'Diastolic',
                data: <?php echo json_encode($vitals_data['bp_diastolic']); ?>,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'mmHg' }
                }
            }
        }
    });
<?php endif; ?>

<?php if (!empty($vitals_data['heart_rate'])): ?>
    // Heart Rate Chart
    new Chart(document.getElementById('heartRateChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($vitals_data['dates']); ?>,
            datasets: [{
                label: 'Heart Rate',
                data: <?php echo json_encode($vitals_data['heart_rate']); ?>,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'bpm' }
                }
            }
        }
    });
<?php endif; ?>

<?php if (!empty($vitals_data['blood_sugar'])): ?>
    // Blood Sugar Chart
    new Chart(document.getElementById('bloodSugarChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($vitals_data['dates']); ?>,
            datasets: [{
                label: 'Blood Sugar',
                data: <?php echo json_encode($vitals_data['blood_sugar']); ?>,
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'mg/dL' }
                }
            }
        }
    });
<?php endif; ?>

<?php if (!empty($vitals_data['oxygen'])): ?>
    // Oxygen Chart
    new Chart(document.getElementById('oxygenChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($vitals_data['dates']); ?>,
            datasets: [{
                label: 'Oxygen Saturation',
                data: <?php echo json_encode($vitals_data['oxygen']); ?>,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    min: 90,
                    max: 100,
                    title: { display: true, text: 'SpO2 %' }
                }
            }
        }
    });
<?php endif; ?>

<?php if (!empty($weight_data['values'])): ?>
    // Weight Chart
    new Chart(document.getElementById('weightChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($weight_data['dates']); ?>,
            datasets: [{
                label: 'Weight (kg)',
                data: <?php echo json_encode($weight_data['values']); ?>,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: false,
                    title: { display: true, text: 'kg' }
                }
            }
        }
    });
<?php endif; ?>

<?php if (!empty($symptom_names)): ?>
    // Symptom Chart
    new Chart(document.getElementById('symptomChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($symptom_names); ?>,
            datasets: [
                {
                    label: 'Severe',
                    data: <?php echo json_encode($symptom_severe); ?>,
                    backgroundColor: '#ef4444',
                    stack: 'Stack 0'
                },
                {
                    label: 'Moderate',
                    data: <?php echo json_encode($symptom_moderate); ?>,
                    backgroundColor: '#f59e0b',
                    stack: 'Stack 0'
                },
                {
                    label: 'Mild',
                    data: <?php echo json_encode($symptom_mild); ?>,
                    backgroundColor: '#10b981',
                    stack: 'Stack 0'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'Frequency' },
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
<?php endif; ?>

<?php if (!empty($medication_dates)): ?>
    // Medication Chart
    new Chart(document.getElementById('medicationChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($medication_dates); ?>,
            datasets: [{
                label: 'Adherence %',
                data: <?php echo json_encode($medication_adherence); ?>,
                backgroundColor: '#10b981',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    max: 100,
                    title: { display: true, text: 'Adherence %' }
                }
            }
        }
    });
<?php endif; ?>
</script>

<?php include '../includes/patient-footer.php'; ?>