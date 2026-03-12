<?php
$page_title = 'My Health Goals';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get all goals
$goals_sql = "SELECT * FROM health_goals 
              WHERE patient_id = $patient_id 
              ORDER BY 
                CASE status 
                    WHEN 'active' THEN 1 
                    WHEN 'achieved' THEN 2 
                    ELSE 3 
                END,
                target_date ASC";
$goals_result = mysqli_query($conn, $goals_sql);
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.goals-list-page {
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

.btn-add {
    background: #10b981;
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-add:hover {
    background: #059669;
    transform: translateY(-2px);
}

.goals-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.goal-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    padding: 20px;
    border-left: 4px solid;
}

.goal-card.active { border-left-color: #10b981; }
.goal-card.achieved { border-left-color: #8b5cf6; }
.goal-card.abandoned { border-left-color: #ef4444; }

.goal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.goal-type {
    background: #f8f9fa;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.goal-status {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-active { background: #d1fae5; color: #065f46; }
.status-achieved { background: #ede9fe; color: #5b21b6; }
.status-abandoned { background: #fee2e2; color: #991b1b; }

.goal-name {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 15px;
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
    background: #10b981;
    border-radius: 4px;
    transition: width 0.3s;
}

.goal-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
    font-size: 0.85rem;
    color: #6c757d;
}

.goal-actions {
    display: flex;
    gap: 8px;
}

.btn-action {
    padding: 5px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.8rem;
    transition: all 0.3s;
}

.btn-edit { background: #f8f9fa; color: #495057; }
.btn-update { background: #10b981; color: white; }
.btn-edit:hover, .btn-update:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .goals-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="goals-list-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-bullseye"></i>
            My Health Goals
        </h1>
        <a href="add-goal.php" class="btn-add">
            <i class="fas fa-plus"></i> Add New Goal
        </a>
    </div>

    <!-- Goals Grid -->
    <?php if ($goals_result && mysqli_num_rows($goals_result) > 0): ?>
        <div class="goals-grid">
            <?php while($goal = mysqli_fetch_assoc($goals_result)): 
                $progress = $goal['target_value'] > 0 ? 
                    min(100, ($goal['current_value'] / $goal['target_value']) * 100) : 0;
            ?>
                <div class="goal-card <?php echo $goal['status']; ?>">
                    <div class="goal-header">
                        <span class="goal-type"><?php echo ucfirst($goal['goal_type']); ?></span>
                        <span class="goal-status status-<?php echo $goal['status']; ?>">
                            <?php echo ucfirst($goal['status']); ?>
                        </span>
                    </div>
                    
                    <h3 class="goal-name"><?php echo $goal['goal_name']; ?></h3>
                    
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
                        <div>
                            <i class="fas fa-calendar-alt"></i> 
                            <?php echo date('d M Y', strtotime($goal['start_date'])); ?>
                            <?php if ($goal['target_date']): ?>
                                → <?php echo date('d M Y', strtotime($goal['target_date'])); ?>
                            <?php endif; ?>
                        </div>
                        
                        <div class="goal-actions">
                            <a href="edit-goal.php?id=<?php echo $goal['id']; ?>" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="update-goal.php?id=<?php echo $goal['id']; ?>" class="btn-action btn-update">
                                <i class="fas fa-chart-line"></i> Update
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            You haven't set any health goals yet. 
            <a href="add-goal.php" class="alert-link">Create your first goal</a>
        </div>
    <?php endif; ?>
</div>

