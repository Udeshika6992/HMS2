<?php
$page_title = 'Medication Tracker';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Get active prescriptions
$prescriptions_sql = "SELECT p.*, u.full_name as doctor_name,
                             (SELECT COUNT(*) FROM prescription_items WHERE prescription_id = p.id) as item_count
                      FROM prescriptions p
                      JOIN users u ON p.doctor_id = u.id
                      WHERE p.patient_id = $patient_id 
                      AND (p.valid_until >= CURDATE() OR p.valid_until IS NULL)
                      ORDER BY p.prescribed_date DESC";
$prescriptions_result = mysqli_query($conn, $prescriptions_sql);

// Get today's medication schedule
$schedule_sql = "SELECT mt.*, p.diagnosis 
                 FROM medication_tracker mt
                 JOIN prescriptions p ON mt.prescription_id = p.id
                 WHERE mt.patient_id = $patient_id 
                 AND mt.recorded_date = '$today'
                 ORDER BY mt.scheduled_time ASC";
$schedule_result = mysqli_query($conn, $schedule_sql);

$today_schedule = [];
while ($row = mysqli_fetch_assoc($schedule_result)) {
    $today_schedule[] = $row;
}

// Calculate adherence stats
$stats_sql = "SELECT 
                COUNT(*) as total_scheduled,
                SUM(CASE WHEN taken = 1 THEN 1 ELSE 0 END) as taken,
                SUM(CASE WHEN taken = 0 THEN 1 ELSE 0 END) as missed
              FROM medication_tracker
              WHERE patient_id = $patient_id 
              AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);

$adherence_rate = $stats['total_scheduled'] > 0 
    ? round(($stats['taken'] / $stats['total_scheduled']) * 100, 1) 
    : 0;

// Handle medication taken action
if (isset($_GET['take']) && isset($_GET['id'])) {
    $med_id = (int)$_GET['id'];
    $taken_time = date('H:i:s');
    
    $update_sql = "UPDATE medication_tracker 
                   SET taken = 1, taken_time = '$taken_time' 
                   WHERE id = $med_id AND patient_id = $patient_id";
    
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['success'] = 'Medication marked as taken';
    }
    redirect('medication-tracker.php');
}
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.medication-tracker-page {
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

.stat-icon.primary { background: #8b5cf6; }
.stat-icon.success { background: #10b981; }
.stat-icon.warning { background: #f59e0b; }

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

.stat-small {
    font-size: 0.8rem;
    color: #6c757d;
}

.today-schedule {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 30px;
    overflow: hidden;
}

.schedule-header {
    padding: 20px;
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.schedule-header h5 {
    margin: 0;
    font-size: 1.1rem;
}

.schedule-header h5 i {
    margin-right: 8px;
}

.date-badge {
    background: rgba(255,255,255,0.2);
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.9rem;
}

.schedule-list {
    padding: 20px;
}

.schedule-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
}

.schedule-item:last-child {
    border-bottom: none;
}

.schedule-time {
    min-width: 80px;
    font-weight: 600;
    color: #8b5cf6;
}

.medicine-info {
    flex: 1;
}

.medicine-name {
    font-weight: 600;
    margin-bottom: 4px;
}

.medicine-details {
    font-size: 0.8rem;
    color: #6c757d;
    display: flex;
    gap: 15px;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-badge.taken {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.pending {
    background: #fef3c7;
    color: #92400e;
}

.btn-take {
    padding: 6px 15px;
    background: #8b5cf6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.3s;
}

.btn-take:hover {
    background: #7c3aed;
    transform: translateY(-2px);
}

.btn-take:disabled {
    background: #e9ecef;
    cursor: not-allowed;
    transform: none;
}

.prescriptions-section {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
}

.section-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-header h5 {
    margin: 0;
    font-size: 1rem;
    color: #1f2937;
}

.section-header h5 i {
    color: #8b5cf6;
    margin-right: 8px;
}

.prescriptions-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    padding: 20px;
}

.prescription-card {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    border-left: 4px solid #8b5cf6;
}

.prescription-card h6 {
    margin: 0 0 10px 0;
    font-size: 1rem;
    font-weight: 600;
}

.prescription-meta {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 10px;
}

.prescription-meta i {
    margin-right: 5px;
    color: #8b5cf6;
}

.btn-add-schedule {
    display: inline-block;
    padding: 8px 15px;
    background: #8b5cf6;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.85rem;
    transition: all 0.3s;
    margin-top: 10px;
}

.btn-add-schedule:hover {
    background: #7c3aed;
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #6c757d;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #dee2e6;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .prescriptions-grid {
        grid-template-columns: 1fr;
    }
    
    .schedule-item {
        flex-wrap: wrap;
    }
}
</style>

<div class="medication-tracker-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-pills"></i>
            Medication Tracker
        </h1>
        <div class="header-date">
            <i class="far fa-calendar-alt"></i> <?php echo date('l, F j, Y'); ?>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-calendar-week"></i>
            </div>
            <div class="stat-info">
                <h3>This Week</h3>
                <div class="stat-number"><?php echo $stats['total_scheduled'] ?? 0; ?></div>
                <div class="stat-small">scheduled doses</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>Taken</h3>
                <div class="stat-number"><?php echo $stats['taken'] ?? 0; ?></div>
                <div class="stat-small">doses taken</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3>Adherence</h3>
                <div class="stat-number"><?php echo $adherence_rate; ?>%</div>
                <div class="stat-small">7-day average</div>
            </div>
        </div>
    </div>

    <!-- Today's Schedule -->
    <div class="today-schedule">
        <div class="schedule-header">
            <h5><i class="fas fa-clock"></i> Today's Medication Schedule</h5>
            <span class="date-badge"><?php echo date('d M Y'); ?></span>
        </div>

        <div class="schedule-list">
            <?php if (!empty($today_schedule)): ?>
                <?php foreach ($today_schedule as $med): ?>
                    <div class="schedule-item">
                        <div class="schedule-time">
                            <?php echo date('h:i A', strtotime($med['scheduled_time'])); ?>
                        </div>
                        <div class="medicine-info">
                            <div class="medicine-name"><?php echo $med['medicine_name']; ?></div>
                            <div class="medicine-details">
                                <span><i class="fas fa-prescription"></i> <?php echo $med['diagnosis'] ?? 'Prescribed'; ?></span>
                            </div>
                        </div>
                        <?php if ($med['taken']): ?>
                            <span class="status-badge taken">
                                <i class="fas fa-check-circle"></i> Taken at <?php echo date('h:i A', strtotime($med['taken_time'])); ?>
                            </span>
                        <?php else: ?>
                            <span class="status-badge pending">Pending</span>
                            <a href="?take=1&id=<?php echo $med['id']; ?>" class="btn-take">
                                <i class="fas fa-check"></i> Mark Taken
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-pills"></i>
                    <p>No medications scheduled for today.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Active Prescriptions -->
    <div class="prescriptions-section">
        <div class="section-header">
            <h5><i class="fas fa-prescription"></i> Active Prescriptions</h5>
            <span class="badge bg-primary"><?php echo mysqli_num_rows($prescriptions_result); ?> active</span>
        </div>

        <?php if ($prescriptions_result && mysqli_num_rows($prescriptions_result) > 0): ?>
            <div class="prescriptions-grid">
                <?php while($presc = mysqli_fetch_assoc($prescriptions_result)): ?>
                    <div class="prescription-card">
                        <h6>Dr. <?php echo $presc['doctor_name']; ?></h6>
                        <div class="prescription-meta">
                            <div><i class="fas fa-calendar-alt"></i> Prescribed: <?php echo date('d M Y', strtotime($presc['prescribed_date'])); ?></div>
                            <?php if ($presc['valid_until']): ?>
                                <div><i class="fas fa-hourglass-end"></i> Valid until: <?php echo date('d M Y', strtotime($presc['valid_until'])); ?></div>
                            <?php endif; ?>
                            <div><i class="fas fa-pills"></i> <?php echo $presc['item_count']; ?> medicine(s)</div>
                        </div>
                        <a href="prescription-details.php?id=<?php echo $presc['id']; ?>" class="btn-add-schedule">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-prescription"></i>
                <p>No active prescriptions found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/patient-footer.php'; ?>