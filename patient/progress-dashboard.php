<?php
$page_title = 'Health Progress Dashboard';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get date range filter
$range = isset($_GET['range']) ? (int)$_GET['range'] : 30;
$start_date = date('Y-m-d', strtotime("-$range days"));
$end_date = date('Y-m-d');

// Get all progress data
$progress_sql = "SELECT * FROM patient_progress 
                 WHERE patient_id = $patient_id 
                 AND recorded_date BETWEEN '$start_date' AND '$end_date'
                 ORDER BY recorded_date ASC";
$progress_result = mysqli_query($conn, $progress_sql);

// Get latest readings
$latest_sql = "SELECT * FROM patient_progress 
               WHERE patient_id = $patient_id 
               ORDER BY recorded_date DESC LIMIT 1";
$latest_result = mysqli_query($conn, $latest_sql);
$latest = mysqli_fetch_assoc($latest_result);

// Calculate statistics
$stats = [
    'avg_bp_systolic' => 0,
    'avg_bp_diastolic' => 0,
    'avg_heart_rate' => 0,
    'avg_weight' => 0,
    'avg_blood_sugar' => 0,
    'total_readings' => 0,
    'min_weight' => 999,
    'max_weight' => 0,
    'weight_change' => 0
];

$weights = [];
$bp_readings = [];
$heart_rates = [];

if ($progress_result) {
    while ($row = mysqli_fetch_assoc($progress_result)) {
        $stats['total_readings']++;
        
        if (!empty($row['weight'])) {
            $weights[] = $row['weight'];
            if ($row['weight'] < $stats['min_weight']) $stats['min_weight'] = $row['weight'];
            if ($row['weight'] > $stats['max_weight']) $stats['max_weight'] = $row['weight'];
        }
        
        if (!empty($row['blood_pressure_systolic'])) {
            $bp_readings[] = $row['blood_pressure_systolic'];
        }
        
        if (!empty($row['heart_rate'])) {
            $heart_rates[] = $row['heart_rate'];
        }
    }
}

if (!empty($weights)) {
    $stats['avg_weight'] = round(array_sum($weights) / count($weights), 1);
    if (count($weights) > 1) {
        $stats['weight_change'] = round(end($weights) - $weights[0], 1);
    }
}

if (!empty($bp_readings)) {
    $stats['avg_bp_systolic'] = round(array_sum($bp_readings) / count($bp_readings));
}

if (!empty($heart_rates)) {
    $stats['avg_heart_rate'] = round(array_sum($heart_rates) / count($heart_rates));
}

// Reset pointer for chart data
if ($progress_result) {
    mysqli_data_seek($progress_result, 0);
}

// Prepare chart data
$chart_labels = [];
$chart_bp_systolic = [];
$chart_bp_diastolic = [];
$chart_weight = [];
$chart_heart_rate = [];
$chart_blood_sugar = [];

if ($progress_result) {
    while ($row = mysqli_fetch_assoc($progress_result)) {
        $chart_labels[] = date('d M', strtotime($row['recorded_date']));
        $chart_bp_systolic[] = !empty($row['blood_pressure_systolic']) ? (int)$row['blood_pressure_systolic'] : null;
        $chart_bp_diastolic[] = !empty($row['blood_pressure_diastolic']) ? (int)$row['blood_pressure_diastolic'] : null;
        $chart_weight[] = !empty($row['weight']) ? (float)$row['weight'] : null;
        $chart_heart_rate[] = !empty($row['heart_rate']) ? (int)$row['heart_rate'] : null;
        $chart_blood_sugar[] = !empty($row['blood_sugar']) ? (int)$row['blood_sugar'] : null;
    }
}

// Get active health goals
$goals_sql = "SELECT * FROM health_goals 
              WHERE patient_id = $patient_id 
              AND status = 'active'
              ORDER BY target_date ASC";
$goals_result = mysqli_query($conn, $goals_sql);

// Get recent symptoms
$symptoms_sql = "SELECT * FROM symptom_tracker 
                 WHERE patient_id = $patient_id 
                 ORDER BY recorded_date DESC 
                 LIMIT 5";
$symptoms_result = mysqli_query($conn, $symptoms_sql);

// Get health alerts
$alerts_sql = "SELECT * FROM health_alerts 
               WHERE patient_id = $patient_id 
               AND is_read = 0 
               AND is_dismissed = 0
               ORDER BY created_at DESC";
$alerts_result = mysqli_query($conn, $alerts_sql);

// Get achievement badges
$badges_sql = "SELECT * FROM achievement_badges 
               WHERE patient_id = $patient_id 
               ORDER BY achieved_date DESC";
$badges_result = mysqli_query($conn, $badges_sql);

// Calculate health score using new function
$health_score = calculateHealthScore($patient_id);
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
    --light: #f8f9fa;
    --dark: #1f2937;
}

.progress-dashboard {
    padding: 20px;
}

/* Page Header */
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
    background: rgba(16, 185, 129, 0.1);
    padding: 10px;
    border-radius: 12px;
}

.range-selector {
    display: flex;
    gap: 10px;
}

.range-btn {
    padding: 8px 16px;
    border: 2px solid #e9ecef;
    border-radius: 30px;
    background: white;
    color: var(--secondary);
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s;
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

/* Health Score Card */
.health-score-card {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
}

.score-circle {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: 700;
    border: 3px solid white;
}

.score-info {
    flex: 1;
    margin-left: 25px;
}

.score-info h3 {
    font-size: 1.3rem;
    margin-bottom: 5px;
}

.score-status {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.score-factors {
    font-size: 0.9rem;
    opacity: 0.9;
}

/* Alerts Section */
.alerts-section {
    margin-bottom: 25px;
}

.alert-item {
    background: white;
    border-radius: 12px;
    padding: 15px 20px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-left: 4px solid;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.alert-item.info {
    border-left-color: var(--info);
    background: #eff6ff;
}

.alert-item.warning {
    border-left-color: var(--warning);
    background: #fef3c7;
}

.alert-item.danger {
    border-left-color: var(--danger);
    background: #fee2e2;
}

.alert-icon {
    font-size: 1.5rem;
}

.alert-item.info .alert-icon { color: var(--info); }
.alert-item.warning .alert-icon { color: var(--warning); }
.alert-item.danger .alert-icon { color: var(--danger); }

.alert-content {
    flex: 1;
}

.alert-content p {
    margin: 0;
    font-weight: 500;
}

.alert-time {
    font-size: 0.8rem;
    opacity: 0.8;
}

.alert-dismiss {
    background: none;
    border: none;
    color: var(--secondary);
    cursor: pointer;
    padding: 5px;
}

/* Current Status Cards */
.current-status {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.status-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border: 1px solid #e9ecef;
}

.status-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
}

.status-icon.primary { background: #d1fae5; color: var(--primary); }
.status-icon.success { background: #d1fae5; color: var(--success); }
.status-icon.warning { background: #fee2e2; color: var(--danger); }
.status-icon.info { background: #dbeafe; color: var(--info); }

.status-info {
    flex: 1;
}

.status-label {
    font-size: 0.8rem;
    color: var(--secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.status-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark);
    line-height: 1.2;
}

.status-trend {
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}

.trend-up { color: var(--danger); }
.trend-down { color: var(--success); }
.trend-stable { color: var(--secondary); }

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-item {
    background: white;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.stat-item h4 {
    font-size: 0.9rem;
    color: var(--secondary);
    margin-bottom: 10px;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 5px;
}

.stat-compare {
    font-size: 0.8rem;
}

/* Charts Grid */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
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
    color: var(--dark);
}

.chart-header h5 i {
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

/* Goals Section */
.goals-section {
    margin-bottom: 30px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-header h3 {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--dark);
    margin: 0;
}

.section-header h3 i {
    color: var(--primary);
    margin-right: 8px;
}

.btn-add {
    background: var(--primary);
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.btn-add:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.goals-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.goal-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border: 1px solid #e9ecef;
}

.goal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.goal-type {
    background: #d1fae5;
    color: var(--primary);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.goal-progress {
    margin-bottom: 15px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
    font-size: 0.85rem;
}

.progress-bar {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: var(--primary);
    border-radius: 4px;
    transition: width 0.3s;
}

.goal-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.8rem;
    color: var(--secondary);
}

/* Symptoms Section */
.symptoms-card {
    background: white;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}

.symptoms-list {
    margin-top: 15px;
}

.symptom-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px;
    border-bottom: 1px solid #e9ecef;
}

.symptom-item:last-child {
    border-bottom: none;
}

.symptom-severity {
    width: 60px;
    text-align: center;
}

.severity-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.severity-badge.mild { background: #d1fae5; color: #065f46; }
.severity-badge.moderate { background: #fef3c7; color: #92400e; }
.severity-badge.severe { background: #fee2e2; color: #991b1b; }

.symptom-info {
    flex: 1;
}

.symptom-name {
    font-weight: 600;
    margin-bottom: 3px;
}

.symptom-meta {
    font-size: 0.8rem;
    color: var(--secondary);
}

/* Badges Section */
.badges-section {
    margin-top: 30px;
}

.badges-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
    margin-top: 15px;
}

.badge-item {
    background: white;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    transition: all 0.3s;
}

.badge-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.15);
}

.badge-icon {
    width: 50px;
    height: 50px;
    background: #d1fae5;
    border-radius: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    color: var(--primary);
    font-size: 1.5rem;
}

.badge-item h6 {
    font-size: 0.85rem;
    margin-bottom: 5px;
}

.badge-date {
    font-size: 0.7rem;
    color: var(--secondary);
}

/* Quick Actions */
.quick-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.action-btn {
    flex: 1;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    text-decoration: none;
    color: var(--dark);
    transition: all 0.3s;
    min-width: 150px;
}

.action-btn:hover {
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.1);
}

.action-btn i {
    font-size: 1.5rem;
    color: var(--primary);
    margin-bottom: 8px;
    display: block;
}

.action-btn span {
    font-size: 0.9rem;
    font-weight: 500;
}

/* Alert */
.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-info {
    background: #d1ecf1;
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

.alert-link {
    color: #0c5460;
    font-weight: 600;
}

/* Text utilities */
.text-primary { color: var(--primary); }
.text-success { color: var(--success); }
.text-danger { color: var(--danger); }
.text-warning { color: var(--warning); }
.text-muted { color: var(--secondary); }

/* Responsive */
@media (max-width: 1200px) {
    .current-status,
    .stats-grid,
    .goals-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .badges-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .charts-grid {
        grid-template-columns: 1fr;
    }
    
    .current-status,
    .stats-grid,
    .goals-grid,
    .badges-grid {
        grid-template-columns: 1fr;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .range-selector {
        width: 100%;
        overflow-x: auto;
        padding-bottom: 5px;
    }
    
    .health-score-card {
        flex-direction: column;
        text-align: center;
    }
    
    .score-info {
        margin-left: 0;
        margin-top: 15px;
    }
}
</style>

<div class="progress-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-line"></i>
            Health Progress Dashboard
        </h1>
        <div class="range-selector">
            <a href="?range=7" class="range-btn <?php echo $range == 7 ? 'active' : ''; ?>">7 Days</a>
            <a href="?range=30" class="range-btn <?php echo $range == 30 ? 'active' : ''; ?>">30 Days</a>
            <a href="?range=90" class="range-btn <?php echo $range == 90 ? 'active' : ''; ?>">90 Days</a>
            <a href="?range=365" class="range-btn <?php echo $range == 365 ? 'active' : ''; ?>">1 Year</a>
        </div>
    </div>

    <!-- Health Score Card -->
    <?php if ($health_score): ?>
    <div class="health-score-card">
        <div class="score-circle"><?php echo $health_score['score']; ?></div>
        <div class="score-info">
            <h3>Your Health Score</h3>
            <span class="score-status" style="background: <?php echo $health_score['color']; ?>20; color: <?php echo $health_score['color']; ?>">
                <?php echo $health_score['status']; ?>
            </span>
            <?php if (!empty($health_score['factors'])): ?>
                <div class="score-factors">
                    <small>Factors: <?php echo implode(', ', array_slice($health_score['factors'], 0, 2)); ?></small>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Health Alerts -->
    <?php if ($alerts_result && mysqli_num_rows($alerts_result) > 0): ?>
    <div class="alerts-section">
        <?php while($alert = mysqli_fetch_assoc($alerts_result)): ?>
            <div class="alert-item <?php echo $alert['alert_severity']; ?>">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="alert-content">
                    <p><?php echo $alert['alert_message']; ?></p>
                    <span class="alert-time"><?php echo timeAgo($alert['created_at']); ?></span>
                </div>
                <button class="alert-dismiss" onclick="dismissAlert(<?php echo $alert['id']; ?>)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <!-- Current Health Status -->
    <?php if ($latest): ?>
    <div class="current-status">
        <?php if (!empty($latest['blood_pressure_systolic']) && !empty($latest['blood_pressure_diastolic'])): ?>
        <div class="status-card">
            <div class="status-icon primary">
                <i class="fas fa-heartbeat"></i>
            </div>
            <div class="status-info">
                <div class="status-label">Blood Pressure</div>
                <div class="status-value"><?php echo $latest['blood_pressure_systolic']; ?>/<?php echo $latest['blood_pressure_diastolic']; ?></div>
                <div class="status-trend <?php 
                    echo $latest['blood_pressure_systolic'] > 130 ? 'trend-up' : 
                        ($latest['blood_pressure_systolic'] < 110 ? 'trend-down' : 'trend-stable'); 
                ?>">
                    <?php if ($latest['blood_pressure_systolic'] > 130): ?>
                        <i class="fas fa-arrow-up"></i> Elevated
                    <?php elseif ($latest['blood_pressure_systolic'] < 110): ?>
                        <i class="fas fa-arrow-down"></i> Low
                    <?php else: ?>
                        <i class="fas fa-minus"></i> Normal
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($latest['heart_rate'])): ?>
        <div class="status-card">
            <div class="status-icon success">
                <i class="fas fa-heart"></i>
            </div>
            <div class="status-info">
                <div class="status-label">Heart Rate</div>
                <div class="status-value"><?php echo $latest['heart_rate']; ?> bpm</div>
                <div class="status-trend <?php 
                    echo $latest['heart_rate'] > 100 ? 'trend-up' : 
                        ($latest['heart_rate'] < 60 ? 'trend-down' : 'trend-stable'); 
                ?>">
                    <?php if ($latest['heart_rate'] > 100): ?>
                        <i class="fas fa-arrow-up"></i> High
                    <?php elseif ($latest['heart_rate'] < 60): ?>
                        <i class="fas fa-arrow-down"></i> Low
                    <?php else: ?>
                        <i class="fas fa-check-circle"></i> Normal
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($latest['weight'])): ?>
        <div class="status-card">
            <div class="status-icon warning">
                <i class="fas fa-weight-scale"></i>
            </div>
            <div class="status-info">
                <div class="status-label">Weight</div>
                <div class="status-value"><?php echo $latest['weight']; ?> kg</div>
                <?php if ($stats['weight_change'] != 0): ?>
                <div class="status-trend <?php echo $stats['weight_change'] > 0 ? 'trend-up' : 'trend-down'; ?>">
                    <i class="fas fa-arrow-<?php echo $stats['weight_change'] > 0 ? 'up' : 'down'; ?>"></i>
                    <?php echo abs($stats['weight_change']); ?> kg change
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($latest['blood_sugar'])): ?>
        <div class="status-card">
            <div class="status-icon info">
                <i class="fas fa-droplet"></i>
            </div>
            <div class="status-info">
                <div class="status-label">Blood Sugar</div>
                <div class="status-value"><?php echo $latest['blood_sugar']; ?> mg/dL</div>
                <div class="status-trend <?php 
                    echo $latest['blood_sugar'] > 140 ? 'trend-up' : 
                        ($latest['blood_sugar'] < 70 ? 'trend-down' : 'trend-stable'); 
                ?>">
                    <?php if ($latest['blood_sugar'] > 140): ?>
                        <i class="fas fa-arrow-up"></i> High
                    <?php elseif ($latest['blood_sugar'] < 70): ?>
                        <i class="fas fa-arrow-down"></i> Low
                    <?php else: ?>
                        <i class="fas fa-check-circle"></i> Normal
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Statistics Summary -->
    <?php if ($stats['total_readings'] > 0): ?>
    <div class="stats-grid">
        <div class="stat-item">
            <h4>Total Readings</h4>
            <div class="stat-number"><?php echo $stats['total_readings']; ?></div>
        </div>
        
        <div class="stat-item">
            <h4>Avg Weight</h4>
            <div class="stat-number"><?php echo $stats['avg_weight']; ?> kg</div>
            <?php if ($stats['weight_change'] != 0): ?>
            <div class="stat-compare <?php echo $stats['weight_change'] > 0 ? 'text-danger' : 'text-success'; ?>">
                <?php echo $stats['weight_change'] > 0 ? '+' : ''; ?><?php echo $stats['weight_change']; ?> kg change
            </div>
            <?php endif; ?>
        </div>
        
        <div class="stat-item">
            <h4>Avg BP</h4>
            <div class="stat-number"><?php echo $stats['avg_bp_systolic']; ?> mmHg</div>
        </div>
        
        <div class="stat-item">
            <h4>Avg Heart Rate</h4>
            <div class="stat-number"><?php echo $stats['avg_heart_rate']; ?> bpm</div>
        </div>
    </div>
    <?php endif; ?>

    

    <!-- Charts Section -->
    <?php if (!empty($chart_labels)): ?>
    <div class="charts-grid">
        <!-- Blood Pressure Chart -->
        <div class="chart-card">
            <div class="chart-header">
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

        <!-- Weight Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-weight-scale"></i> Weight Trend</h5>
            </div>
            <div class="chart-body">
                <canvas id="weightChart"></canvas>
            </div>
        </div>

        <!-- Heart Rate Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-heart"></i> Heart Rate Trend</h5>
            </div>
            <div class="chart-body">
                <canvas id="heartRateChart"></canvas>
            </div>
        </div>

        <!-- Blood Sugar Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-droplet"></i> Blood Sugar Trend</h5>
            </div>
            <div class="chart-body">
                <canvas id="bloodSugarChart"></canvas>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Health Goals Section -->
    <div class="goals-section">
        <div class="section-header">
            <h3><i class="fas fa-bullseye"></i> Your Health Goals</h3>
            <a href="add-goal.php" class="btn-add">
                <i class="fas fa-plus"></i> Add New Goal
            </a>
        </div>

        <?php if ($goals_result && mysqli_num_rows($goals_result) > 0): ?>
        <div class="goals-grid">
            <?php while($goal = mysqli_fetch_assoc($goals_result)): 
                $progress = $goal['target_value'] > 0 ? 
                    min(100, ($goal['current_value'] / $goal['target_value']) * 100) : 0;
            ?>
                <div class="goal-card">
                    <div class="goal-header">
                        <span class="goal-type"><?php echo ucfirst($goal['goal_type']); ?></span>
                        <?php if ($goal['target_date']): ?>
                        <span class="goal-deadline">Due: <?php echo date('d M', strtotime($goal['target_date'])); ?></span>
                        <?php endif; ?>
                    </div>
                    <h5><?php echo $goal['goal_name']; ?></h5>
                    <div class="goal-progress">
                        <div class="progress-label">
                            <span>Current: <?php echo $goal['current_value']; ?> <?php echo $goal['unit']; ?></span>
                            <span>Target: <?php echo $goal['target_value']; ?> <?php echo $goal['unit']; ?></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $progress; ?>%"></div>
                        </div>
                    </div>
                    <div class="goal-footer">
                        <span><?php echo round($progress); ?>% Complete</span>
                        <a href="update-goal.php?id=<?php echo $goal['id']; ?>" class="text-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            You haven't set any health goals yet. <a href="add-goal.php" class="alert-link">Set your first goal</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Recent Symptoms -->
    <div class="symptoms-card">
        <div class="section-header">
            <h3><i class="fas fa-notes-medical"></i> Recent Symptoms</h3>
            <a href="log-symptom.php" class="btn-add">
                <i class="fas fa-plus"></i> Log Symptom
            </a>
        </div>

        <?php if ($symptoms_result && mysqli_num_rows($symptoms_result) > 0): ?>
        <div class="symptoms-list">
            <?php while($symptom = mysqli_fetch_assoc($symptoms_result)): ?>
                <div class="symptom-item">
                    <div class="symptom-severity">
                        <span class="severity-badge <?php echo $symptom['severity']; ?>">
                            <?php echo ucfirst($symptom['severity']); ?>
                        </span>
                    </div>
                    <div class="symptom-info">
                        <div class="symptom-name"><?php echo $symptom['symptom_name']; ?></div>
                        <div class="symptom-meta">
                            <i class="far fa-calendar"></i> <?php echo date('d M Y', strtotime($symptom['recorded_date'])); ?>
                            <?php if (!empty($symptom['duration'])): ?>
                                · <i class="far fa-clock"></i> <?php echo $symptom['duration']; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="symptom-details.php?id=<?php echo $symptom['id']; ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <p class="text-muted text-center py-3">No symptoms logged yet.</p>
        <?php endif; ?>
    </div>

    <!-- Achievement Badges -->
    <?php if ($badges_result && mysqli_num_rows($badges_result) > 0): ?>
    <div class="badges-section">
        <h3><i class="fas fa-medal"></i> Your Achievements</h3>
        <div class="badges-grid">
            <?php while($badge = mysqli_fetch_assoc($badges_result)): ?>
                <div class="badge-item" title="<?php echo htmlspecialchars($badge['description'] ?? ''); ?>">
                    <div class="badge-icon">
                        <i class="fas <?php echo $badge['badge_icon'] ?? 'fa-medal'; ?>"></i>
                    </div>
                    <h6><?php echo $badge['badge_name']; ?></h6>
                    <div class="badge-date"><?php echo date('d M Y', strtotime($badge['achieved_date'])); ?></div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="log-progress.php" class="action-btn">
            <i class="fas fa-pen"></i>
            <span>Log Today's Readings</span>
        </a>
        <a href="log-symptom.php" class="action-btn">
            <i class="fas fa-notes-medical"></i>
            <span>Log Symptom</span>
        </a>
        <a href="medication-tracker.php" class="action-btn">
            <i class="fas fa-pills"></i>
            <span>Track Medication</span>
        </a>
        <a href="progress-reports.php" class="action-btn">
            <i class="fas fa-file-pdf"></i>
            <span>Generate Report</span>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($chart_labels)): ?>
    // Blood Pressure Chart
    new Chart(document.getElementById('bpChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Systolic',
                data: <?php echo json_encode($chart_bp_systolic); ?>,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }, {
                label: 'Diastolic',
                data: <?php echo json_encode($chart_bp_diastolic); ?>,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }
            }
        }
    });

    // Weight Chart
    new Chart(document.getElementById('weightChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Weight (kg)',
                data: <?php echo json_encode($chart_weight); ?>,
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
            plugins: { legend: { display: false } }
        }
    });

    // Heart Rate Chart
    new Chart(document.getElementById('heartRateChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Heart Rate (bpm)',
                data: <?php echo json_encode($chart_heart_rate); ?>,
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
            plugins: { legend: { display: false } }
        }
    });

    // Blood Sugar Chart
    new Chart(document.getElementById('bloodSugarChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Blood Sugar (mg/dL)',
                data: <?php echo json_encode($chart_blood_sugar); ?>,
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
            plugins: { legend: { display: false } }
        }
    });
<?php endif; ?>

// Dismiss alert
function dismissAlert(alertId) {
    fetch('dismiss-alert.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'alert_id=' + alertId
    }).then(() => {
        location.reload();
    });
}
</script>

<?php include '../includes/patient-footer.php'; ?>