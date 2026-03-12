<?php
$page_title = 'My Appointments';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get filter
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';

// Build query
$sql = "SELECT a.*, u.full_name as doctor_name, u.profile_image as doctor_image,
               d.specialization
        FROM appointments a
        JOIN users u ON a.doctor_id = u.id
        LEFT JOIN doctors d ON u.id = d.user_id
        WHERE a.patient_id = $patient_id";

// Apply filters
if ($filter == 'upcoming') {
    $sql .= " AND a.appointment_date >= CURDATE() AND a.status IN ('pending', 'confirmed')";
} elseif ($filter == 'past') {
    $sql .= " AND a.appointment_date < CURDATE()";
} elseif ($filter == 'pending') {
    $sql .= " AND a.status = 'pending'";
} elseif ($filter == 'confirmed') {
    $sql .= " AND a.status = 'confirmed'";
} elseif ($filter == 'completed') {
    $sql .= " AND a.status = 'completed'";
} elseif ($filter == 'cancelled') {
    $sql .= " AND a.status = 'cancelled'";
}

$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = mysqli_query($conn, $sql);

// Get statistics
$stats_sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN appointment_date >= CURDATE() AND status IN ('pending', 'confirmed') THEN 1 ELSE 0 END) as upcoming
              FROM appointments
              WHERE patient_id = $patient_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
?>
<?php include '../includes/patient-header.php'; ?>

<div class="my-appointments-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-calendar-check"></i>
            My Appointments
        </h1>
        <div class="header-actions">
            <a href="book-appointment.php" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Book New Appointment
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card" onclick="window.location.href='?filter=all'">
            <div class="stat-icon bg-primary">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-info">
                <h3>Total</h3>
                <span class="stat-value"><?php echo $stats['total'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card" onclick="window.location.href='?filter=upcoming'">
            <div class="stat-icon bg-success">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>Upcoming</h3>
                <span class="stat-value"><?php echo $stats['upcoming'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card" onclick="window.location.href='?filter=pending'">
            <div class="stat-icon bg-warning">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-info">
                <h3>Pending</h3>
                <span class="stat-value"><?php echo $stats['pending'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card" onclick="window.location.href='?filter=completed'">
            <div class="stat-icon bg-info">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3>Completed</h3>
                <span class="stat-value"><?php echo $stats['completed'] ?? 0; ?></span>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="?filter=all" class="filter-tab <?php echo $filter == 'all' ? 'active' : ''; ?>">All</a>
        <a href="?filter=upcoming" class="filter-tab <?php echo $filter == 'upcoming' ? 'active' : ''; ?>">Upcoming</a>
        <a href="?filter=past" class="filter-tab <?php echo $filter == 'past' ? 'active' : ''; ?>">Past</a>
        <a href="?filter=pending" class="filter-tab <?php echo $filter == 'pending' ? 'active' : ''; ?>">Pending</a>
        <a href="?filter=confirmed" class="filter-tab <?php echo $filter == 'confirmed' ? 'active' : ''; ?>">Confirmed</a>
        <a href="?filter=completed" class="filter-tab <?php echo $filter == 'completed' ? 'active' : ''; ?>">Completed</a>
        <a href="?filter=cancelled" class="filter-tab <?php echo $filter == 'cancelled' ? 'active' : ''; ?>">Cancelled</a>
    </div>

    <!-- Appointments List -->
    <div class="appointments-list">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while($apt = mysqli_fetch_assoc($result)): ?>
                <div class="appointment-card status-<?php echo $apt['status']; ?>">
                    <div class="appointment-header">
                        <div class="doctor-info">
                            <div class="doctor-avatar">
                                <?php echo strtoupper(substr($apt['doctor_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <h4>Dr. <?php echo $apt['doctor_name']; ?></h4>
                                <p class="specialization"><?php echo $apt['specialization'] ?? 'General Practitioner'; ?></p>
                            </div>
                        </div>
                        <div class="status-badge <?php echo $apt['status']; ?>">
                            <?php echo ucfirst($apt['status']); ?>
                        </div>
                    </div>

                    <div class="appointment-body">
                        <div class="datetime-info">
                            <div class="date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo date('l, d F Y', strtotime($apt['appointment_date'])); ?>
                            </div>
                            <div class="time">
                                <i class="fas fa-clock"></i>
                                <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
                            </div>
                        </div>

                        <?php if ($apt['symptoms']): ?>
                            <div class="symptoms">
                                <strong>Reason for visit:</strong>
                                <p><?php echo $apt['symptoms']; ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($apt['notes']): ?>
                            <div class="notes">
                                <strong>Doctor's notes:</strong>
                                <p><?php echo $apt['notes']; ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="appointment-footer">
                        <div class="action-buttons">
                            <a href="view-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action view" title="View Details">
                                <i class="fas fa-eye"></i> View
                            </a>
                            
                            <?php if ($apt['status'] == 'pending' || $apt['status'] == 'confirmed'): ?>
                                <?php if (strtotime($apt['appointment_date']) > strtotime('+2 hours')): ?>
                                    <a href="reschedule-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action reschedule" title="Reschedule">
                                        <i class="fas fa-calendar-alt"></i> Reschedule
                                    </a>
                                    <a href="cancel-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action cancel" title="Cancel" 
                                       onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($apt['status'] == 'completed'): ?>
                                <a href="feedback.php?doctor_id=<?php echo $apt['doctor_id']; ?>" class="btn-action feedback" title="Give Feedback">
                                    <i class="fas fa-star"></i> Rate Doctor
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <h3>No Appointments Found</h3>
                <p>You haven't booked any appointments yet.</p>
                <a href="book-appointment.php" class="btn btn-primary">
                    <i class="fas fa-calendar-plus"></i> Book Your First Appointment
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.my-appointments-page {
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
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    cursor: pointer;
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.bg-primary { background: #10b981; }
.stat-icon.bg-success { background: #059669; }
.stat-icon.bg-warning { background: #f59e0b; }
.stat-icon.bg-info { background: #3b82f6; }

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.8rem;
    color: #6c757d;
}

.stat-value {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1f2937;
}

/* Filter Tabs */
.filter-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
    background: white;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.filter-tab {
    padding: 8px 16px;
    border-radius: 20px;
    text-decoration: none;
    color: #6c757d;
    font-size: 0.85rem;
    transition: all 0.3s;
}

.filter-tab:hover {
    background: #f8f9fa;
    color: #10b981;
}

.filter-tab.active {
    background: #10b981;
    color: white;
}

/* Appointments List */
.appointments-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.appointment-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    border-left: 4px solid;
}

.appointment-card.status-pending { border-left-color: #f59e0b; }
.appointment-card.status-confirmed { border-left-color: #10b981; }
.appointment-card.status-completed { border-left-color: #3b82f6; }
.appointment-card.status-cancelled { border-left-color: #ef4444; }

.appointment-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.doctor-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.doctor-avatar {
    width: 50px;
    height: 50px;
    background: #10b981;
    border-radius: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.3rem;
    font-weight: bold;
}

.doctor-info h4 {
    margin: 0 0 5px 0;
    font-size: 1.1rem;
}

.specialization {
    margin: 0;
    color: #6c757d;
    font-size: 0.85rem;
}

.status-badge {
    padding: 6px 15px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-badge.pending { background: #fff3cd; color: #856404; }
.status-badge.confirmed { background: #d1e7dd; color: #0f5132; }
.status-badge.completed { background: #cfe2ff; color: #0a58ca; }
.status-badge.cancelled { background: #f8d7da; color: #842029; }

.appointment-body {
    padding: 20px;
}

.datetime-info {
    display: flex;
    gap: 30px;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e9ecef;
}

.date, .time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #4b5563;
}

.date i, .time i {
    color: #10b981;
    width: 18px;
}

.symptoms, .notes {
    margin-top: 15px;
}

.symptoms strong, .notes strong {
    display: block;
    margin-bottom: 5px;
    color: #4b5563;
    font-size: 0.85rem;
}

.symptoms p, .notes p {
    margin: 0;
    color: #1f2937;
    font-size: 0.9rem;
    background: #f8f9fa;
    padding: 12px;
    border-radius: 8px;
}

.appointment-footer {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.action-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-action {
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s;
}

.btn-action.view {
    background: #e7f1ff;
    color: #0d6efd;
}

.btn-action.reschedule {
    background: #fff3cd;
    color: #856404;
}

.btn-action.cancel {
    background: #f8d7da;
    color: #842029;
}

.btn-action.feedback {
    background: #d1e7dd;
    color: #0f5132;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 16px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #1f2937;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 25px;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
    }
    
    .appointment-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .datetime-info {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>