<?php
$page_title = 'Doctor Dashboard';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get doctor details
$doctor_sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about
               FROM users u
               JOIN doctors d ON u.id = d.user_id
               WHERE u.id = $doctor_id";
$doctor_result = mysqli_query($conn, $doctor_sql);
$doctor = mysqli_fetch_assoc($doctor_result);

// Get today's appointments
$today = date('Y-m-d');
$today_sql = "SELECT a.*, u.full_name as patient_name, u.phone, u.email
              FROM appointments a
              JOIN users u ON a.patient_id = u.id
              WHERE a.doctor_id = $doctor_id AND a.appointment_date = '$today'
              ORDER BY a.appointment_time ASC";
$today_result = mysqli_query($conn, $today_sql);
$today_count = mysqli_num_rows($today_result);

// Get upcoming appointments
$upcoming_sql = "SELECT a.*, u.full_name as patient_name, u.phone
                FROM appointments a
                JOIN users u ON a.patient_id = u.id
                WHERE a.doctor_id = $doctor_id 
                AND a.appointment_date >= '$today'
                AND a.status IN ('pending', 'confirmed')
                ORDER BY a.appointment_date ASC, a.appointment_time ASC
                LIMIT 10";
$upcoming_result = mysqli_query($conn, $upcoming_sql);

// Get patient statistics
$stats_sql = "SELECT 
                COUNT(DISTINCT patient_id) as total_patients,
                COUNT(*) as total_appointments,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_appointments,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_appointments
              FROM appointments
              WHERE doctor_id = $doctor_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);

// Get monthly appointments for chart
$monthly_sql = "SELECT 
                  DATE_FORMAT(appointment_date, '%b') as month,
                  COUNT(*) as count
                FROM appointments
                WHERE doctor_id = $doctor_id
                AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(appointment_date, '%Y-%m')
                ORDER BY appointment_date ASC";
$monthly_result = mysqli_query($conn, $monthly_sql);
$monthly_labels = [];
$monthly_data = [];
while ($row = mysqli_fetch_assoc($monthly_result)) {
    $monthly_labels[] = $row['month'];
    $monthly_data[] = $row['count'];
}
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="doctor-dashboard">
    <!-- Welcome Card -->
    <div class="welcome-card">
        <div class="welcome-content">
            <h2>Welcome back, Dr. <?php echo $doctor['full_name']; ?>! 👋</h2>
            <p><?php echo date('l, F j, Y'); ?></p>
            <div class="doctor-info">
                <span class="badge bg-primary"><i class="fas fa-stethoscope"></i> <?php echo $doctor['specialization']; ?></span>
                <span class="badge bg-info"><i class="fas fa-briefcase"></i> <?php echo $doctor['experience']; ?> years exp</span>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="stat-item">
                <span class="stat-value"><?php echo $today_count; ?></span>
                <span class="stat-label">Today's Appointments</span>
            </div>
            <div class="stat-item">
                <span class="stat-value"><?php echo $stats['total_patients'] ?? 0; ?></span>
                <span class="stat-label">Total Patients</span>
            </div>
            <div class="stat-item">
                <span class="stat-value"><?php echo $stats['completed_appointments'] ?? 0; ?></span>
                <span class="stat-label">Completed</span>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-details">
                <h3>Total Appointments</h3>
                <div class="stat-number"><?php echo $stats['total_appointments'] ?? 0; ?></div>
                <small>Lifetime appointments</small>
            </div>
        </div>

        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-details">
                <h3>Completed</h3>
                <div class="stat-number"><?php echo $stats['completed_appointments'] ?? 0; ?></div>
                <small><?php echo $stats['total_appointments'] > 0 ? round(($stats['completed_appointments'] / $stats['total_appointments']) * 100, 1) : 0; ?>% success rate</small>
            </div>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-details">
                <h3>Pending</h3>
                <div class="stat-number"><?php echo ($stats['total_appointments'] ?? 0) - ($stats['completed_appointments'] ?? 0) - ($stats['cancelled_appointments'] ?? 0); ?></div>
                <small>Awaiting consultation</small>
            </div>
        </div>

        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-details">
                <h3>Unique Patients</h3>
                <div class="stat-number"><?php echo $stats['total_patients'] ?? 0; ?></div>
                <small>Under your care</small>
            </div>
        </div>
    </div>

    <!-- Charts and Today's Schedule -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="chart-card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-line"></i> Appointments Overview (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="appointmentsChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="today-schedule-card">
                <div class="card-header">
                    <h5><i class="fas fa-calendar-day"></i> Today's Schedule</h5>
                    <a href="appointments.php?filter=today" class="btn-view-all">View All</a>
                </div>
                <div class="schedule-list">
                    <?php if ($today_result && mysqli_num_rows($today_result) > 0): ?>
                        <?php while($apt = mysqli_fetch_assoc($today_result)): ?>
                            <div class="schedule-item">
                                <div class="time">
                                    <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
                                </div>
                                <div class="patient-info">
                                    <h6><?php echo $apt['patient_name']; ?></h6>
                                    <span class="patient-contact">
                                        <i class="fas fa-phone-alt"></i> <?php echo $apt['phone'] ?? 'N/A'; ?>
                                    </span>
                                </div>
                                <div class="status <?php echo $apt['status']; ?>">
                                    <?php echo ucfirst($apt['status']); ?>
                                </div>
                                <a href="view-appointment.php?id=<?php echo $apt['id']; ?>" class="action-btn" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-check"></i>
                            <p>No appointments scheduled for today</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="upcoming-card">
        <div class="card-header">
            <h5><i class="fas fa-calendar-alt"></i> Upcoming Appointments</h5>
            <a href="appointments.php" class="btn-view-all">View All</a>
        </div>
        <div class="table-responsive">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($upcoming_result && mysqli_num_rows($upcoming_result) > 0): ?>
                        <?php while($apt = mysqli_fetch_assoc($upcoming_result)): ?>
                            <tr>
                                <td>
                                    <div class="patient-cell">
                                        <div class="patient-avatar">
                                            <?php echo strtoupper(substr($apt['patient_name'], 0, 1)); ?>
                                        </div>
                                        <?php echo $apt['patient_name']; ?>
                                    </div>
                                </td>
                                <td><?php echo date('d M Y', strtotime($apt['appointment_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $apt['status'] == 'confirmed' ? 'success' : 
                                            ($apt['status'] == 'pending' ? 'warning' : 
                                            ($apt['status'] == 'completed' ? 'info' : 'danger')); 
                                    ?>"><?php echo ucfirst($apt['status']); ?></span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="view-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="patient-medical-history.php?patient_id=<?php echo $apt['patient_id']; ?>" class="btn-action" title="Medical History">
                                            <i class="fas fa-notes-medical"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No upcoming appointments</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.doctor-dashboard {
    padding: 20px;
}

/* Welcome Card */
.welcome-card {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.welcome-content h2 {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.welcome-content p {
    margin-bottom: 15px;
    opacity: 0.9;
}

.doctor-info .badge {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 8px 15px;
    margin-right: 10px;
    font-size: 0.85rem;
}

.welcome-stats {
    display: flex;
    gap: 30px;
}

.stat-item {
    text-align: center;
}

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    display: block;
    line-height: 1.2;
}

.stat-label {
    font-size: 0.85rem;
    opacity: 0.9;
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
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card.primary { border-left: 4px solid #0d6efd; }
.stat-card.success { border-left: 4px solid #198754; }
.stat-card.warning { border-left: 4px solid #ffc107; }
.stat-card.info { border-left: 4px solid #0dcaf0; }

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
}

.primary .stat-icon { background: #e7f1ff; color: #0d6efd; }
.success .stat-icon { background: #d1e7dd; color: #198754; }
.warning .stat-icon { background: #fff3cd; color: #ffc107; }
.info .stat-icon { background: #cff4fc; color: #0dcaf0; }

.stat-details h3 {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 5px;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: #212529;
    line-height: 1.2;
}

.stat-details small {
    font-size: 0.75rem;
    color: #6c757d;
}

/* Chart Card */
.chart-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    height: 100%;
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
    font-weight: 600;
    color: #495057;
}

.card-header h5 i {
    margin-right: 8px;
    color: #0d6efd;
}

.btn-view-all {
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
}

.btn-view-all:hover {
    text-decoration: underline;
}

.card-body {
    padding: 20px;
}

/* Today's Schedule */
.today-schedule-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    height: 100%;
}

.schedule-list {
    max-height: 400px;
    overflow-y: auto;
    padding: 15px;
}

.schedule-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px;
    border-radius: 10px;
    background: #f8f9fa;
    margin-bottom: 10px;
    transition: all 0.3s;
}

.schedule-item:hover {
    background: #e9ecef;
}

.schedule-item .time {
    font-weight: 600;
    color: #0d6efd;
    min-width: 80px;
}

.patient-info {
    flex: 1;
}

.patient-info h6 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: #212529;
}

.patient-contact {
    font-size: 0.75rem;
    color: #6c757d;
}

.status {
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status.pending { background: #fff3cd; color: #856404; }
.status.confirmed { background: #d1e7dd; color: #0f5132; }
.status.completed { background: #cff4fc; color: #055160; }
.status.cancelled { background: #f8d7da; color: #842029; }

.action-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #495057;
    text-decoration: none;
    transition: all 0.3s;
}

.action-btn:hover {
    background: #0d6efd;
    color: white;
}

/* Upcoming Appointments */
.upcoming-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-top: 30px;
}

.appointments-table {
    width: 100%;
    border-collapse: collapse;
}

.appointments-table th {
    background: #f8f9fa;
    padding: 15px 20px;
    text-align: left;
    font-size: 0.85rem;
    font-weight: 600;
    color: #495057;
    border-bottom: 1px solid #e9ecef;
}

.appointments-table td {
    padding: 15px 20px;
    border-bottom: 1px solid #e9ecef;
    font-size: 0.9rem;
}

.patient-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.patient-avatar {
    width: 35px;
    height: 35px;
    background: #e7f1ff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    font-weight: bold;
}

.action-group {
    display: flex;
    gap: 5px;
}

.btn-action {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #495057;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-action:hover {
    background: #0d6efd;
    color: white;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 30px 20px;
    color: #6c757d;
}

.empty-state i {
    font-size: 2.5rem;
    margin-bottom: 10px;
    color: #dee2e6;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .welcome-card {
        flex-direction: column;
        text-align: center;
    }
    
    .welcome-stats {
        margin-top: 20px;
    }
}
</style>

<script>
// Appointments Chart
const ctx = document.getElementById('appointmentsChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($monthly_labels); ?>,
        datasets: [{
            label: 'Appointments',
            data: <?php echo json_encode($monthly_data); ?>,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            borderWidth: 3,
            pointBackgroundColor: '#0d6efd',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

<?php include '../includes/doctor-footer.php'; ?>