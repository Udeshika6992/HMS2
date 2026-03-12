<?php
$page_title = 'Log Health Data';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Check if already logged today
$check_sql = "SELECT id FROM patient_progress 
              WHERE patient_id = $patient_id AND recorded_date = '$today'";
$check_result = mysqli_query($conn, $check_sql);
$already_logged = mysqli_num_rows($check_result) > 0;

// Get existing data for today if any
$existing = null;
if ($already_logged) {
    $existing_sql = "SELECT * FROM patient_progress WHERE patient_id = $patient_id AND recorded_date = '$today'";
    $existing_result = mysqli_query($conn, $existing_sql);
    $existing = mysqli_fetch_assoc($existing_result);
}

// Get patient's health goals for reference
$goals_sql = "SELECT * FROM health_goals 
              WHERE patient_id = $patient_id 
              AND status = 'active'
              ORDER BY target_date ASC";
$goals_result = mysqli_query($conn, $goals_sql);

// Get previous readings for comparison
$previous_sql = "SELECT * FROM patient_progress 
                 WHERE patient_id = $patient_id 
                 AND recorded_date < '$today'
                 ORDER BY recorded_date DESC LIMIT 1";
$previous_result = mysqli_query($conn, $previous_sql);
$previous = mysqli_fetch_assoc($previous_result);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $recorded_date = sanitize($_POST['recorded_date']);
    $bp_systolic = !empty($_POST['bp_systolic']) ? (int)$_POST['bp_systolic'] : 'NULL';
    $bp_diastolic = !empty($_POST['bp_diastolic']) ? (int)$_POST['bp_diastolic'] : 'NULL';
    $heart_rate = !empty($_POST['heart_rate']) ? (int)$_POST['heart_rate'] : 'NULL';
    $weight = !empty($_POST['weight']) ? (float)$_POST['weight'] : 'NULL';
    $temperature = !empty($_POST['temperature']) ? (float)$_POST['temperature'] : 'NULL';
    $blood_sugar = !empty($_POST['blood_sugar']) ? (int)$_POST['blood_sugar'] : 'NULL';
    $oxygen_saturation = !empty($_POST['oxygen_saturation']) ? (int)$_POST['oxygen_saturation'] : 'NULL';
    $mood = !empty($_POST['mood']) ? (int)$_POST['mood'] : 'NULL';
    $exercise_minutes = !empty($_POST['exercise_minutes']) ? (int)$_POST['exercise_minutes'] : 'NULL';
    $sleep_hours = !empty($_POST['sleep_hours']) ? (float)$_POST['sleep_hours'] : 'NULL';
    $water_intake = !empty($_POST['water_intake']) ? (int)$_POST['water_intake'] : 'NULL';
    $steps = !empty($_POST['steps']) ? (int)$_POST['steps'] : 'NULL';
    $notes = sanitize($_POST['notes']);
    
    // Validate date (cannot be in future)
    if (strtotime($recorded_date) > strtotime($today)) {
        $error = 'Cannot log data for future dates';
    } else {
        // Check if entry exists for this date
        $check = mysqli_query($conn, "SELECT id FROM patient_progress WHERE patient_id = $patient_id AND recorded_date = '$recorded_date'");
        
        if (mysqli_num_rows($check) > 0) {
            // Update existing
            $sql = "UPDATE patient_progress SET 
                    blood_pressure_systolic = $bp_systolic,
                    blood_pressure_diastolic = $bp_diastolic,
                    heart_rate = $heart_rate,
                    weight = $weight,
                    temperature = $temperature,
                    blood_sugar = $blood_sugar,
                    oxygen_saturation = $oxygen_saturation,
                    mood = $mood,
                    exercise_minutes = $exercise_minutes,
                    sleep_hours = $sleep_hours,
                    water_intake = $water_intake,
                    steps = $steps,
                    notes = '$notes'
                    WHERE patient_id = $patient_id AND recorded_date = '$recorded_date'";
            $action = 'updated';
        } else {
            // Insert new
            $sql = "INSERT INTO patient_progress 
                    (patient_id, recorded_date, blood_pressure_systolic, blood_pressure_diastolic, 
                     heart_rate, weight, temperature, blood_sugar, oxygen_saturation, 
                     mood, exercise_minutes, sleep_hours, water_intake, steps, notes) 
                    VALUES ($patient_id, '$recorded_date', $bp_systolic, $bp_diastolic, $heart_rate, 
                            $weight, $temperature, $blood_sugar, $oxygen_saturation, 
                            $mood, $exercise_minutes, $sleep_hours, $water_intake, $steps, '$notes')";
            $action = 'logged';
        }
        
        if (mysqli_query($conn, $sql)) {
            // Check for alerts based on new data
            $alerts = checkHealthAlerts($patient_id);
            
            // Check and award badges
            $badges = checkAndAwardBadges($patient_id);
            
            // Prepare success message
            $success_msg = "Health data $action successfully!";
            if (!empty($alerts)) {
                $success_msg .= " " . count($alerts) . " health alert(s) generated.";
            }
            if (!empty($badges)) {
                $success_msg .= " You earned " . count($badges) . " new badge(s)!";
            }
            
            $_SESSION['success'] = $success_msg;
            redirect('progress-dashboard.php');
        } else {
            $error = 'Failed to save data: ' . mysqli_error($conn);
        }
    }
}

// Get normal ranges for reference
$normal_ranges = [
    'bp_systolic' => ['min' => 90, 'max' => 120, 'unit' => 'mmHg'],
    'bp_diastolic' => ['min' => 60, 'max' => 80, 'unit' => 'mmHg'],
    'heart_rate' => ['min' => 60, 'max' => 100, 'unit' => 'bpm'],
    'blood_sugar' => ['min' => 70, 'max' => 140, 'unit' => 'mg/dL'],
    'oxygen' => ['min' => 95, 'max' => 100, 'unit' => '%'],
    'temperature' => ['min' => 97.8, 'max' => 99.1, 'unit' => '°F'],
    'sleep' => ['min' => 7, 'max' => 9, 'unit' => 'hours'],
    'water' => ['min' => 2000, 'max' => 3000, 'unit' => 'ml'],
    'steps' => ['min' => 8000, 'max' => 10000, 'unit' => 'steps']
];
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.log-progress-page {
    padding: 20px;
    max-width: 1000px;
    margin: 0 auto;
}

.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 5px solid #10b981;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1f2937;
}

.page-title i {
    color: #10b981;
    margin-right: 12px;
}

.date-badge {
    background: #f8f9fa;
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 500;
}

.date-badge i {
    color: #10b981;
    margin-right: 8px;
}

/* Progress Cards */
.stats-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-summary-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border-left: 4px solid;
}

.stat-summary-card.blue { border-left-color: #3b82f6; }
.stat-summary-card.green { border-left-color: #10b981; }
.stat-summary-card.orange { border-left-color: #f59e0b; }
.stat-summary-card.purple { border-left-color: #8b5cf6; }

.stat-summary-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-summary-icon.blue { background: #3b82f6; }
.stat-summary-icon.green { background: #10b981; }
.stat-summary-icon.orange { background: #f59e0b; }
.stat-summary-icon.purple { background: #8b5cf6; }

.stat-summary-info h3 {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 5px;
}

.stat-summary-value {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1f2937;
}

.stat-summary-compare {
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    padding: 30px;
    margin-bottom: 30px;
}

.section-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #10b981;
    margin: 25px 0 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e9ecef;
}

.section-title:first-of-type {
    margin-top: 0;
}

.section-title i {
    margin-right: 8px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #4b5563;
    font-size: 0.9rem;
}

.form-group label i {
    color: #10b981;
    margin-right: 5px;
    width: 20px;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s;
    font-size: 0.95rem;
}

.form-control:focus {
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.input-group {
    display: flex;
    align-items: center;
}

.input-group .form-control {
    flex: 1;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.input-group-text {
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-left: none;
    padding: 12px 15px;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    color: #6c757d;
    font-weight: 500;
}

.range-indicator {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-left: 8px;
}

.range-normal {
    background: #d1fae5;
    color: #065f46;
}

.range-high {
    background: #fee2e2;
    color: #991b1b;
}

.range-low {
    background: #fff3cd;
    color: #92400e;
}

.input-hint {
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Mood Selector */
.mood-selector {
    display: flex;
    gap: 10px;
    padding: 10px 0;
}

.mood-option {
    flex: 1;
    text-align: center;
}

.mood-option input[type="radio"] {
    display: none;
}

.mood-option label {
    display: block;
    padding: 12px;
    border-radius: 10px;
    border: 2px solid #e9ecef;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 1.5rem;
}

.mood-option input[type="radio"]:checked + label {
    border-color: #10b981;
    background: #ecfdf5;
    transform: scale(1.05);
}

/* Goals Reference */
.goals-reference {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
}

.goals-reference h6 {
    margin: 0 0 15px 0;
    color: #1f2937;
    font-size: 0.95rem;
}

.goals-reference h6 i {
    color: #f59e0b;
    margin-right: 8px;
}

.goal-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.goal-tag {
    background: white;
    padding: 8px 15px;
    border-radius: 30px;
    font-size: 0.85rem;
    color: #1f2937;
    border: 1px solid #e9ecef;
}

.goal-tag i {
    color: #10b981;
    margin-right: 5px;
}

.goal-tag.highlight {
    background: #ecfdf5;
    border-color: #10b981;
}

/* Quick Tips */
.quick-tips {
    background: linear-gradient(135deg, #f8f9fa, #ecfdf5);
    border-radius: 12px;
    padding: 20px;
    margin-top: 25px;
}

.quick-tips h6 {
    margin: 0 0 10px 0;
    color: #10b981;
    font-size: 0.95rem;
}

.quick-tips h6 i {
    margin-right: 8px;
}

.quick-tips ul {
    margin: 0;
    padding-left: 20px;
    color: #4b5563;
    font-size: 0.85rem;
}

.quick-tips li {
    margin-bottom: 5px;
}

/* Buttons */
.btn-submit {
    background: #10b981;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
}

.btn-submit:hover {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.form-actions {
    display: flex;
    gap: 15px;
    align-items: center;
}

/* Alerts */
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

.alert-success {
    background: #d1e7dd;
    color: #0f5132;
    border-left: 4px solid #198754;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

.alert-warning {
    background: #fff3cd;
    color: #856404;
    border-left: 4px solid #ffc107;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-summary {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn-secondary {
        width: 100%;
        justify-content: center;
    }
    
    .mood-selector {
        flex-wrap: wrap;
    }
    
    .mood-option {
        flex: 1 1 calc(20% - 8px);
    }
}
</style>

<div class="log-progress-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-pen"></i>
            <?php echo $already_logged ? 'Update Health Data' : 'Log Health Data'; ?>
        </h1>
        <div class="date-badge">
            <i class="far fa-calendar-alt"></i> <?php echo date('l, F j, Y'); ?>
        </div>
    </div>

    <!-- Quick Stats Summary -->
    <?php if ($previous): ?>
    <div class="stats-summary">
        <div class="stat-summary-card blue">
            <div class="stat-summary-icon blue">
                <i class="fas fa-heartbeat"></i>
            </div>
            <div class="stat-summary-info">
                <h3>Last BP</h3>
                <div class="stat-summary-value">
                    <?php echo $previous['blood_pressure_systolic'] ?? '--'; ?>/<?php echo $previous['blood_pressure_diastolic'] ?? '--'; ?>
                </div>
                <div class="stat-summary-compare">
                    <i class="fas fa-calendar"></i> <?php echo date('d M', strtotime($previous['recorded_date'])); ?>
                </div>
            </div>
        </div>

        <div class="stat-summary-card green">
            <div class="stat-summary-icon green">
                <i class="fas fa-weight-scale"></i>
            </div>
            <div class="stat-summary-info">
                <h3>Last Weight</h3>
                <div class="stat-summary-value"><?php echo $previous['weight'] ?? '--'; ?> kg</div>
                <div class="stat-summary-compare">
                    <i class="fas fa-calendar"></i> <?php echo date('d M', strtotime($previous['recorded_date'])); ?>
                </div>
            </div>
        </div>

        <div class="stat-summary-card orange">
            <div class="stat-summary-icon orange">
                <i class="fas fa-heart"></i>
            </div>
            <div class="stat-summary-info">
                <h3>Last Heart Rate</h3>
                <div class="stat-summary-value"><?php echo $previous['heart_rate'] ?? '--'; ?> bpm</div>
                <div class="stat-summary-compare">
                    <i class="fas fa-calendar"></i> <?php echo date('d M', strtotime($previous['recorded_date'])); ?>
                </div>
            </div>
        </div>

        <div class="stat-summary-card purple">
            <div class="stat-summary-icon purple">
                <i class="fas fa-droplet"></i>
            </div>
            <div class="stat-summary-info">
                <h3>Last Blood Sugar</h3>
                <div class="stat-summary-value"><?php echo $previous['blood_sugar'] ?? '--'; ?> mg/dL</div>
                <div class="stat-summary-compare">
                    <i class="fas fa-calendar"></i> <?php echo date('d M', strtotime($previous['recorded_date'])); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Active Goals Reference -->
    <?php if ($goals_result && mysqli_num_rows($goals_result) > 0): ?>
    <div class="goals-reference">
        <h6><i class="fas fa-bullseye"></i> Your Active Goals</h6>
        <div class="goal-tags">
            <?php while($goal = mysqli_fetch_assoc($goals_result)): ?>
                <span class="goal-tag highlight">
                    <i class="fas fa-<?php 
                        echo $goal['goal_type'] == 'weight' ? 'weight-scale' : 
                            ($goal['goal_type'] == 'bp' ? 'heartbeat' : 
                            ($goal['goal_type'] == 'exercise' ? 'running' : 'bullseye')); 
                    ?>"></i>
                    <?php echo $goal['goal_name']; ?> (<?php echo $goal['current_value']; ?>/<?php echo $goal['target_value']; ?> <?php echo $goal['unit']; ?>)
                </span>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($already_logged): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                You've already logged data for today. You can update it below.
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="progressForm">
            <input type="hidden" name="recorded_date" value="<?php echo $today; ?>">

            <!-- Vital Signs -->
            <h4 class="section-title"><i class="fas fa-heartbeat"></i> Vital Signs</h4>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="bp_systolic"><i class="fas fa-heart"></i> Systolic BP</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="bp_systolic" name="bp_systolic" 
                               value="<?php echo $existing['blood_pressure_systolic'] ?? ''; ?>" 
                               placeholder="120" min="70" max="250" onchange="checkRange(this, 'bp_systolic')">
                        <span class="input-group-text">mmHg</span>
                    </div>
                    <div class="input-hint">
                        <span>Normal: 90-120 mmHg</span>
                        <span id="bp_systolic_range" class="range-indicator"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="bp_diastolic"><i class="fas fa-heart"></i> Diastolic BP</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="bp_diastolic" name="bp_diastolic" 
                               value="<?php echo $existing['blood_pressure_diastolic'] ?? ''; ?>" 
                               placeholder="80" min="40" max="150" onchange="checkRange(this, 'bp_diastolic')">
                        <span class="input-group-text">mmHg</span>
                    </div>
                    <div class="input-hint">
                        <span>Normal: 60-80 mmHg</span>
                        <span id="bp_diastolic_range" class="range-indicator"></span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="heart_rate"><i class="fas fa-heart"></i> Heart Rate</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="heart_rate" name="heart_rate" 
                               value="<?php echo $existing['heart_rate'] ?? ''; ?>" 
                               placeholder="72" min="40" max="200" onchange="checkRange(this, 'heart_rate')">
                        <span class="input-group-text">bpm</span>
                    </div>
                    <div class="input-hint">
                        <span>Normal: 60-100 bpm</span>
                        <span id="heart_rate_range" class="range-indicator"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="blood_sugar"><i class="fas fa-droplet"></i> Blood Sugar</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="blood_sugar" name="blood_sugar" 
                               value="<?php echo $existing['blood_sugar'] ?? ''; ?>" 
                               placeholder="100" min="50" max="500" onchange="checkRange(this, 'blood_sugar')">
                        <span class="input-group-text">mg/dL</span>
                    </div>
                    <div class="input-hint">
                        <span>Normal: 70-140 mg/dL</span>
                        <span id="blood_sugar_range" class="range-indicator"></span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="oxygen_saturation"><i class="fas fa-lungs"></i> Oxygen Saturation</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="oxygen_saturation" name="oxygen_saturation" 
                               value="<?php echo $existing['oxygen_saturation'] ?? ''; ?>" 
                               placeholder="98" min="70" max="100" onchange="checkRange(this, 'oxygen')">
                        <span class="input-group-text">%</span>
                    </div>
                    <div class="input-hint">
                        <span>Normal: ≥ 95%</span>
                        <span id="oxygen_range" class="range-indicator"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="temperature"><i class="fas fa-thermometer-half"></i> Temperature</label>
                    <div class="input-group">
                        <input type="number" step="0.1" class="form-control" id="temperature" name="temperature" 
                               value="<?php echo $existing['temperature'] ?? ''; ?>" 
                               placeholder="98.6" min="95" max="108" onchange="checkRange(this, 'temperature')">
                        <span class="input-group-text">°F</span>
                    </div>
                    <div class="input-hint">
                        <span>Normal: 97.8-99.1°F</span>
                        <span id="temperature_range" class="range-indicator"></span>
                    </div>
                </div>
            </div>

            <!-- Body Measurements -->
            <h4 class="section-title"><i class="fas fa-weight-scale"></i> Body Measurements</h4>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="weight"><i class="fas fa-weight-scale"></i> Weight (kg)</label>
                    <div class="input-group">
                        <input type="number" step="0.1" class="form-control" id="weight" name="weight" 
                               value="<?php echo $existing['weight'] ?? ''; ?>" 
                               placeholder="70.5" min="20" max="300" onchange="checkRange(this, 'weight')">
                        <span class="input-group-text">kg</span>
                    </div>
                </div>
            </div>

            <!-- Lifestyle Factors -->
            <h4 class="section-title"><i class="fas fa-heart"></i> Lifestyle Factors</h4>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="exercise_minutes"><i class="fas fa-running"></i> Exercise (minutes)</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="exercise_minutes" name="exercise_minutes" 
                               value="<?php echo $existing['exercise_minutes'] ?? ''; ?>" 
                               placeholder="30" min="0" max="600">
                        <span class="input-group-text">min</span>
                    </div>
                    <div class="input-hint">Recommended: 30-60 min/day</div>
                </div>
                
                <div class="form-group">
                    <label for="sleep_hours"><i class="fas fa-bed"></i> Sleep (hours)</label>
                    <div class="input-group">
                        <input type="number" step="0.5" class="form-control" id="sleep_hours" name="sleep_hours" 
                               value="<?php echo $existing['sleep_hours'] ?? ''; ?>" 
                               placeholder="8" min="0" max="24" onchange="checkRange(this, 'sleep')">
                        <span class="input-group-text">hrs</span>
                    </div>
                    <div class="input-hint">
                        <span>Recommended: 7-9 hours</span>
                        <span id="sleep_range" class="range-indicator"></span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="water_intake"><i class="fas fa-water"></i> Water Intake</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="water_intake" name="water_intake" 
                               value="<?php echo $existing['water_intake'] ?? ''; ?>" 
                               placeholder="2000" min="0" max="10000" onchange="checkRange(this, 'water')">
                        <span class="input-group-text">ml</span>
                    </div>
                    <div class="input-hint">
                        <span>Recommended: 2000-3000 ml</span>
                        <span id="water_range" class="range-indicator"></span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="steps"><i class="fas fa-shoe-prints"></i> Steps</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="steps" name="steps" 
                               value="<?php echo $existing['steps'] ?? ''; ?>" 
                               placeholder="8000" min="0" max="50000" onchange="checkRange(this, 'steps')">
                        <span class="input-group-text">steps</span>
                    </div>
                    <div class="input-hint">
                        <span>Goal: 8000-10000 steps</span>
                        <span id="steps_range" class="range-indicator"></span>
                    </div>
                </div>
            </div>

            <!-- Mood -->
            <h4 class="section-title"><i class="fas fa-smile"></i> How are you feeling today?</h4>
            
            <div class="form-group">
                <div class="mood-selector">
                    <?php 
                    $moods = [
                        1 => ['emoji' => '😞', 'label' => 'Poor'],
                        2 => ['emoji' => '😕', 'label' => 'Not Great'],
                        3 => ['emoji' => '😐', 'label' => 'Okay'],
                        4 => ['emoji' => '🙂', 'label' => 'Good'],
                        5 => ['emoji' => '😊', 'label' => 'Excellent']
                    ];
                    foreach ($moods as $value => $mood): 
                    ?>
                        <div class="mood-option">
                            <input type="radio" name="mood" value="<?php echo $value; ?>" 
                                   id="mood_<?php echo $value; ?>" 
                                   <?php echo ($existing['mood'] ?? '') == $value ? 'checked' : ''; ?>>
                            <label for="mood_<?php echo $value; ?>" title="<?php echo $mood['label']; ?>">
                                <?php echo $mood['emoji']; ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Notes -->
            <h4 class="section-title"><i class="fas fa-sticky-note"></i> Additional Notes</h4>
            
            <div class="form-group">
                <textarea class="form-control" id="notes" name="notes" rows="3" 
                          placeholder="Any additional observations, symptoms, or notes..."><?php echo $existing['notes'] ?? ''; ?></textarea>
            </div>

            <!-- Quick Tips -->
            <div class="quick-tips">
                <h6><i class="fas fa-lightbulb"></i> Tips for accurate tracking:</h6>
                <ul>
                    <li>Measure blood pressure at the same time each day, preferably in the morning</li>
                    <li>Weigh yourself at the same time, preferably in the morning before eating</li>
                    <li>Track consistently for best results and trend analysis</li>
                    <li>Log symptoms as soon as you notice them</li>
                    <li>Your data helps doctors make better treatment decisions</li>
                </ul>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    <?php echo $already_logged ? 'Update Health Data' : 'Save Health Data'; ?>
                </button>
                <a href="progress-dashboard.php" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Real-time range checking
function checkRange(input, type) {
    const value = parseFloat(input.value);
    const rangeIndicator = document.getElementById(type + '_range');
    
    if (!rangeIndicator || !value) return;
    
    const ranges = {
        'bp_systolic': { min: 90, max: 120, normal: 'Normal', high: 'High', low: 'Low' },
        'bp_diastolic': { min: 60, max: 80, normal: 'Normal', high: 'High', low: 'Low' },
        'heart_rate': { min: 60, max: 100, normal: 'Normal', high: 'High', low: 'Low' },
        'blood_sugar': { min: 70, max: 140, normal: 'Normal', high: 'High', low: 'Low' },
        'oxygen': { min: 95, max: 100, normal: 'Normal', low: 'Low' },
        'temperature': { min: 97.8, max: 99.1, normal: 'Normal', high: 'Fever', low: 'Low' },
        'sleep': { min: 7, max: 9, normal: 'Good', high: 'Too much', low: 'Too little' },
        'water': { min: 2000, max: 3000, normal: 'Good', low: 'Too little' },
        'steps': { min: 8000, max: 10000, normal: 'Good', low: 'Too few' }
    };
    
    const range = ranges[type];
    if (!range) return;
    
    if (value < range.min) {
        rangeIndicator.className = 'range-indicator range-low';
        rangeIndicator.textContent = '⚠️ ' + (range.low || 'Low');
    } else if (value > range.max) {
        rangeIndicator.className = 'range-indicator range-high';
        rangeIndicator.textContent = '⚠️ ' + (range.high || 'High');
    } else {
        rangeIndicator.className = 'range-indicator range-normal';
        rangeIndicator.textContent = '✓ ' + range.normal;
    }
}

// Form validation
document.getElementById('progressForm').addEventListener('submit', function(e) {
    const bpSystolic = document.getElementById('bp_systolic').value;
    const bpDiastolic = document.getElementById('bp_diastolic').value;
    
    if (bpSystolic && bpDiastolic && parseInt(bpSystolic) <= parseInt(bpDiastolic)) {
        e.preventDefault();
        alert('Systolic pressure should be higher than diastolic pressure');
        return false;
    }
    
    return true;
});

// Initialize range indicators for existing values
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['bp_systolic', 'bp_diastolic', 'heart_rate', 'blood_sugar', 'oxygen', 'temperature', 'sleep', 'water', 'steps'];
    inputs.forEach(function(type) {
        const input = document.getElementById(type);
        if (input && input.value) {
            checkRange(input, type);
        }
    });
});
</script>

<?php include '../includes/patient-footer.php'; ?>