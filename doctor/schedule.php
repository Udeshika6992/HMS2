<?php
$page_title = 'My Schedule';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get doctor's schedule settings
$schedule_sql = "SELECT * FROM doctors WHERE user_id = $doctor_id";
$schedule_result = mysqli_query($conn, $schedule_sql);
$schedule = mysqli_fetch_assoc($schedule_result);

// Get current week's appointments
$week_start = isset($_GET['week_start']) ? $_GET['week_start'] : date('Y-m-d', strtotime('monday this week'));
$week_end = date('Y-m-d', strtotime($week_start . ' +6 days'));

$appointments_sql = "SELECT a.*, u.full_name as patient_name, u.phone
                     FROM appointments a
                     JOIN users u ON a.patient_id = u.id
                     WHERE a.doctor_id = $doctor_id 
                     AND a.appointment_date BETWEEN '$week_start' AND '$week_end'
                     ORDER BY a.appointment_date, a.appointment_time";
$appointments_result = mysqli_query($conn, $appointments_sql);

// Organize appointments by day
$appointments_by_day = [];
while ($apt = mysqli_fetch_assoc($appointments_result)) {
    $day = date('Y-m-d', strtotime($apt['appointment_date']));
    if (!isset($appointments_by_day[$day])) {
        $appointments_by_day[$day] = [];
    }
    $appointments_by_day[$day][] = $apt;
}

// Generate week days
$week_days = [];
for ($i = 0; $i < 7; $i++) {
    $date = date('Y-m-d', strtotime($week_start . " +$i days"));
    $week_days[] = [
        'date' => $date,
        'day' => date('l', strtotime($date)),
        'day_short' => date('D', strtotime($date)),
        'day_num' => date('j', strtotime($date)),
        'month' => date('M', strtotime($date))
    ];
}

// Calculate statistics
$total_appointments = 0;
$completed = 0;
$pending = 0;
$cancelled = 0;

foreach ($appointments_by_day as $day_appointments) {
    $total_appointments += count($day_appointments);
    foreach ($day_appointments as $apt) {
        if ($apt['status'] == 'completed') $completed++;
        elseif ($apt['status'] == 'pending') $pending++;
        elseif ($apt['status'] == 'cancelled') $cancelled++;
    }
}
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="schedule-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-calendar-alt"></i>
            My Schedule
        </h1>
        <div class="header-actions">
            <a href="set-availability.php" class="btn btn-primary">
                <i class="fas fa-clock"></i> Set Availability
            </a>
        </div>
    </div>

    <!-- Schedule Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>Total This Week</h3>
                <span class="value"><?php echo $total_appointments; ?></span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>Completed</h3>
                <span class="value"><?php echo $completed; ?></span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>Pending</h3>
                <span class="value"><?php echo $pending; ?></span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-calendar-week"></i>
            </div>
            <div class="stat-info">
                <h3>Available Slots</h3>
                <span class="value"><?php 
                    $available_slots = 0;
                    if ($schedule['available_days']) {
                        $days = explode(',', $schedule['available_days']);
                        $available_slots = count($days) * 8; // Rough estimate
                    }
                    echo $available_slots;
                ?></span>
            </div>
        </div>
    </div>

    <!-- Week Navigation -->
    <div class="week-navigation">
        <a href="?week_start=<?php echo date('Y-m-d', strtotime($week_start . ' -7 days')); ?>" class="nav-btn">
            <i class="fas fa-chevron-left"></i> Previous Week
        </a>
        <h3>Week of <?php echo date('F j, Y', strtotime($week_start)); ?></h3>
        <a href="?week_start=<?php echo date('Y-m-d', strtotime($week_start . ' +7 days')); ?>" class="nav-btn">
            Next Week <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <!-- Schedule Grid -->
    <div class="schedule-grid">
        <?php foreach ($week_days as $day): 
            $day_appointments = $appointments_by_day[$day['date']] ?? [];
            $is_today = ($day['date'] == date('Y-m-d'));
        ?>
            <div class="day-column <?php echo $is_today ? 'today' : ''; ?>">
                <div class="day-header">
                    <span class="day-name"><?php echo $day['day_short']; ?></span>
                    <span class="day-date"><?php echo $day['day_num']; ?> <?php echo $day['month']; ?></span>
                    <?php if ($is_today): ?>
                        <span class="today-badge">Today</span>
                    <?php endif; ?>
                </div>
                
                <div class="appointments-list">
                    <?php if (!empty($day_appointments)): ?>
                        <?php foreach ($day_appointments as $apt): ?>
                            <div class="appointment-item status-<?php echo $apt['status']; ?>">
                                <div class="appointment-time">
                                    <i class="far fa-clock"></i>
                                    <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
                                </div>
                                <div class="appointment-patient">
                                    <strong><?php echo $apt['patient_name']; ?></strong>
                                </div>
                                <div class="appointment-status">
                                    <span class="status-badge <?php echo $apt['status']; ?>">
                                        <?php echo ucfirst($apt['status']); ?>
                                    </span>
                                </div>
                                <div class="appointment-actions">
                                    <a href="view-appointment.php?id=<?php echo $apt['id']; ?>" class="action-btn" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-slot">
                            <i class="fas fa-calendar-plus"></i>
                            <span>No appointments</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Availability Summary -->
    <div class="availability-card">
        <div class="card-header">
            <h5><i class="fas fa-clock"></i> Your Availability</h5>
            <a href="set-availability.php" class="btn-edit">Edit Schedule</a>
        </div>
        <div class="card-body">
            <?php if ($schedule['available_days']): ?>
                <div class="availability-days">
                    <?php 
                    $days_map = [
                        'Mon' => 'Monday',
                        'Tue' => 'Tuesday',
                        'Wed' => 'Wednesday',
                        'Thu' => 'Thursday',
                        'Fri' => 'Friday',
                        'Sat' => 'Saturday',
                        'Sun' => 'Sunday'
                    ];
                    $available_days = explode(',', $schedule['available_days']);
                    ?>
                    <?php foreach ($available_days as $day): ?>
                        <span class="day-badge">
                            <?php echo $days_map[$day] ?? $day; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                <div class="availability-time">
                    <i class="fas fa-hourglass-start"></i> Start: <?php echo date('h:i A', strtotime($schedule['available_time_start'])); ?>
                    <i class="fas fa-hourglass-end ms-3"></i> End: <?php echo date('h:i A', strtotime($schedule['available_time_end'])); ?>
                </div>
            <?php else: ?>
                <p class="text-muted">No availability set. <a href="set-availability.php">Set your schedule now</a>.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.schedule-page {
    padding: 20px;
}

/* Page Header */
.page-header {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

/* Stats Grid */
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
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
}

.stat-icon.bg-primary { background: #0d6efd; }
.stat-icon.bg-success { background: #198754; }
.stat-icon.bg-warning { background: #ffc107; }
.stat-icon.bg-info { background: #0dcaf0; }

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.85rem;
    color: #6c757d;
}

.stat-info .value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #212529;
}

/* Week Navigation */
.week-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 15px 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.nav-btn {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.3s;
}

.nav-btn:hover {
    background: #e7f1ff;
}

.week-navigation h3 {
    margin: 0;
    font-size: 1.1rem;
    color: #495057;
}

/* Schedule Grid */
.schedule-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 15px;
    margin-bottom: 30px;
}

.day-column {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    min-height: 500px;
    display: flex;
    flex-direction: column;
}

.day-column.today {
    border: 2px solid #0d6efd;
    box-shadow: 0 5px 15px rgba(13,110,253,0.2);
}

.day-header {
    background: #f8f9fa;
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #e9ecef;
    position: relative;
}

.day-name {
    display: block;
    font-weight: 600;
    color: #495057;
    text-transform: uppercase;
    font-size: 0.85rem;
}

.day-date {
    display: block;
    font-size: 1.3rem;
    font-weight: 700;
    color: #212529;
    margin-top: 5px;
}

.today-badge {
    position: absolute;
    top: 5px;
    right: 5px;
    background: #0d6efd;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
}

.appointments-list {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
}

.appointment-item {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 10px;
    border-left: 4px solid;
    transition: all 0.3s;
}

.appointment-item:hover {
    transform: translateX(-5px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.appointment-item.status-pending { border-left-color: #ffc107; }
.appointment-item.status-confirmed { border-left-color: #0d6efd; }
.appointment-item.status-completed { border-left-color: #198754; }
.appointment-item.status-cancelled { border-left-color: #dc3545; }

.appointment-time {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 5px;
}

.appointment-time i {
    margin-right: 4px;
}

.appointment-patient {
    margin-bottom: 8px;
}

.appointment-patient strong {
    font-size: 0.9rem;
    color: #212529;
}

.status-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 500;
}

.status-badge.pending { background: #fff3cd; color: #856404; }
.status-badge.confirmed { background: #cfe2ff; color: #0a58ca; }
.status-badge.completed { background: #d1e7dd; color: #0f5132; }
.status-badge.cancelled { background: #f8d7da; color: #842029; }

.appointment-actions {
    margin-top: 8px;
    text-align: right;
}

.action-btn {
    display: inline-block;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    background: white;
    color: #6c757d;
    text-align: center;
    line-height: 28px;
    transition: all 0.3s;
}

.action-btn:hover {
    background: #0d6efd;
    color: white;
}

.empty-slot {
    text-align: center;
    color: #adb5bd;
    padding: 20px 0;
}

.empty-slot i {
    font-size: 1.5rem;
    display: block;
    margin-bottom: 8px;
}

/* Availability Card */
.availability-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h5 {
    margin: 0;
    font-size: 1rem;
    color: #495057;
}

.card-header h5 i {
    color: #0d6efd;
    margin-right: 8px;
}

.btn-edit {
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.85rem;
}

.card-body {
    padding: 20px;
}

.availability-days {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}

.day-badge {
    background: #e7f1ff;
    color: #0d6efd;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
}

.availability-time {
    color: #495057;
    font-size: 0.95rem;
}

.availability-time i {
    color: #0d6efd;
    margin-right: 5px;
}

/* Responsive */
@media (max-width: 992px) {
    .schedule-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .week-navigation {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .schedule-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>