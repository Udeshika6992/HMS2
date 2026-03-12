<?php
$page_title = 'Update Goal Progress';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$goal_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get goal details
$sql = "SELECT * FROM health_goals WHERE id = $goal_id AND patient_id = $patient_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Goal not found';
    redirect('progress-dashboard.php');
}

$goal = mysqli_fetch_assoc($result);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_value = (float)$_POST['current_value'];
    $status = isset($_POST['mark_achieved']) ? 'achieved' : $goal['status'];
    $achieved_date = isset($_POST['mark_achieved']) ? date('Y-m-d') : 'NULL';
    
    $update_sql = "UPDATE health_goals SET 
                   current_value = $current_value,
                   status = '$status'";
    
    if ($achieved_date != 'NULL') {
        $update_sql .= ", achieved_date = '$achieved_date'";
    }
    
    $update_sql .= " WHERE id = $goal_id";
    
    if (mysqli_query($conn, $update_sql)) {
        // Check if goal achieved and award badge
        if ($status == 'achieved') {
            // Award achievement badge
            $badge_name = "Goal Achieved: " . $goal['goal_name'];
            $badge_icon = "fa-trophy";
            
            mysqli_query($conn, "INSERT INTO achievement_badges 
                                (patient_id, badge_name, badge_icon, badge_color, description, achieved_date) 
                                VALUES ($patient_id, '$badge_name', '$badge_icon', '#10b981', 
                                        'You achieved your health goal!', '$achieved_date')");
        }
        
        $_SESSION['success'] = 'Goal progress updated successfully!';
        redirect('progress-dashboard.php');
    } else {
        $error = 'Failed to update goal: ' . mysqli_error($conn);
    }
}

// Calculate progress percentage
$progress = $goal['target_value'] > 0 ? 
    min(100, ($goal['current_value'] / $goal['target_value']) * 100) : 0;
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.update-goal-page {
    padding: 20px;
    max-width: 600px;
    margin: 0 auto;
}

.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 5px solid #10b981;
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

.goal-summary {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
}

.goal-type-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.8rem;
    margin-bottom: 15px;
}

.goal-name {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.goal-progress {
    margin-bottom: 15px;
}

.progress-bar-container {
    height: 10px;
    background: rgba(255,255,255,0.3);
    border-radius: 5px;
    overflow: hidden;
    margin-bottom: 10px;
}

.progress-fill {
    height: 100%;
    background: white;
    border-radius: 5px;
    transition: width 0.3s;
}

.progress-stats {
    display: flex;
    justify-content: space-between;
    font-size: 0.9rem;
}

.form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    padding: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #4b5563;
}

.form-group label i {
    color: #10b981;
    margin-right: 5px;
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

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 20px;
}

.checkbox-group input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.checkbox-group label {
    margin: 0;
    cursor: pointer;
}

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
}

.btn-submit:hover {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
}

.btn-secondary {
    display: inline-block;
    padding: 12px 25px;
    background: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    text-align: center;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
    }
}
</style>

<div class="update-goal-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-edit"></i>
            Update Goal Progress
        </h1>
    </div>

    <!-- Goal Summary -->
    <div class="goal-summary">
        <div class="goal-type-badge">
            <i class="fas <?php 
                echo $goal['goal_type'] == 'weight' ? 'fa-weight-scale' : 
                    ($goal['goal_type'] == 'bp' ? 'fa-heartbeat' : 
                    ($goal['goal_type'] == 'exercise' ? 'fa-running' : 'fa-bullseye')); 
            ?>"></i>
            <?php echo ucfirst($goal['goal_type']); ?> Goal
        </div>
        <h3 class="goal-name"><?php echo $goal['goal_name']; ?></h3>
        
        <div class="goal-progress">
            <div class="progress-bar-container">
                <div class="progress-fill" style="width: <?php echo $progress; ?>%"></div>
            </div>
            <div class="progress-stats">
                <span>Current: <?php echo $goal['current_value']; ?> <?php echo $goal['unit']; ?></span>
                <span>Target: <?php echo $goal['target_value']; ?> <?php echo $goal['unit']; ?></span>
            </div>
        </div>
        
        <div class="goal-dates">
            <i class="fas fa-calendar-alt"></i> Started: <?php echo date('d M Y', strtotime($goal['start_date'])); ?>
            <?php if ($goal['target_date']): ?>
                | Target: <?php echo date('d M Y', strtotime($goal['target_date'])); ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Update Form -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="current_value"><i class="fas fa-chart-line"></i> Update Current Value</label>
                <div class="input-group">
                    <input type="number" step="0.1" class="form-control" id="current_value" name="current_value" 
                           value="<?php echo $goal['current_value']; ?>" required>
                    <span class="input-group-text"><?php echo $goal['unit']; ?></span>
                </div>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" name="mark_achieved" id="mark_achieved" value="1">
                <label for="mark_achieved">
                    <i class="fas fa-trophy text-warning"></i> 
                    Mark this goal as achieved!
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Update Progress
                </button>
                <a href="progress-dashboard.php" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/patient-footer.php'; ?>