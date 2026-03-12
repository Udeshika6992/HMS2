<?php
$page_title = 'Manage Doctors';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$department = isset($_GET['department']) ? sanitize($_GET['department']) : '';
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'name';
$order = isset($_GET['order']) ? sanitize($_GET['order']) : 'ASC';

// Build query with sorting
$sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.department_id, d.about,
               dep.name as department_name,
               (SELECT COUNT(*) FROM appointments WHERE doctor_id = u.id) as total_appointments,
               (SELECT COUNT(*) FROM appointments WHERE doctor_id = u.id AND status = 'completed') as completed_appointments,
               (SELECT AVG(rating) FROM feedback WHERE doctor_id = u.id) as avg_rating,
               (SELECT COUNT(*) FROM feedback WHERE doctor_id = u.id) as total_reviews
        FROM users u 
        JOIN doctors d ON u.id = d.user_id 
        LEFT JOIN departments dep ON d.department_id = dep.id
        WHERE u.role = 'doctor'";

if ($search) {
    $sql .= " AND (u.full_name LIKE '%$search%' OR d.specialization LIKE '%$search%' OR d.qualification LIKE '%$search%')";
}
if ($department) {
    $sql .= " AND d.department_id = '$department'";
}
if ($status !== '') {
    $is_active = ($status == 'active') ? 1 : 0;
    $sql .= " AND u.is_active = $is_active";
}

// Apply sorting
switch($sort) {
    case 'name':
        $sql .= " ORDER BY u.full_name $order";
        break;
    case 'experience':
        $sql .= " ORDER BY d.experience $order";
        break;
    case 'appointments':
        $sql .= " ORDER BY total_appointments $order";
        break;
    case 'rating':
        $sql .= " ORDER BY avg_rating $order DESC";
        break;
    default:
        $sql .= " ORDER BY u.full_name ASC";
}

$result = mysqli_query($conn, $sql);

// Get departments for filter
$dept_sql = "SELECT * FROM departments ORDER BY name ASC";
$dept_result = mysqli_query($conn, $dept_sql);

// Get statistics
$stats_sql = "SELECT 
                COUNT(*) as total_doctors,
                SUM(CASE WHEN u.is_active = 1 THEN 1 ELSE 0 END) as active_doctors,
                AVG(d.experience) as avg_experience,
                COUNT(DISTINCT d.department_id) as departments_covered,
                (SELECT AVG(rating) FROM feedback) as overall_rating
              FROM users u 
              JOIN doctors d ON u.id = d.user_id 
              WHERE u.role = 'doctor'";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
$overall_rating = round($stats['overall_rating'] ?? 4.5, 1);
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<!-- Custom CSS -->
<style>
:root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --primary-light: #3b82f6;
    --secondary: #64748b;
    --success: #10b981;
    --success-light: #d1fae5;
    --warning: #f59e0b;
    --warning-light: #fed7aa;
    --danger: #ef4444;
    --danger-light: #fee2e2;
    --info: #3b82f6;
    --info-light: #dbeafe;
    --light: #f8fafc;
    --dark: #1e293b;
    --border: #e2e8f0;
    --border-light: #f1f5f9;
}

/* Dashboard Wrapper */
.dashboard-wrapper {
    display: flex;
    min-height: 100vh;
    background: linear-gradient(135deg, #f0f9ff 0%, #e6f0fa 100%);
}

/* Main Content Area */
.main-content {
    flex: 1;
    margin-left: var(--sidebar-width, 280px);
    padding: 25px;
    transition: margin-left 0.3s ease;
    min-height: 100vh;
}

/* Page Header */
.page-header {
    background: white;
    padding: 25px 30px;
    border-radius: 20px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-left: 5px solid var(--primary);
}

.page-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--dark);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 15px;
}

.page-title i {
    color: var(--primary);
    background: rgba(37, 99, 235, 0.1);
    padding: 12px;
    border-radius: 14px;
    font-size: 1.5rem;
}

.page-title span {
    font-size: 1rem;
    color: var(--secondary);
    font-weight: 400;
    margin-left: 10px;
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.05);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--primary-light));
    opacity: 0;
    transition: opacity 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
}

.stat-card:hover::before {
    opacity: 1;
}

.stat-info h3 {
    font-size: 0.85rem;
    color: var(--secondary);
    font-weight: 500;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-info .stat-number {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--dark);
    line-height: 1.2;
    margin-bottom: 4px;
}

.stat-info .stat-trend {
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 4px;
}

.trend-up { color: var(--success); }
.trend-down { color: var(--danger); }

.stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    transition: all 0.3s;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1) rotate(5deg);
}

.stat-icon.blue { 
    background: linear-gradient(135deg, #2563eb20, #3b82f640);
    color: var(--primary); 
}
.stat-icon.green { 
    background: linear-gradient(135deg, #10b98120, #34d39940);
    color: var(--success); 
}
.stat-icon.orange { 
    background: linear-gradient(135deg, #f59e0b20, #fbbf2440);
    color: var(--warning); 
}
.stat-icon.purple { 
    background: linear-gradient(135deg, #8b5cf620, #a78bfa40);
    color: #7c3aed; 
}

/* Filter Section */
.filter-section {
    background: white;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    margin-bottom: 25px;
    border-left: 5px solid var(--primary);
}

.filter-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-title i {
    color: var(--primary);
    background: rgba(37, 99, 235, 0.1);
    padding: 8px;
    border-radius: 10px;
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
    align-items: end;
}

.form-group {
    margin-bottom: 0;
}

.form-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    display: block;
}

.form-control, .form-select {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid var(--border-light);
    border-radius: 12px;
    font-size: 0.9rem;
    transition: all 0.2s;
    background: white;
}

.form-control:hover, .form-select:hover {
    border-color: var(--primary-light);
}

.form-control:focus, .form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    outline: none;
}

.btn-filter {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: 500;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
}

.btn-clear {
    background: white;
    color: var(--secondary);
    border: 2px solid var(--border-light);
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 500;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-clear:hover {
    background: var(--light);
    border-color: var(--secondary);
    color: var(--dark);
}

/* Table Section */
.table-section {
    background: white;
    border-radius: 18px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    overflow: hidden;
    border-left: 5px solid var(--primary);
}

.table-header {
    padding: 20px 25px;
    border-bottom: 1px solid var(--border-light);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
}

.table-header h5 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--dark);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-header h5 i {
    color: var(--primary);
    background: rgba(37, 99, 235, 0.1);
    padding: 8px;
    border-radius: 10px;
}

.table-header .badge {
    background: var(--primary);
    color: white;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 500;
}

.btn-add {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 500;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
    color: white;
}

.table-responsive {
    overflow-x: auto;
    max-height: 600px;
    overflow-y: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
}

thead {
    position: sticky;
    top: 0;
    z-index: 10;
}

th {
    text-align: left;
    padding: 16px 20px;
    background: linear-gradient(135deg, #1e293b, #334155);
    color: white;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    white-space: nowrap;
}

th i {
    margin-right: 8px;
    font-size: 0.9rem;
    opacity: 0.8;
}

td {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border-light);
    color: var(--dark);
    font-size: 0.9rem;
    vertical-align: middle;
    background: white;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
}

/* Doctor Profile Cell */
.doctor-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.doctor-avatar {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    object-fit: cover;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.doctor-info {
    line-height: 1.4;
}

.doctor-name {
    font-weight: 600;
    color: var(--dark);
    text-decoration: none;
    font-size: 0.95rem;
}

.doctor-name:hover {
    color: var(--primary);
    text-decoration: underline;
}

.doctor-qualification {
    font-size: 0.75rem;
    color: var(--secondary);
    margin-top: 2px;
}

/* Badges */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 500;
    gap: 6px;
    white-space: nowrap;
}

.badge i {
    font-size: 0.7rem;
}

.badge-active {
    background: var(--success-light);
    color: #065f46;
    border: 1px solid #10b981;
}

.badge-inactive {
    background: var(--danger-light);
    color: #991b1b;
    border: 1px solid #ef4444;
}

.badge-department {
    background: var(--info-light);
    color: #1e40af;
    border: 1px solid #3b82f6;
    text-decoration: none;
    transition: all 0.2s;
}

.badge-department:hover {
    background: #bfdbfe;
    color: #1e3a8a;
}

/* Rating Stars */
.rating {
    display: flex;
    align-items: center;
    gap: 2px;
}

.rating i {
    color: #fbbf24;
    font-size: 0.85rem;
}

.rating-value {
    font-weight: 600;
    margin-left: 6px;
    color: var(--dark);
    font-size: 0.85rem;
}

.rating-count {
    font-size: 0.7rem;
    color: var(--secondary);
    margin-left: 4px;
}

/* Action Buttons */
.action-group {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.btn-action {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    color: white;
    font-size: 0.9rem;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-action::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transform: translateX(-100%);
    transition: transform 0.5s;
}

.btn-action:hover::before {
    transform: translateX(100%);
}

.btn-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 10px rgba(0,0,0,0.2);
}

.btn-view { 
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}
.btn-edit { 
    background: linear-gradient(135deg, #f59e0b, #d97706);
}
.btn-dept { 
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}
.btn-schedule { 
    background: linear-gradient(135deg, #10b981, #059669);
}
.btn-delete { 
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 20px;
}

.empty-state h6 {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--secondary);
    font-size: 0.95rem;
    margin-bottom: 25px;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    padding: 20px;
    border-top: 1px solid var(--border-light);
}

.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: white;
    border: 2px solid var(--border-light);
    color: var(--secondary);
    text-decoration: none;
    transition: all 0.2s;
    font-weight: 500;
}

.page-link:hover {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.page-link.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border-color: var(--primary);
    color: white;
}

/* Tooltips */
[data-tooltip] {
    position: relative;
    cursor: pointer;
}

[data-tooltip]:before {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(-5px);
    background: #1e293b;
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.75rem;
    white-space: nowrap;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s;
    pointer-events: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

[data-tooltip]:after {
    content: '';
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(5px);
    border-width: 5px;
    border-style: solid;
    border-color: #1e293b transparent transparent transparent;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s;
}

[data-tooltip]:hover:before,
[data-tooltip]:hover:after {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(-10px);
}

/* Responsive */
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 992px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-grid {
        grid-template-columns: 1fr;
    }
    
    .table-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .btn-add {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="dashboard-wrapper">
    <!-- Include Sidebar -->
    <?php include '../../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-user-md"></i>
                Manage Doctors
                <span>All medical professionals</span>
            </h1>
            <a href="create.php" class="btn-add" data-tooltip="Add new doctor">
                <i class="fas fa-plus-circle"></i>
                Add New Doctor
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Doctors</h3>
                    <div class="stat-number"><?php echo $stats['total_doctors'] ?? 0; ?></div>
                    <div class="stat-trend trend-up">
                        <i class="fas fa-arrow-up"></i> +5% this month
                    </div>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-user-md"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Active Doctors</h3>
                    <div class="stat-number"><?php echo $stats['active_doctors'] ?? 0; ?></div>
                    <div class="stat-trend">
                        <i class="fas fa-check-circle" style="color: var(--success);"></i> Currently available
                    </div>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Avg Experience</h3>
                    <div class="stat-number"><?php echo round($stats['avg_experience'] ?? 0, 1); ?></div>
                    <div class="stat-trend">
                        <i class="fas fa-calendar"></i> Years
                    </div>
                </div>
                <div class="stat-icon orange">
                    <i class="fas fa-briefcase"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Overall Rating</h3>
                    <div class="stat-number"><?php echo $overall_rating; ?></div>
                    <div class="stat-trend">
                        <div class="rating" style="margin-top: 4px;">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star<?php echo $i <= $overall_rating ? '' : ($i - 0.5 <= $overall_rating ? '-half-alt' : '-o'); ?>" 
                                   style="color: #fbbf24; font-size: 0.7rem;"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
                <div class="stat-icon purple">
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-sliders-h"></i>
                Filter & Search Doctors
            </div>
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-search"></i> Search
                        </label>
                        <input type="text" class="form-control" name="search" 
                               placeholder="Name, specialization..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i> Department
                        </label>
                        <select class="form-select" name="department">
                            <option value="">All Departments</option>
                            <?php 
                            mysqli_data_seek($dept_result, 0);
                            while($dept = mysqli_fetch_assoc($dept_result)): 
                            ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo $department == $dept['id'] ? 'selected' : ''; ?>>
                                    <?php echo $dept['name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-circle"></i> Status
                        </label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-sort"></i> Sort By
                        </label>
                        <select class="form-select" name="sort">
                            <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name</option>
                            <option value="experience" <?php echo $sort == 'experience' ? 'selected' : ''; ?>>Experience</option>
                            <option value="appointments" <?php echo $sort == 'appointments' ? 'selected' : ''; ?>>Appointments</option>
                            <option value="rating" <?php echo $sort == 'rating' ? 'selected' : ''; ?>>Rating</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter"></i> Apply
                            </button>
                            <a href="index.php" class="btn-clear">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Doctors Table -->
        <div class="table-section">
            <div class="table-header">
                <h5>
                    <i class="fas fa-list"></i>
                    Doctors List
                </h5>
                <span class="badge"><?php echo mysqli_num_rows($result); ?> doctors found</span>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> Doctor</th>
                            <th><i class="fas fa-stethoscope"></i> Specialization</th>
                            <th><i class="fas fa-building"></i> Department</th>
                            <th><i class="fas fa-briefcase"></i> Experience</th>
                            <th><i class="fas fa-phone"></i> Contact</th>
                            <th><i class="fas fa-calendar-check"></i> Appointments</th>
                            <th><i class="fas fa-star"></i> Rating</th>
                            <th><i class="fas fa-circle"></i> Status</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while($doctor = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>
                                        <div class="doctor-cell">
                                            <img src="../../assets/images/avatars/<?php echo $doctor['profile_image'] ?? 'default-avatar.png'; ?>" 
                                                 alt="<?php echo $doctor['full_name']; ?>" class="doctor-avatar">
                                            <div class="doctor-info">
                                                <a href="view.php?id=<?php echo $doctor['id']; ?>" class="doctor-name" data-tooltip="View profile">
                                                    <?php echo $doctor['full_name']; ?>
                                                </a>
                                                <div class="doctor-qualification">
                                                    <i class="fas fa-graduation-cap" style="font-size: 0.65rem;"></i>
                                                    <?php echo $doctor['qualification'] ?? 'MBBS'; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-weight: 500;"><?php echo $doctor['specialization'] ?? 'General'; ?></span>
                                    </td>
                                    <td>
                                        <?php if ($doctor['department_name']): ?>
                                            <a href="index.php?department=<?php echo $doctor['department_id']; ?>" class="badge badge-department">
                                                <i class="fas fa-building"></i>
                                                <?php echo $doctor['department_name']; ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="badge" style="background: #f1f5f9; color: #64748b;">
                                                <i class="fas fa-building"></i> Unassigned
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-alt" style="color: var(--secondary); margin-right: 6px;"></i>
                                        <strong><?php echo $doctor['experience'] ?? '0'; ?></strong> years
                                    </td>
                                    <td>
                                        <a href="mailto:<?php echo $doctor['email']; ?>" style="color: var(--secondary); text-decoration: none; margin-right: 8px;" data-tooltip="Send email">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                        <?php if ($doctor['phone']): ?>
                                            <a href="tel:<?php echo $doctor['phone']; ?>" style="color: var(--secondary); text-decoration: none;" data-tooltip="Call">
                                                <i class="fas fa-phone-alt"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span class="badge" style="background: #dbeafe; color: #1e40af;">
                                                <i class="fas fa-calendar-check"></i> <?php echo $doctor['total_appointments'] ?? 0; ?> total
                                            </span>
                                            <span class="badge" style="background: #dcfce7; color: #166534;">
                                                <i class="fas fa-check-circle"></i> <?php echo $doctor['completed_appointments'] ?? 0; ?> completed
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($doctor['avg_rating']): ?>
                                            <div class="rating">
                                                <?php 
                                                $rating = round($doctor['avg_rating'], 1);
                                                for($i=1; $i<=5; $i++): 
                                                    if($i <= floor($rating)) {
                                                        echo '<i class="fas fa-star"></i>';
                                                    } elseif($i - 0.5 <= $rating) {
                                                        echo '<i class="fas fa-star-half-alt"></i>';
                                                    } else {
                                                        echo '<i class="far fa-star"></i>';
                                                    }
                                                endfor;
                                                ?>
                                                <span class="rating-value"><?php echo number_format($rating, 1); ?></span>
                                                <span class="rating-count">(<?php echo $doctor['total_reviews'] ?? 0; ?>)</span>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge" style="background: #f1f5f9; color: #64748b;">No ratings</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($doctor['is_active']): ?>
                                            <span class="badge badge-active">
                                                <i class="fas fa-circle"></i>
                                                Active
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-inactive">
                                                <i class="fas fa-circle"></i>
                                                Inactive
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a href="view.php?id=<?php echo $doctor['id']; ?>" class="btn-action btn-view" data-tooltip="View Profile">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit.php?id=<?php echo $doctor['id']; ?>" class="btn-action btn-edit" data-tooltip="Edit Details">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="assign-department.php?id=<?php echo $doctor['id']; ?>" class="btn-action btn-dept" data-tooltip="Assign Department">
                                                <i class="fas fa-building"></i>
                                            </a>
                                            <a href="set-schedule.php?id=<?php echo $doctor['id']; ?>" class="btn-action btn-schedule" data-tooltip="Set Schedule">
                                                <i class="fas fa-clock"></i>
                                            </a>
                                            <a href="delete.php?id=<?php echo $doctor['id']; ?>" class="btn-action btn-delete" data-tooltip="Delete Doctor" 
                                               onclick="return confirm('Are you sure you want to delete Dr. <?php echo addslashes($doctor['full_name']); ?>?\nThis action cannot be undone.')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <i class="fas fa-user-md"></i>
                                    <h6>No Doctors Found</h6>
                                    <p>Try adjusting your search filters or add a new doctor</p>
                                    <a href="create.php" class="btn-add" style="display: inline-flex; width: auto;">
                                        <i class="fas fa-plus-circle"></i>
                                        Add New Doctor
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="pagination">
                    <a href="#" class="page-link"><i class="fas fa-chevron-left"></i></a>
                    <a href="#" class="page-link active">1</a>
                    <a href="#" class="page-link">2</a>
                    <a href="#" class="page-link">3</a>
                    <a href="#" class="page-link">4</a>
                    <a href="#" class="page-link">5</a>
                    <a href="#" class="page-link"><i class="fas fa-chevron-right"></i></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Any additional JavaScript can go here
    console.log('Doctors management page loaded');
});

// Confirm delete function
function confirmDelete(doctorName, deleteUrl) {
    if (confirm(`Are you sure you want to delete Dr. ${doctorName}?\nThis action cannot be undone.`)) {
        window.location.href = deleteUrl;
    }
    return false;
}
</script>

<?php include '../../includes/footer.php'; ?>