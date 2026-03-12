<?php
$page_title = 'My Appointments';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get filter
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';
$date = isset($_GET['date']) ? sanitize($_GET['date']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$sql = "SELECT a.*, 
               u.full_name as patient_name,
               u.phone as patient_phone,
               u.email as patient_email,
               u.profile_image as patient_image,
               p.blood_group,
               p.date_of_birth,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as patient_age
        FROM appointments a
        JOIN users u ON a.patient_id = u.id
        LEFT JOIN patients p ON u.id = p.user_id
        WHERE a.doctor_id = $doctor_id";

// Apply filters
if ($filter == 'today') {
    $sql .= " AND a.appointment_date = CURDATE()";
} elseif ($filter == 'tomorrow') {
    $sql .= " AND a.appointment_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY)";
} elseif ($filter == 'week') {
    $sql .= " AND YEARWEEK(a.appointment_date) = YEARWEEK(CURDATE())";
} elseif ($filter == 'pending') {
    $sql .= " AND a.status = 'pending'";
} elseif ($filter == 'confirmed') {
    $sql .= " AND a.status = 'confirmed'";
} elseif ($filter == 'completed') {
    $sql .= " AND a.status = 'completed'";
} elseif ($filter == 'cancelled') {
    $sql .= " AND a.status = 'cancelled'";
}

if ($date) {
    $sql .= " AND a.appointment_date = '$date'";
}

if ($search) {
    $sql .= " AND u.full_name LIKE '%$search%'";
}

$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time ASC";

$result = mysqli_query($conn, $sql);

// Get statistics
$stats_sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN appointment_date = CURDATE() THEN 1 ELSE 0 END) as today
              FROM appointments
              WHERE doctor_id = $doctor_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="appointments-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-calendar-check"></i>
            My Appointments
        </h1>
        <div class="header-actions">
            <a href="schedule.php" class="btn btn-outline-primary">
                <i class="fas fa-clock"></i> View Schedule
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card" onclick="window.location.href='?filter=all'">
            <div class="stat-icon bg-primary">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-details">
                <h3>Total</h3>
                <div class="stat-number"><?php echo $stats['total'] ?? 0; ?></div>
                <small>All appointments</small>
            </div>
        </div>

        <div class="stat-card" onclick="window.location.href='?filter=today'">
            <div class="stat-icon bg-info">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-details">
                <h3>Today</h3>
                <div class="stat-number"><?php echo $stats['today'] ?? 0; ?></div>
                <small><?php echo date('d M Y'); ?></small>
            </div>
        </div>

        <div class="stat-card" onclick="window.location.href='?filter=pending'">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-details">
                <h3>Pending</h3>
                <div class="stat-number"><?php echo $stats['pending'] ?? 0; ?></div>
                <small>Awaiting confirmation</small>
            </div>
        </div>

        <div class="stat-card" onclick="window.location.href='?filter=confirmed'">
            <div class="stat-icon bg-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-details">
                <h3>Confirmed</h3>
                <div class="stat-number"><?php echo $stats['confirmed'] ?? 0; ?></div>
                <small>Upcoming visits</small>
            </div>
        </div>

        <div class="stat-card" onclick="window.location.href='?filter=completed'">
            <div class="stat-icon bg-secondary">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-details">
                <h3>Completed</h3>
                <div class="stat-number"><?php echo $stats['completed'] ?? 0; ?></div>
                <small>Past appointments</small>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
        <form method="GET" action="" class="filters-form">
            <div class="filter-group">
                <label for="filter">Filter</label>
                <select name="filter" id="filter" class="form-select">
                    <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Appointments</option>
                    <option value="today" <?php echo $filter == 'today' ? 'selected' : ''; ?>>Today</option>
                    <option value="tomorrow" <?php echo $filter == 'tomorrow' ? 'selected' : ''; ?>>Tomorrow</option>
                    <option value="week" <?php echo $filter == 'week' ? 'selected' : ''; ?>>This Week</option>
                    <option value="pending" <?php echo $filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo $filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="completed" <?php echo $filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="date">Specific Date</label>
                <input type="date" name="date" id="date" class="form-control" value="<?php echo $date; ?>">
            </div>

            <div class="filter-group">
                <label for="search">Search Patient</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Patient name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Apply Filters
                </a>
                <a href="appointments.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Appointments List -->
    <div class="appointments-list-card">
        <div class="card-header">
            <h5>
                <i class="fas fa-list"></i>
                Appointments (<?php echo mysqli_num_rows($result); ?>)
            </h5>
            <div class="view-toggle">
                <button class="btn-view active" data-view="grid">
                    <i class="fas fa-th-large"></i>
                </button>
                <button class="btn-view" data-view="list">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>

        <div class="appointments-grid" id="appointmentsGrid">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while($apt = mysqli_fetch_assoc($result)): ?>
                    <div class="appointment-card status-<?php echo $apt['status']; ?>">
                        <div class="card-status-bar"></div>
                        <div class="card-header">
                            <div class="patient-info">
                                <div class="patient-avatar">
                                    <?php echo strtoupper(substr($apt['patient_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <h6><?php echo $apt['patient_name']; ?></h6>
                                    <span class="patient-age">
                                        <i class="fas fa-birthday-cake"></i> <?php echo $apt['patient_age'] ?? 'N/A'; ?> yrs
                                        <?php if ($apt['blood_group']): ?>
                                            | <i class="fas fa-tint"></i> <?php echo $apt['blood_group']; ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="status-badge <?php echo $apt['status']; ?>">
                                <?php echo ucfirst($apt['status']); ?>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="datetime-info">
                                <div class="date">
                                    <i class="fas fa-calendar-alt"></i>
                                    <?php echo date('d M Y', strtotime($apt['appointment_date'])); ?>
                                </div>
                                <div class="time">
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('h:i A', strtotime($apt['appointment_time'])); ?>
                                </div>
                            </div>

                            <?php if ($apt['symptoms']): ?>
                                <div class="symptoms">
                                    <strong>Symptoms:</strong>
                                    <p><?php echo substr($apt['symptoms'], 0, 100); ?>...</p>
                                </div>
                            <?php endif; ?>

                            <div class="contact-info">
                                <a href="tel:<?php echo $apt['patient_phone']; ?>" class="contact-link">
                                    <i class="fas fa-phone-alt"></i> Call
                                </a>
                                <a href="mailto:<?php echo $apt['patient_email']; ?>" class="contact-link">
                                    <i class="fas fa-envelope"></i> Email
                                </a>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="action-buttons">
                                <a href="view-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <?php if ($apt['status'] == 'pending'): ?>
                                    <a href="confirm-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action success" title="Confirm" onclick="return confirm('Confirm this appointment?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a href="cancel-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action danger" title="Cancel" onclick="return confirm('Cancel this appointment?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php elseif ($apt['status'] == 'confirmed'): ?>
                                    <a href="complete-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action info" title="Mark Completed" onclick="return confirm('Mark this appointment as completed?')">
                                        <i class="fas fa-check-double"></i>
                                    </a>
                                    <a href="cancel-appointment.php?id=<?php echo $apt['id']; ?>" class="btn-action danger" title="Cancel" onclick="return confirm('Cancel this appointment?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>

                                <a href="patient-medical-history.php?patient_id=<?php echo $apt['patient_id']; ?>" class="btn-action" title="Medical History">
                                    <i class="fas fa-notes-medical"></i>
                                </a>
                                <a href="add-prescription.php?patient_id=<?php echo $apt['patient_id']; ?>" class="btn-action" title="Add Prescription">
                                    <i class="fas fa-prescription"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Appointments Found</h3>
                    <p>Try adjusting your filters or check back later.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.appointments-page {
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

.page-title {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
    color: #212529;
}

.page-title i {
    color: #0d6efd;
    margin-right: 10px;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.btn-outline-primary {
    border: 2px solid #0d6efd;
    color: #0d6efd;
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.btn-outline-primary:hover {
    background: #0d6efd;
    color: white;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    cursor: pointer;
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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

.stat-icon.bg-primary { background: #0d6efd; }
.stat-icon.bg-info { background: #0dcaf0; }
.stat-icon.bg-warning { background: #ffc107; }
.stat-icon.bg-success { background: #198754; }
.stat-icon.bg-secondary { background: #6c757d; }

.stat-details h3 {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 5px;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #212529;
    line-height: 1.2;
}

.stat-details small {
    font-size: 0.7rem;
    color: #6c757d;
}

/* Filters Card */
.filters-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.filters-form {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    align-items: end;
}

.filter-group label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}

.filter-actions {
    display: flex;
    gap: 10px;
}

.btn-primary {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #0b5ed7;
}

.btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
}

/* Appointments List */
.appointments-list-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

.appointments-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 20px;
}

.appointment-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #e9ecef;
    position: relative;
}

.appointment-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.card-status-bar {
    height: 4px;
    width: 100%;
}

.appointment-card.status-pending .card-status-bar { background: #ffc107; }
.appointment-card.status-confirmed .card-status-bar { background: #198754; }
.appointment-card.status-completed .card-status-bar { background: #0dcaf0; }
.appointment-card.status-cancelled .card-status-bar { background: #dc3545; }

.card-header {
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 1px solid #e9ecef;
}

.patient-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.patient-avatar {
    width: 40px;
    height: 40px;
    background: #e7f1ff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    font-weight: bold;
    font-size: 1rem;
}

.patient-info h6 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: #212529;
}

.patient-age {
    font-size: 0.7rem;
    color: #6c757d;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-badge.pending { background: #fff3cd; color: #856404; }
.status-badge.confirmed { background: #d1e7dd; color: #0f5132; }
.status-badge.completed { background: #cff4fc; color: #055160; }
.status-badge.cancelled { background: #f8d7da; color: #842029; }

.card-body {
    padding: 15px;
}

.datetime-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 0.85rem;
}

.datetime-info .date,
.datetime-info .time {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #495057;
}

.datetime-info i {
    color: #0d6efd;
    width: 16px;
}

.symptoms {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
}

.symptoms strong {
    font-size: 0.8rem;
    color: #495057;
    display: block;
    margin-bottom: 5px;
}

.symptoms p {
    margin: 0;
    font-size: 0.8rem;
    color: #6c757d;
}

.contact-info {
    display: flex;
    gap: 10px;
}

.contact-link {
    flex: 1;
    padding: 6px;
    background: #f8f9fa;
    border-radius: 6px;
    text-align: center;
    text-decoration: none;
    color: #495057;
    font-size: 0.75rem;
    transition: all 0.3s;
}

.contact-link:hover {
    background: #0d6efd;
    color: white;
}

.card-footer {
    padding: 15px;
    border-top: 1px solid #e9ecef;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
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

.btn-action.success:hover { background: #198754; color: white; }
.btn-action.danger:hover { background: #dc3545; color: white; }
.btn-action.info:hover { background: #0dcaf0; color: white; }
.btn-action:hover { background: #0d6efd; color: white; }

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #212529;
}

/* View Toggle */
.view-toggle {
    display: flex;
    gap: 5px;
}

.btn-view {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    background: white;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-view.active {
    background: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

/* Responsive */
@media (max-width: 1200px) {
    .appointments-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 992px) {
    .filters-form {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .appointments-grid {
        grid-template-columns: 1fr;
    }
    
    .filters-form {
        grid-template-columns: 1fr;
    }
    
    .filter-actions {
        flex-direction: column;
    }
}
</style>

<script>
// View toggle functionality
document.querySelectorAll('.btn-view').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.btn-view').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const view = this.dataset.view;
        const grid = document.getElementById('appointmentsGrid');
        
        if (view === 'list') {
            grid.classList.add('list-view');
        } else {
            grid.classList.remove('list-view');
        }
    });
});

// Auto-submit filter on change
document.getElementById('filter').addEventListener('change', function() {
    this.form.submit();
});

document.getElementById('date').addEventListener('change', function() {
    if (this.value) {
        this.form.submit();
    }
});
</script>

<?php include '../includes/doctor-footer.php'; ?>