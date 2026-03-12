<?php
$page_title = 'My Achievements';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get all badges
$badges_sql = "SELECT * FROM achievement_badges 
               WHERE patient_id = $patient_id 
               ORDER BY achieved_date DESC";
$badges_result = mysqli_query($conn, $badges_sql);

// Define available badges that can be earned
$available_badges = [
    'first_reading' => [
        'name' => 'First Steps',
        'icon' => 'fa-footstep',
        'color' => '#10b981',
        'description' => 'Logged your first health reading',
        'condition' => 'Log at least 1 health reading'
    ],
    'consistent_7' => [
        'name' => 'Weekly Warrior',
        'icon' => 'fa-calendar-week',
        'color' => '#3b82f6',
        'description' => 'Logged health data for 7 consecutive days',
        'condition' => '7-day logging streak'
    ],
    'consistent_30' => [
        'name' => 'Monthly Master',
        'icon' => 'fa-calendar-alt',
        'color' => '#8b5cf6',
        'description' => 'Logged health data for 30 consecutive days',
        'condition' => '30-day logging streak'
    ],
    'bp_improvement' => [
        'name' => 'Pressure Controller',
        'icon' => 'fa-heartbeat',
        'color' => '#ef4444',
        'description' => 'Improved blood pressure by 10 points',
        'condition' => 'BP reduction of 10+ mmHg'
    ],
    'weight_loss_5' => [
        'name' => 'Weight Warrior',
        'icon' => 'fa-weight-scale',
        'color' => '#f59e0b',
        'description' => 'Lost 5 kg or more',
        'condition' => '5 kg weight loss'
    ],
    'medication_90' => [
        'name' => 'Medication Master',
        'icon' => 'fa-pills',
        'color' => '#8b5cf6',
        'description' => '90% medication adherence for 30 days',
        'condition' => '90%+ adherence rate'
    ],
    'symptom_tracker' => [
        'name' => 'Symptom Spotter',
        'icon' => 'fa-notes-medical',
        'color' => '#06b6d4',
        'description' => 'Logged 10 or more symptoms',
        'condition' => '10+ symptoms logged'
    ],
    'goal_achiever' => [
        'name' => 'Goal Getter',
        'icon' => 'fa-bullseye',
        'color' => '#84cc16',
        'description' => 'Achieved your first health goal',
        'condition' => 'Complete any health goal'
    ],
    'exercise_regular' => [
        'name' => 'Active Life',
        'icon' => 'fa-running',
        'color' => '#f97316',
        'description' => 'Logged exercise for 20+ days',
        'condition' => '20+ exercise logs'
    ],
    'sleep_champion' => [
        'name' => 'Sleep Champion',
        'icon' => 'fa-bed',
        'color' => '#6366f1',
        'description' => 'Average 8+ hours sleep for 30 days',
        'condition' => '30 days of good sleep'
    ]
];

// Calculate progress towards next badges
function checkBadgeProgress($patient_id, $conn) {
    $progress = [];
    
    // Check reading streak
    $streak_sql = "SELECT COUNT(DISTINCT recorded_date) as days 
                   FROM patient_progress 
                   WHERE patient_id = $patient_id 
                   AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    $streak_result = mysqli_query($conn, $streak_sql);
    $streak = mysqli_fetch_assoc($streak_result);
    $progress['reading_days'] = $streak['days'] ?? 0;
    
    // Check weight loss
    $weight_sql = "SELECT MIN(weight) as min_weight, MAX(weight) as max_weight 
                   FROM patient_progress 
                   WHERE patient_id = $patient_id";
    $weight_result = mysqli_query($conn, $weight_sql);
    $weight = mysqli_fetch_assoc($weight_result);
    if ($weight['min_weight'] && $weight['max_weight']) {
        $progress['weight_loss'] = $weight['max_weight'] - $weight['min_weight'];
    }
    
    // Check medication adherence
    $med_sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN taken = 1 THEN 1 ELSE 0 END) as taken
                FROM medication_tracker
                WHERE patient_id = $patient_id";
    $med_result = mysqli_query($conn, $med_sql);
    $med = mysqli_fetch_assoc($med_result);
    if ($med['total'] > 0) {
        $progress['adherence'] = round(($med['taken'] / $med['total']) * 100);
    }
    
    // Check symptom count
    $sym_sql = "SELECT COUNT(*) as count FROM symptom_tracker WHERE patient_id = $patient_id";
    $sym_result = mysqli_query($conn, $sym_sql);
    $sym = mysqli_fetch_assoc($sym_result);
    $progress['symptom_count'] = $sym['count'] ?? 0;
    
    // Check exercise count
    $ex_sql = "SELECT COUNT(*) as count FROM patient_progress 
               WHERE patient_id = $patient_id AND exercise_minutes > 0";
    $ex_result = mysqli_query($conn, $ex_sql);
    $ex = mysqli_fetch_assoc($ex_result);
    $progress['exercise_days'] = $ex['count'] ?? 0;
    
    return $progress;
}

$progress = checkBadgeProgress($patient_id, $conn);
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.achievements-page {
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
    border-left: 5px solid #f59e0b;
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1f2937;
}

.page-title i {
    color: #f59e0b;
    margin-right: 12px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.blue { background: #3b82f6; }
.stat-icon.green { background: #10b981; }
.stat-icon.orange { background: #f59e0b; }

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.85rem;
    color: #6c757d;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1.2;
}

.badges-section {
    margin-bottom: 40px;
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
    color: #1f2937;
}

.section-header h3 i {
    color: #f59e0b;
    margin-right: 8px;
}

.badges-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.badge-card {
    background: white;
    border-radius: 16px;
    padding: 25px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.badge-card.earned {
    border: 2px solid #10b981;
    background: linear-gradient(135deg, #f0fdf4, white);
}

.badge-card.locked {
    opacity: 0.7;
    filter: grayscale(0.5);
}

.badge-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.badge-icon {
    width: 70px;
    height: 70px;
    border-radius: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 2rem;
    color: white;
}

.badge-name {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 8px;
    color: #1f2937;
}

.badge-description {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 10px;
    line-height: 1.4;
}

.badge-date {
    font-size: 0.75rem;
    color: #10b981;
    font-weight: 500;
}

.badge-condition {
    font-size: 0.75rem;
    color: #6c757d;
    background: #f8f9fa;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
    margin-top: 10px;
}

.earned-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #10b981;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.progress-section {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.progress-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: #1f2937;
}

.progress-title i {
    color: #f59e0b;
    margin-right: 8px;
}

.progress-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.progress-item {
    display: flex;
    align-items: center;
    gap: 15px;
}

.progress-info {
    flex: 1;
}

.progress-name {
    font-weight: 500;
    margin-bottom: 4px;
}

.progress-bar-container {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: #f59e0b;
    border-radius: 4px;
    transition: width 0.3s;
}

.progress-value {
    min-width: 50px;
    text-align: right;
    font-weight: 600;
    color: #f59e0b;
}

@media (max-width: 1200px) {
    .badges-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .badges-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .badges-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="achievements-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-medal"></i>
            My Achievements
        </h1>
        <div class="badge-count">
            <span class="badge bg-success"><?php echo mysqli_num_rows($badges_result); ?> Earned</span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>Reading Streak</h3>
                <div class="stat-number"><?php echo $progress['reading_days']; ?> days</div>
                <small>Last 30 days</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-weight-scale"></i>
            </div>
            <div class="stat-info">
                <h3>Weight Change</h3>
                <div class="stat-number <?php echo ($progress['weight_loss'] ?? 0) > 0 ? 'text-success' : 'text-muted'; ?>">
                    <?php echo isset($progress['weight_loss']) ? round($progress['weight_loss'], 1) . ' kg' : 'N/A'; ?>
                </div>
                <small>Overall change</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-pills"></i>
            </div>
            <div class="stat-info">
                <h3>Medication Adherence</h3>
                <div class="stat-number"><?php echo $progress['adherence'] ?? 0; ?>%</div>
                <small>All time</small>
            </div>
        </div>
    </div>

    <!-- Earned Badges -->
    <div class="badges-section">
        <div class="section-header">
            <h3><i class="fas fa-trophy"></i> Badges You've Earned</h3>
        </div>

        <?php if (mysqli_num_rows($badges_result) > 0): ?>
            <div class="badges-grid">
                <?php while($badge = mysqli_fetch_assoc($badges_result)): ?>
                    <div class="badge-card earned">
                        <div class="earned-badge">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="badge-icon" style="background: <?php echo $badge['badge_color'] ?? '#10b981'; ?>">
                            <i class="fas <?php echo $badge['badge_icon'] ?? 'fa-medal'; ?>"></i>
                        </div>
                        <h4 class="badge-name"><?php echo $badge['badge_name']; ?></h4>
                        <p class="badge-description"><?php echo $badge['description'] ?? 'Achievement unlocked'; ?></p>
                        <div class="badge-date">
                            <i class="far fa-calendar-alt"></i> 
                            <?php echo date('d M Y', strtotime($badge['achieved_date'])); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                You haven't earned any badges yet. Keep tracking your health to unlock achievements!
            </div>
        <?php endif; ?>
    </div>

    <!-- Available Badges to Earn -->
    <div class="badges-section">
        <div class="section-header">
            <h3><i class="fas fa-lock-open"></i> Badges You Can Earn</h3>
        </div>

        <div class="badges-grid">
            <?php foreach ($available_badges as $badge): ?>
                <?php
                // Check if already earned (simplified - you'd need to check against actual earned badges)
                $is_earned = false; // This would need proper checking
                ?>
                <div class="badge-card <?php echo $is_earned ? 'earned' : 'locked'; ?>">
                    <div class="badge-icon" style="background: <?php echo $badge['color']; ?>">
                        <i class="fas <?php echo $badge['icon']; ?>"></i>
                    </div>
                    <h4 class="badge-name"><?php echo $badge['name']; ?></h4>
                    <p class="badge-description"><?php echo $badge['description']; ?></p>
                    <div class="badge-condition">
                        <i class="fas fa-info-circle"></i> <?php echo $badge['condition']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Progress Towards Next Badges -->
    <div class="progress-section">
        <h4 class="progress-title"><i class="fas fa-chart-line"></i> Your Progress</h4>
        <div class="progress-list">
            <div class="progress-item">
                <div class="progress-info">
                    <div class="progress-name">Reading Streak (7 days)</div>
                    <div class="progress-bar-container">
                        <div class="progress-fill" style="width: <?php echo min(100, ($progress['reading_days'] / 7) * 100); ?>%"></div>
                    </div>
                </div>
                <div class="progress-value"><?php echo $progress['reading_days']; ?>/7</div>
            </div>

            <div class="progress-item">
                <div class="progress-info">
                    <div class="progress-name">Symptoms Tracked (10)</div>
                    <div class="progress-bar-container">
                        <div class="progress-fill" style="width: <?php echo min(100, (($progress['symptom_count'] ?? 0) / 10) * 100); ?>%"></div>
                    </div>
                </div>
                <div class="progress-value"><?php echo $progress['symptom_count'] ?? 0; ?>/10</div>
            </div>

            <div class="progress-item">
                <div class="progress-info">
                    <div class="progress-name">Exercise Days (20)</div>
                    <div class="progress-bar-container">
                        <div class="progress-fill" style="width: <?php echo min(100, (($progress['exercise_days'] ?? 0) / 20) * 100); ?>%"></div>
                    </div>
                </div>
                <div class="progress-value"><?php echo $progress['exercise_days'] ?? 0; ?>/20</div>
            </div>

            <div class="progress-item">
                <div class="progress-info">
                    <div class="progress-name">Medication Adherence (90%)</div>
                    <div class="progress-bar-container">
                        <div class="progress-fill" style="width: <?php echo min(100, ($progress['adherence'] ?? 0)); ?>%"></div>
                    </div>
                </div>
                <div class="progress-value"><?php echo $progress['adherence'] ?? 0; ?>%</div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/patient-footer.php'; ?>