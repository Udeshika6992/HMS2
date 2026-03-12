<?php
$page_title = 'My Patients';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get filter and search
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';

// Build query to get unique patients
$sql = "SELECT DISTINCT u.id, u.full_name, u.email, u.phone, u.profile_image,
               p.blood_group, p.gender, p.date_of_birth,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age,
               (SELECT COUNT(*) FROM appointments WHERE patient_id = u.id AND doctor_id = $doctor_id) as visit_count,
               (SELECT MAX(appointment_date) FROM appointments WHERE patient_id = u.id AND doctor_id = $doctor_id) as last_visit,
               (SELECT COUNT(*) FROM medical_records WHERE patient_id = u.id AND doctor_id = $doctor_id) as records_count
        FROM users u
        JOIN patients p ON u.id = p.user_id
        JOIN appointments a ON u.id = a.patient_id
        WHERE a.doctor_id = $doctor_id";

if ($search) {
    $sql .= " AND (u.full_name LIKE '%$search%' OR u.email LIKE '%$search%' OR u.phone LIKE '%$search%')";
}

if ($filter == 'recent') {
    $sql .= " AND a.appointment_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
} elseif ($filter == 'new') {
    $sql .= " AND u.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
}

$sql .= " ORDER BY last_visit DESC";

$result = mysqli_query($conn, $sql);

// Get statistics
$stats_sql = "SELECT 
                COUNT(DISTINCT patient_id) as total_patients,
                COUNT(DISTINCT CASE WHEN appointment_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN patient_id END) as active_patients,
                COUNT(*) as total_visits,
                AVG(TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE())) as avg_age
              FROM appointments a
              JOIN patients p ON a.patient_id = p.user_id
              WHERE a.doctor_id = $doctor_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="my-patients-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-users"></i>
            My Patients
        </h1>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-details">
                <h3>Total Patients</h3>
                <div class="stat-number"><?php echo $stats['total_patients'] ?? 0; ?></div>
                <small>Under your care</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-details">
                <h3>Active Patients</h3>
                <div class="stat-number"><?php echo $stats['active_patients'] ?? 0; ?></div>
                <small>Last 30 days</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-details">
                <h3>Total Visits</h3>
                <div class="stat-number"><?php echo $stats['total_visits'] ?? 0; ?></div>
                <small>All time</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-birthday-cake"></i>
            </div>
            <div class="stat-details">
                <h3>Average Age</h3>
                <div class="stat-number"><?php echo round($stats['avg_age'] ?? 0); ?></div>
                <small>Years</small>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="filters-card">
        <form method="GET" action="" class="filters-form">
            <div class="filter-group">
                <label for="search">Search Patients</label>
                <input type="text" name="search" id="search" class="form-control" 
                       placeholder="Name, email or phone..." value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <div class="filter-group">
                <label for="filter">Filter</label>
                <select name="filter" id="filter" class="form-select">
                    <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Patients</option>
                    <option value="recent" <?php echo $filter == 'recent' ? 'selected' : ''; ?>>Recent (30 days)</option>
                    <option value="new" <?php echo $filter == 'new' ? 'selected' : ''; ?>>New Patients</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Apply
                </button>
                <a href="my-patients.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Patients Grid -->
    <div class="patients-grid">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while($patient = mysqli_fetch_assoc($result)): ?>
                <div class="patient-card">
                    <div class="patient-header">
                        <div class="patient-avatar-large">
                            <?php echo strtoupper(substr($patient['full_name'], 0, 1)); ?>
                        </div>
                        <div class="patient-info">
                            <h3><?php echo $patient['full_name']; ?></h3>
                            <span class="patient-id">ID: #<?php echo $patient['id']; ?></span>
                        </div>
                    </div>

                    <div class="patient-details">
                        <div class="detail-item">
                            <i class="fas fa-phone-alt"></i>
                            <span><?php echo $patient['phone'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $patient['email']; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-tint"></i>
                            <span>Blood Group: <?php echo $patient['blood_group'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-birthday-cake"></i>
                            <span>Age: <?php echo $patient['age'] ?? 'N/A'; ?> years</span>
                        </div>
                    </div>

                    <div class="patient-stats">
                        <div class="stat">
                            <span class="value"><?php echo $patient['visit_count']; ?></span>
                            <span class="label">Visits</span>
                        </div>
                        <div class="stat">
                            <span class="value"><?php echo $patient['records_count']; ?></span>
                            <span class="label">Records</span>
                        </div>
                        <div class="stat">
                            <span class="value"><?php echo $patient['last_visit'] ? date('d M', strtotime($patient['last_visit'])) : 'New'; ?></span>
                            <span class="label">Last Visit</span>
                        </div>
                    </div>

                    <div class="patient-actions">
                        <a href="patient-details.php?id=<?php echo $patient['id']; ?>" class="btn-action" title="View Details">
                            <i class="fas fa-eye"></i> View Profile
                        </a>
                        <a href="patient-medical-history.php?patient_id=<?php echo $patient['id']; ?>" class="btn-action" title="Medical History">
                            <i class="fas fa-notes-medical"></i> History
                        </a>
                        <a href="add-medical-record.php?patient_id=<?php echo $patient['id']; ?>" class="btn-action" title="Add Record">
                            <i class="fas fa-plus-circle"></i> Add Record
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>No Patients Found</h3>
                <p>You haven't treated any patients yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.my-patients-page {
    padding: 20px;
}

/* Page Header */
.page-header {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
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
.stat-icon.bg-success { background: #198754; }
.stat-icon.bg-info { background: #0dcaf0; }
.stat-icon.bg-warning { background: #ffc107; }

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

/* Filters */
.filters-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.filters-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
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

/* Patients Grid */
.patients-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.patient-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: all 0.3s;
}

.patient-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.patient-header {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    color: white;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.patient-avatar-large {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    font-weight: bold;
}

.patient-info h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.patient-id {
    font-size: 0.8rem;
    opacity: 0.9;
}

.patient-details {
    padding: 20px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 0.9rem;
    color: #495057;
}

.detail-item i {
    width: 20px;
    color: #0d6efd;
}

.patient-stats {
    display: flex;
    border-top: 1px solid #e9ecef;
    border-bottom: 1px solid #e9ecef;
}

.stat {
    flex: 1;
    text-align: center;
    padding: 15px;
}

.stat .value {
    display: block;
    font-size: 1.2rem;
    font-weight: 700;
    color: #212529;
}

.stat .label {
    font-size: 0.7rem;
    color: #6c757d;
}

.patient-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    padding: 15px;
}

.btn-action {
    padding: 8px;
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: #495057;
    font-size: 0.75rem;
    text-align: center;
    transition: all 0.3s;
}

.btn-action i {
    display: block;
    margin-bottom: 4px;
    color: #0d6efd;
}

.btn-action:hover {
    background: #0d6efd;
    color: white;
}

.btn-action:hover i {
    color: white;
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px;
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
    color: #212529;
}

/* Responsive */
@media (max-width: 1200px) {
    .patients-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .patients-grid {
        grid-template-columns: 1fr;
    }
    
    .filters-form {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>