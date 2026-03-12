<?php
$page_title = 'Health Correlations';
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

// Get all progress data for correlation analysis
$sql = "SELECT * FROM patient_progress 
        WHERE patient_id = $patient_id 
        AND recorded_date BETWEEN '$start_date' AND '$end_date'
        ORDER BY recorded_date ASC";
$result = mysqli_query($conn, $sql);

$readings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $readings[] = $row;
}

// ========== CORRELATION FUNCTIONS ==========

/**
 * Calculate Pearson correlation coefficient
 * Returns value between -1 and 1
 */
function calculateCorrelation($x, $y) {
    $n = count($x);
    if ($n < 3) return 0; // Need at least 3 points for meaningful correlation
    
    $sum_x = array_sum($x);
    $sum_y = array_sum($y);
    $sum_xy = 0;
    $sum_x2 = 0;
    $sum_y2 = 0;
    
    for ($i = 0; $i < $n; $i++) {
        $sum_xy += $x[$i] * $y[$i];
        $sum_x2 += $x[$i] * $x[$i];
        $sum_y2 += $y[$i] * $y[$i];
    }
    
    $numerator = $n * $sum_xy - $sum_x * $sum_y;
    $denominator = sqrt(($n * $sum_x2 - $sum_x * $sum_x) * ($n * $sum_y2 - $sum_y * $sum_y));
    
    return $denominator == 0 ? 0 : $numerator / $denominator;
}

/**
 * Get correlation strength description
 */
function getCorrelationStrength($r) {
    $abs_r = abs($r);
    if ($abs_r < 0.3) return 'Weak';
    if ($abs_r < 0.5) return 'Moderate';
    if ($abs_r < 0.7) return 'Strong';
    return 'Very Strong';
}

/**
 * Get correlation color based on strength and direction
 */
function getCorrelationColor($r) {
    $abs_r = abs($r);
    if ($abs_r < 0.3) return '#6c757d'; // Gray - weak
    if ($r > 0) {
        // Positive correlation
        if ($abs_r < 0.5) return '#f59e0b'; // Orange - moderate positive
        if ($abs_r < 0.7) return '#f97316'; // Dark orange - strong positive
        return '#ef4444'; // Red - very strong positive (bad for BP/weight)
    } else {
        // Negative correlation
        if ($abs_r < 0.5) return '#3b82f6'; // Blue - moderate negative
        if ($abs_r < 0.7) return '#10b981'; // Green - strong negative
        return '#10b981'; // Green - very strong negative (good for BP/weight)
    }
}

/**
 * Get insight description based on correlation
 */
function getCorrelationInsight($metric1, $metric2, $r, $avg1 = null, $avg2 = null) {
    $strength = getCorrelationStrength($r);
    $direction = $r > 0 ? 'positive' : 'negative';
    
    $insights = [
        'bp_weight' => [
            'positive' => 'When your weight increases, your blood pressure tends to increase. Weight management may help control BP.',
            'negative' => 'When your weight decreases, your blood pressure improves. Keep up the good work!'
        ],
        'bp_exercise' => [
            'positive' => 'Higher exercise days are associated with higher BP readings (possibly due to measuring after exercise).',
            'negative' => 'Regular exercise is helping to lower your blood pressure. Great job!'
        ],
        'hr_exercise' => [
            'positive' => 'Your heart rate increases on exercise days (normal response to physical activity).',
            'negative' => 'Resting heart rate is lower on exercise days, indicating good cardiovascular fitness.'
        ],
        'sleep_bp' => [
            'positive' => 'More sleep is associated with higher BP. Consider sleep quality rather than quantity.',
            'negative' => 'Adequate sleep helps maintain healthy blood pressure levels.'
        ],
        'sleep_hr' => [
            'positive' => 'Longer sleep may be increasing your resting heart rate.',
            'negative' => 'Good sleep helps maintain a healthy resting heart rate.'
        ],
        'weight_sugar' => [
            'positive' => 'Weight gain may be affecting your blood sugar levels.',
            'negative' => 'Weight loss is helping control your blood sugar. Excellent progress!'
        ]
    ];
    
    $key = $metric1 . '_' . $metric2;
    
    if (isset($insights[$key][$direction])) {
        return $insights[$key][$direction];
    }
    
    // Default insights
    if ($direction == 'positive') {
        return "There's a {$strength} positive relationship: as {$metric1} increases, {$metric2} tends to increase.";
    } else {
        return "There's a {$strength} inverse relationship: as {$metric1} increases, {$metric2} tends to decrease.";
    }
}

// ========== ANALYZE CORRELATIONS ==========

$correlations = [];

// Only proceed if we have enough data
if (count($readings) >= 5) {
    
    // 1. Blood Pressure vs Weight
    $bp_weight_data = array_filter($readings, function($r) {
        return !empty($r['blood_pressure_systolic']) && !empty($r['weight']);
    });
    
    if (count($bp_weight_data) >= 5) {
        $bp_vals = [];
        $weight_vals = [];
        $dates = [];
        
        foreach ($bp_weight_data as $r) {
            $bp_vals[] = $r['blood_pressure_systolic'];
            $weight_vals[] = $r['weight'];
            $dates[] = $r['recorded_date'];
        }
        
        $r = calculateCorrelation($bp_vals, $weight_vals);
        
        $correlations[] = [
            'id' => 'bp_weight',
            'metric1' => 'Blood Pressure',
            'metric2' => 'Weight',
            'icon1' => 'fa-heartbeat',
            'icon2' => 'fa-weight-scale',
            'values1' => $bp_vals,
            'values2' => $weight_vals,
            'dates' => $dates,
            'correlation' => $r,
            'strength' => getCorrelationStrength($r),
            'color' => getCorrelationColor($r),
            'insight' => getCorrelationInsight('bp', 'weight', $r),
            'recommendation' => $r > 0.5 ? 'Consider weight management to help control blood pressure' : 'Your weight and BP relationship is well managed'
        ];
    }
    
    // 2. Heart Rate vs Exercise
    $hr_exercise_data = array_filter($readings, function($r) {
        return !empty($r['heart_rate']) && isset($r['exercise_minutes']) && $r['exercise_minutes'] > 0;
    });
    
    if (count($hr_exercise_data) >= 5) {
        $hr_vals = [];
        $exercise_vals = [];
        $dates = [];
        
        foreach ($hr_exercise_data as $r) {
            $hr_vals[] = $r['heart_rate'];
            $exercise_vals[] = $r['exercise_minutes'];
            $dates[] = $r['recorded_date'];
        }
        
        $r = calculateCorrelation($hr_vals, $exercise_vals);
        
        $correlations[] = [
            'id' => 'hr_exercise',
            'metric1' => 'Heart Rate',
            'metric2' => 'Exercise',
            'icon1' => 'fa-heart',
            'icon2' => 'fa-running',
            'values1' => $hr_vals,
            'values2' => $exercise_vals,
            'dates' => $dates,
            'correlation' => $r,
            'strength' => getCorrelationStrength($r),
            'color' => getCorrelationColor($r),
            'insight' => getCorrelationInsight('hr', 'exercise', $r),
            'recommendation' => $r < -0.3 ? 'Exercise is effectively lowering your heart rate' : 'Consistent exercise may help lower resting heart rate'
        ];
    }
    
    // 3. Sleep vs Blood Pressure
    $sleep_bp_data = array_filter($readings, function($r) {
        return !empty($r['sleep_hours']) && !empty($r['blood_pressure_systolic']);
    });
    
    if (count($sleep_bp_data) >= 5) {
        $sleep_vals = [];
        $bp_vals = [];
        $dates = [];
        
        foreach ($sleep_bp_data as $r) {
            $sleep_vals[] = $r['sleep_hours'];
            $bp_vals[] = $r['blood_pressure_systolic'];
            $dates[] = $r['recorded_date'];
        }
        
        $r = calculateCorrelation($sleep_vals, $bp_vals);
        
        $correlations[] = [
            'id' => 'sleep_bp',
            'metric1' => 'Sleep',
            'metric2' => 'Blood Pressure',
            'icon1' => 'fa-bed',
            'icon2' => 'fa-heartbeat',
            'values1' => $sleep_vals,
            'values2' => $bp_vals,
            'dates' => $dates,
            'correlation' => $r,
            'strength' => getCorrelationStrength($r),
            'color' => getCorrelationColor($r),
            'insight' => getCorrelationInsight('sleep', 'bp', $r),
            'recommendation' => $r > 0.3 ? 'Aim for 7-9 hours of quality sleep' : 'Your sleep and BP relationship is healthy'
        ];
    }
    
    // 4. Blood Sugar vs Weight
    $sugar_weight_data = array_filter($readings, function($r) {
        return !empty($r['blood_sugar']) && !empty($r['weight']);
    });
    
    if (count($sugar_weight_data) >= 5) {
        $sugar_vals = [];
        $weight_vals = [];
        $dates = [];
        
        foreach ($sugar_weight_data as $r) {
            $sugar_vals[] = $r['blood_sugar'];
            $weight_vals[] = $r['weight'];
            $dates[] = $r['recorded_date'];
        }
        
        $r = calculateCorrelation($sugar_vals, $weight_vals);
        
        $correlations[] = [
            'id' => 'weight_sugar',
            'metric1' => 'Weight',
            'metric2' => 'Blood Sugar',
            'icon1' => 'fa-weight-scale',
            'icon2' => 'fa-droplet',
            'values1' => $weight_vals,
            'values2' => $sugar_vals,
            'dates' => $dates,
            'correlation' => $r,
            'strength' => getCorrelationStrength($r),
            'color' => getCorrelationColor($r),
            'insight' => getCorrelationInsight('weight', 'sugar', $r),
            'recommendation' => $r > 0.4 ? 'Weight management may help control blood sugar' : 'Good weight and blood sugar management'
        ];
    }
    
    // 5. Exercise vs Sleep Quality (if both exist)
    $exercise_sleep_data = array_filter($readings, function($r) {
        return isset($r['exercise_minutes']) && !empty($r['sleep_hours']);
    });
    
    if (count($exercise_sleep_data) >= 5) {
        $exercise_vals = [];
        $sleep_vals = [];
        $dates = [];
        
        foreach ($exercise_sleep_data as $r) {
            $exercise_vals[] = $r['exercise_minutes'];
            $sleep_vals[] = $r['sleep_hours'];
            $dates[] = $r['recorded_date'];
        }
        
        $r = calculateCorrelation($exercise_vals, $sleep_vals);
        
        $correlations[] = [
            'id' => 'exercise_sleep',
            'metric1' => 'Exercise',
            'metric2' => 'Sleep',
            'icon1' => 'fa-running',
            'icon2' => 'fa-bed',
            'values1' => $exercise_vals,
            'values2' => $sleep_vals,
            'dates' => $dates,
            'correlation' => $r,
            'strength' => getCorrelationStrength($r),
            'color' => getCorrelationColor($r),
            'insight' => $r > 0 ? 'Exercise may be improving your sleep quality' : 'Exercise timing might affect sleep - try exercising earlier',
            'recommendation' => 'Aim for morning exercise for better sleep'
        ];
    }
    
    // 6. Water Intake vs Blood Pressure (if water data exists)
    $water_bp_data = array_filter($readings, function($r) {
        return !empty($r['water_intake']) && !empty($r['blood_pressure_systolic']);
    });
    
    if (count($water_bp_data) >= 5) {
        $water_vals = [];
        $bp_vals = [];
        $dates = [];
        
        foreach ($water_bp_data as $r) {
            $water_vals[] = $r['water_intake'];
            $bp_vals[] = $r['blood_pressure_systolic'];
            $dates[] = $r['recorded_date'];
        }
        
        $r = calculateCorrelation($water_vals, $bp_vals);
        
        $correlations[] = [
            'id' => 'water_bp',
            'metric1' => 'Water Intake',
            'metric2' => 'Blood Pressure',
            'icon1' => 'fa-water',
            'icon2' => 'fa-heartbeat',
            'values1' => $water_vals,
            'values2' => $bp_vals,
            'dates' => $dates,
            'correlation' => $r,
            'strength' => getCorrelationStrength($r),
            'color' => getCorrelationColor($r),
            'insight' => $r < 0 ? 'Drinking more water may help lower blood pressure' : 'Hydration levels affect your blood pressure',
            'recommendation' => 'Aim for 8 glasses (2L) of water daily'
        ];
    }
}

// Sort correlations by absolute strength (strongest first)
usort($correlations, function($a, $b) {
    return abs($b['correlation']) <=> abs($a['correlation']);
});

// Get patient name for display
$patient_sql = "SELECT full_name FROM users WHERE id = $patient_id";
$patient_result = mysqli_query($conn, $patient_sql);
$patient = mysqli_fetch_assoc($patient_result);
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
    --purple: #8b5cf6;
    --orange: #f97316;
}

.correlations-page {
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
    border-left: 5px solid var(--purple);
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
}

.page-title i {
    color: var(--purple);
    margin-right: 12px;
    background: rgba(139, 92, 246, 0.1);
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
    border-color: var(--purple);
    color: var(--purple);
}

.range-btn.active {
    background: var(--purple);
    border-color: var(--purple);
    color: white;
}

/* Stats Card */
.stats-card {
    background: linear-gradient(135deg, var(--purple), #7c3aed);
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 5px 20px rgba(139, 92, 246, 0.3);
}

.stats-info h3 {
    font-size: 1.3rem;
    margin-bottom: 5px;
}

.stats-badge {
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.9rem;
    display: inline-block;
}

.stats-number {
    font-size: 2.5rem;
    font-weight: 700;
}

/* Correlation Grid */
.correlations-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    margin-bottom: 30px;
}

.correlation-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #e9ecef;
}

.correlation-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.correlation-header {
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    gap: 15px;
}

.correlation-icon {
    width: 50px;
    height: 50px;
    border-radius: 15px;
    background: rgba(139, 92, 246, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--purple);
    font-size: 1.5rem;
}

.correlation-title h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.correlation-title p {
    margin: 5px 0 0;
    font-size: 0.8rem;
    color: var(--secondary);
}

.correlation-body {
    padding: 20px;
}

.metric-pair {
    display: flex;
    align-items: center;
    justify-content: space-around;
    margin-bottom: 20px;
}

.metric {
    text-align: center;
}

.metric-icon {
    width: 60px;
    height: 60px;
    border-radius: 30px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 1.8rem;
}

.metric-name {
    font-weight: 600;
    margin-bottom: 5px;
}

.metric-range {
    font-size: 0.8rem;
    color: var(--secondary);
}

.correlation-value {
    font-size: 2rem;
    font-weight: 700;
    padding: 0 15px;
}

.correlation-strength {
    text-align: center;
    margin-bottom: 15px;
}

.strength-badge {
    display: inline-block;
    padding: 5px 20px;
    border-radius: 30px;
    font-size: 0.9rem;
    font-weight: 600;
    color: white;
}

.correlation-bar-container {
    height: 10px;
    background: #e9ecef;
    border-radius: 5px;
    margin: 15px 0;
    position: relative;
}

.correlation-bar {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #ef4444);
    border-radius: 5px;
    width: 0%;
    transition: width 0.3s;
}

.correlation-marker {
    position: absolute;
    top: -5px;
    width: 20px;
    height: 20px;
    background: white;
    border: 3px solid;
    border-radius: 50%;
    transform: translateX(-50%);
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.insight-box {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 15px;
    margin: 15px 0;
    border-left: 4px solid;
}

.insight-box i {
    margin-right: 8px;
    font-size: 1.1rem;
}

.insight-text {
    font-size: 0.9rem;
    line-height: 1.5;
    color: var(--dark);
}

.recommendation-box {
    background: #ecfdf5;
    border-radius: 10px;
    padding: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #d1fae5;
}

.recommendation-box i {
    color: var(--primary);
    font-size: 1.2rem;
}

.recommendation-text {
    font-size: 0.85rem;
    color: #065f46;
}

/* Scatter Plot */
.scatter-plot {
    margin-top: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
}

.plot-title {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 15px;
    color: var(--dark);
}

.plot-container {
    display: flex;
    align-items: flex-end;
    justify-content: center;
    height: 150px;
    position: relative;
    margin-bottom: 20px;
}

.plot-point {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--purple);
    position: absolute;
    transform: translate(-50%, 50%);
    opacity: 0.7;
    transition: all 0.2s;
}

.plot-point:hover {
    width: 12px;
    height: 12px;
    opacity: 1;
    z-index: 10;
    cursor: pointer;
}

.plot-axis {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    height: 1px;
    background: #dee2e6;
}

.plot-axis::before {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 1px;
    height: 100%;
    background: #dee2e6;
}

.plot-labels {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
    font-size: 0.7rem;
    color: var(--secondary);
}

/* No Data State */
.no-data-card {
    background: white;
    border-radius: 20px;
    padding: 60px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.no-data-card i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.no-data-card h3 {
    margin-bottom: 10px;
    color: var(--dark);
}

.no-data-card p {
    color: var(--secondary);
    margin-bottom: 20px;
}

/* Explanation Card */
.explanation-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-top: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 4px solid var(--info);
}

.explanation-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 15px;
    color: var(--dark);
}

.explanation-title i {
    color: var(--info);
    margin-right: 8px;
}

.explanation-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.explanation-item {
    text-align: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
}

.explanation-item .color-box {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    margin: 0 auto 10px;
}

.explanation-item h6 {
    margin-bottom: 5px;
}

.explanation-item p {
    font-size: 0.8rem;
    color: var(--secondary);
}

/* Responsive */
@media (max-width: 1200px) {
    .correlations-grid {
        grid-template-columns: 1fr;
    }
    
    .explanation-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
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
    
    .stats-card {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .explanation-grid {
        grid-template-columns: 1fr;
    }
    
    .correlation-header {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<div class="correlations-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-link"></i>
            Health Correlations
        </h1>
        <div class="range-selector">
            <a href="?range=30" class="range-btn <?php echo $range == 30 ? 'active' : ''; ?>">30 Days</a>
            <a href="?range=90" class="range-btn <?php echo $range == 90 ? 'active' : ''; ?>">90 Days</a>
            <a href="?range=180" class="range-btn <?php echo $range == 180 ? 'active' : ''; ?>">6 Months</a>
            <a href="?range=365" class="range-btn <?php echo $range == 365 ? 'active' : ''; ?>">1 Year</a>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="stats-card">
        <div class="stats-info">
            <h3>Correlation Analysis</h3>
            <span class="stats-badge">
                <i class="fas fa-database me-1"></i> 
                <?php echo count($readings); ?> data points
            </span>
            <p class="mt-2 mb-0">
                <i class="fas fa-chart-line me-1"></i>
                Last <?php echo $range; ?> days
            </p>
        </div>
        <div class="stats-number">
            <?php echo count($correlations); ?> 
            <small style="font-size: 1rem;">relationships</small>
        </div>
    </div>

    <!-- Correlations Grid -->
    <?php if (!empty($correlations)): ?>
        <div class="correlations-grid">
            <?php foreach ($correlations as $corr): 
                $marker_pos = (($corr['correlation'] + 1) / 2) * 100; // Convert -1..1 to 0..100
            ?>
                <div class="correlation-card">
                    <div class="correlation-header">
                        <div class="correlation-icon">
                            <i class="fas <?php echo $corr['icon1']; ?>"></i>
                            <i class="fas fa-arrows-alt-h mx-1" style="font-size: 0.8rem;"></i>
                            <i class="fas <?php echo $corr['icon2']; ?>"></i>
                        </div>
                        <div class="correlation-title">
                            <h4><?php echo $corr['metric1']; ?> vs <?php echo $corr['metric2']; ?></h4>
                            <p>Based on <?php echo count($corr['dates']); ?> paired readings</p>
                        </div>
                    </div>
                    
                    <div class="correlation-body">
                        <!-- Metric Icons with Values -->
                        <div class="metric-pair">
                            <div class="metric">
                                <div class="metric-icon" style="color: #ef4444;">
                                    <i class="fas <?php echo $corr['icon1']; ?>"></i>
                                </div>
                                <div class="metric-name"><?php echo $corr['metric1']; ?></div>
                                <div class="metric-range">
                                    <?php echo round(min($corr['values1']), 1); ?> - <?php echo round(max($corr['values1']), 1); ?>
                                </div>
                            </div>
                            
                            <div class="correlation-value" style="color: <?php echo $corr['color']; ?>;">
                                <?php echo $corr['correlation'] > 0 ? '+' : ''; ?><?php echo round($corr['correlation'], 2); ?>
                            </div>
                            
                            <div class="metric">
                                <div class="metric-icon" style="color: #3b82f6;">
                                    <i class="fas <?php echo $corr['icon2']; ?>"></i>
                                </div>
                                <div class="metric-name"><?php echo $corr['metric2']; ?></div>
                                <div class="metric-range">
                                    <?php echo round(min($corr['values2']), 1); ?> - <?php echo round(max($corr['values2']), 1); ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Correlation Strength Badge -->
                        <div class="correlation-strength">
                            <span class="strength-badge" style="background: <?php echo $corr['color']; ?>;">
                                <?php echo $corr['strength']; ?> <?php echo $corr['correlation'] > 0 ? 'Positive' : 'Negative'; ?> Correlation
                            </span>
                        </div>
                        
                        <!-- Correlation Scale -->
                        <div class="correlation-bar-container">
                            <div class="correlation-bar" style="width: 100%; opacity: 0.2;"></div>
                            <div class="correlation-marker" style="left: <?php echo $marker_pos; ?>%; border-color: <?php echo $corr['color']; ?>;"></div>
                            <div style="display: flex; justify-content: space-between; margin-top: 15px; font-size: 0.7rem; color: var(--secondary);">
                                <span>Strong Negative (-1)</span>
                                <span>No Correlation (0)</span>
                                <span>Strong Positive (+1)</span>
                            </div>
                        </div>
                        
                        <!-- Insight Box -->
                        <div class="insight-box" style="border-left-color: <?php echo $corr['color']; ?>;">
                            <i class="fas fa-lightbulb" style="color: <?php echo $corr['color']; ?>;"></i>
                            <span class="insight-text"><?php echo $corr['insight']; ?></span>
                        </div>
                        
                        <!-- Recommendation -->
                        <div class="recommendation-box">
                            <i class="fas fa-check-circle"></i>
                            <span class="recommendation-text"><?php echo $corr['recommendation']; ?></span>
                        </div>
                        
                        <!-- Mini Scatter Plot -->
                        <?php if (count($corr['values1']) > 3): ?>
                        <div class="scatter-plot">
                            <div class="plot-title">
                                <i class="fas fa-chart-scatter me-1"></i>
                                Data Distribution
                            </div>
                            <div class="plot-container" id="plot-<?php echo $corr['id']; ?>">
                                <?php 
                                $min1 = min($corr['values1']);
                                $max1 = max($corr['values1']);
                                $min2 = min($corr['values2']);
                                $max2 = max($corr['values2']);
                                
                                for ($i = 0; $i < min(20, count($corr['values1'])); $i++):
                                    $x = ($corr['values1'][$i] - $min1) / ($max1 - $min1) * 80 + 10; // 10% to 90%
                                    $y = ($corr['values2'][$i] - $min2) / ($max2 - $min2) * 80 + 10; // 10% to 90%
                                ?>
                                    <div class="plot-point" 
                                         style="left: <?php echo $x; ?>%; bottom: <?php echo $y; ?>%; background: <?php echo $corr['color']; ?>;"
                                         title="Date: <?php echo date('d M Y', strtotime($corr['dates'][$i])); ?>&#013;<?php echo $corr['metric1']; ?>: <?php echo $corr['values1'][$i]; ?>&#013;<?php echo $corr['metric2']; ?>: <?php echo $corr['values2'][$i]; ?>">
                                    </div>
                                <?php endfor; ?>
                                <div class="plot-axis"></div>
                            </div>
                            <div class="plot-labels">
                                <span>Low <?php echo $corr['metric1']; ?></span>
                                <span>High <?php echo $corr['metric1']; ?></span>
                            </div>
                            <div class="text-center mt-2">
                                <small class="text-muted">Each point represents one day's readings</small>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- No Data State -->
        <div class="no-data-card">
            <i class="fas fa-chart-line"></i>
            <h3>Not Enough Data</h3>
            <p>We need at least 5 paired readings to analyze correlations.</p>
            <p class="text-muted">Continue tracking your health regularly to unlock correlation insights.</p>
            <div class="mt-3">
                <a href="log-progress.php" class="btn btn-primary">
                    <i class="fas fa-pen me-2"></i>Log Health Data
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Explanation Card -->
    <div class="explanation-card">
        <h5 class="explanation-title">
            <i class="fas fa-question-circle"></i>
            Understanding Correlations
        </h5>
        <div class="explanation-grid">
            <div class="explanation-item">
                <div class="color-box" style="background: #ef4444;"></div>
                <h6>Strong Positive (+0.7 to +1.0)</h6>
                <p>When one metric increases, the other strongly increases. May indicate a causal relationship.</p>
            </div>
            <div class="explanation-item">
                <div class="color-box" style="background: #f97316;"></div>
                <h6>Moderate Positive (+0.3 to +0.7)</h6>
                <p>Noticeable relationship between the two metrics, but other factors may be involved.</p>
            </div>
            <div class="explanation-item">
                <div class="color-box" style="background: #6c757d;"></div>
                <h6>Weak (-0.3 to +0.3)</h6>
                <p>Little to no relationship between these metrics. They vary independently.</p>
            </div>
            <div class="explanation-item">
                <div class="color-box" style="background: #3b82f6;"></div>
                <h6>Moderate Negative (-0.7 to -0.3)</h6>
                <p>As one metric increases, the other tends to decrease moderately.</p>
            </div>
            <div class="explanation-item">
                <div class="color-box" style="background: #10b981;"></div>
                <h6>Strong Negative (-1.0 to -0.7)</h6>
                <p>Strong inverse relationship. Changes in one reliably predict opposite changes in the other.</p>
            </div>
            <div class="explanation-item">
                <div class="color-box" style="background: #8b5cf6;"></div>
                <h6>⚠️ Important Note</h6>
                <p>Correlation does not imply causation. Other factors may be involved.</p>
            </div>
        </div>
    </div>
</div>

<script>
// Add tooltips for better UX (if you have Bootstrap tooltips enabled)
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            html: true
        });
    });
});
</script>

<?php include '../includes/patient-footer.php'; ?>