<?php
$page_title = 'Add Health Goal';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $goal_type = sanitize($_POST['goal_type']);
    $goal_name = sanitize($_POST['goal_name']);
    $target_value = !empty($_POST['target_value']) ? (float)$_POST['target_value'] : 'NULL';
    $current_value = !empty($_POST['current_value']) ? (float)$_POST['current_value'] : 'NULL';
    $unit = sanitize($_POST['unit']);
    $start_date = sanitize($_POST['start_date']);
    $target_date = !empty($_POST['target_date']) ? sanitize($_POST['target_date']) : 'NULL';
    $notes = sanitize($_POST['notes']);
    
    if (empty($goal_name) || empty($goal_type) || empty($start_date)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "INSERT INTO health_goals 
                (patient_id, goal_type, goal_name, target_value, current_value, unit, start_date, target_date, notes) 
                VALUES ($patient_id, '$goal_type', '$goal_name', $target_value, $current_value, '$unit', 
                        '$start_date', " . ($target_date != 'NULL' ? "'$target_date'" : "NULL") . ", '$notes')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = 'Health goal created successfully!';
            redirect('progress-dashboard.php');
        } else {
            $error = 'Failed to create goal: ' . mysqli_error($conn);
        }
    }
}

// Goal type icons and placeholders
$goal_types = [
    'weight' => ['icon' => 'fa-weight-scale', 'color' => '#10b981', 'placeholder' => 'e.g., 70', 'unit' => 'kg'],
    'bp' => ['icon' => 'fa-heartbeat', 'color' => '#ef4444', 'placeholder' => 'e.g., 120/80', 'unit' => 'mmHg'],
    'exercise' => ['icon' => 'fa-running', 'color' => '#f59e0b', 'placeholder' => 'e.g., 30', 'unit' => 'minutes/day'],
    'medication' => ['icon' => 'fa-pills', 'color' => '#8b5cf6', 'placeholder' => 'e.g., 90', 'unit' => '% adherence'],
    'sleep' => ['icon' => 'fa-bed', 'color' => '#3b82f6', 'placeholder' => 'e.g., 8', 'unit' => 'hours/night'],
    'water' => ['icon' => 'fa-water', 'color' => '#06b6d4', 'placeholder' => 'e.g., 2000', 'unit' => 'ml/day'],
    'steps' => ['icon' => 'fa-shoe-prints', 'color' => '#84cc16', 'placeholder' => 'e.g., 8000', 'unit' => 'steps/day'],
    'custom' => ['icon' => 'fa-bullseye', 'color' => '#6b7280', 'placeholder' => 'Enter your goal', 'unit' => '']
];
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.add-goal-page {
    padding: 20px;
    max-width: 700px;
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

.form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    padding: 30px;
}

.goal-type-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 25px;
}

.goal-type-option {
    position: relative;
    text-align: center;
}

.goal-type-option input[type="radio"] {
    display: none;
}

.goal-type-option label {
    display: block;
    padding: 15px 5px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
}

.goal-type-option input[type="radio"]:checked + label {
    border-color: #10b981;
    background: #ecfdf5;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.15);
}

.goal-type-option i {
    font-size: 1.5rem;
    display: block;
    margin-bottom: 5px;
    color: #6c757d;
}

.goal-type-option input[type="radio"]:checked + label i {
    color: #10b981;
}

.goal-type-option span {
    font-size: 0.8rem;
    font-weight: 500;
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

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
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
    margin-top: 20px;
}

.btn-submit:hover {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
}

.goal-tips {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    margin-top: 25px;
}

.goal-tips h6 {
    margin: 0 0 10px 0;
    color: #1f2937;
    font-size: 0.95rem;
}

.goal-tips ul {
    margin: 0;
    padding-left: 20px;
    color: #6c757d;
    font-size: 0.85rem;
}

.goal-tips li {
    margin-bottom: 5px;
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

@media (max-width: 768px) {
    .goal-type-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="add-goal-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-bullseye"></i>
            Set New Health Goal
        </h1>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" id="goalForm">
            <!-- Goal Type Selection -->
            <div class="goal-type-grid">
                <?php foreach ($goal_types as $type => $data): ?>
                    <div class="goal-type-option">
                        <input type="radio" name="goal_type" value="<?php echo $type; ?>" 
                               id="goal_<?php echo $type; ?>" <?php echo $type == 'weight' ? 'checked' : ''; ?>>
                        <label for="goal_<?php echo $type; ?>">
                            <i class="fas <?php echo $data['icon']; ?>" style="color: <?php echo $data['color']; ?>"></i>
                            <span><?php echo ucfirst($type); ?></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="form-group">
                <label for="goal_name"><i class="fas fa-tag"></i> Goal Name *</label>
                <input type="text" class="form-control" id="goal_name" name="goal_name" 
                       placeholder="e.g., Lose weight, Lower blood pressure, Exercise regularly" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="current_value"><i class="fas fa-play"></i> Current Value</label>
                    <div class="input-group">
                        <input type="number" step="0.1" class="form-control" id="current_value" name="current_value" 
                               placeholder="<?php echo $goal_types['weight']['placeholder']; ?>">
                        <span class="input-group-text" id="current_unit">kg</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="target_value"><i class="fas fa-bullseye"></i> Target Value</label>
                    <div class="input-group">
                        <input type="number" step="0.1" class="form-control" id="target_value" name="target_value" 
                               placeholder="<?php echo $goal_types['weight']['placeholder']; ?>">
                        <span class="input-group-text" id="target_unit">kg</span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_date"><i class="fas fa-calendar-alt"></i> Start Date *</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" 
                           value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="target_date"><i class="fas fa-calendar-check"></i> Target Date</label>
                    <input type="date" class="form-control" id="target_date" name="target_date" 
                           min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="notes"><i class="fas fa-sticky-note"></i> Notes (Optional)</label>
                <textarea class="form-control" id="notes" name="notes" rows="3" 
                          placeholder="Any additional details about your goal..."></textarea>
            </div>

            <div class="goal-tips">
                <h6><i class="fas fa-lightbulb"></i> Tips for setting effective goals:</h6>
                <ul>
                    <li>Make your goals specific and measurable</li>
                    <li>Set realistic targets that you can achieve</li>
                    <li>Track your progress regularly</li>
                    <li>Celebrate small victories along the way</li>
                    <li>Adjust goals if needed - they're not set in stone</li>
                </ul>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                Create Goal
            </button>
        </form>
    </div>
</div>

<script>
// Update unit based on goal type
document.querySelectorAll('input[name="goal_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const goalType = this.value;
        const units = {
            'weight': 'kg',
            'bp': 'mmHg',
            'exercise': 'min/day',
            'medication': '%',
            'sleep': 'hours',
            'water': 'ml',
            'steps': 'steps',
            'custom': ''
        };
        
        document.getElementById('current_unit').textContent = units[goalType] || '';
        document.getElementById('target_unit').textContent = units[goalType] || '';
        
        // Update placeholders
        const placeholders = {
            'weight': 'e.g., 70',
            'bp': 'e.g., 120/80',
            'exercise': 'e.g., 30',
            'medication': 'e.g., 90',
            'sleep': 'e.g., 8',
            'water': 'e.g., 2000',
            'steps': 'e.g., 8000',
            'custom': 'Enter value'
        };
        
        document.getElementById('current_value').placeholder = placeholders[goalType] || 'Enter value';
        document.getElementById('target_value').placeholder = placeholders[goalType] || 'Enter value';
    });
});
</script>

<?php include '../includes/patient-footer.php'; ?>