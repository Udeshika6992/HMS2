<?php
$page_title = 'Admin Dashboard';
require_once '../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

// Get statistics with error handling
$total_users = countRecords('users');
$total_doctors = countRecords('users', "role = 'doctor'");
$total_patients = countRecords('users', "role = 'patient'");
$total_appointments = countRecords('appointments');
$total_appointments_today = countRecords('appointments', "appointment_date = CURDATE()");
$total_pending_appointments = countRecords('appointments', "status = 'pending'");
$total_completed_appointments = countRecords('appointments', "status = 'completed'");
$total_departments = countRecords('departments');
$total_medical_records = countRecords('medical_records');
$total_prescriptions = countRecords('prescriptions');
$total_blog_posts = countRecords('blog_posts', "status = 'published'");
$total_gallery_images = countRecords('gallery');
$total_contacts = countRecords('contact_messages', "is_read = 0");

// Get recent appointments with joins
$recent_appointments_sql = "SELECT a.*, 
                                   doc.full_name as doctor_name, 
                                   pat.full_name as patient_name,
                                   doc.profile_image as doctor_image,
                                   pat.profile_image as patient_image
                            FROM appointments a 
                            JOIN users doc ON a.doctor_id = doc.id 
                            JOIN users pat ON a.patient_id = pat.id 
                            ORDER BY a.created_at DESC 
                            LIMIT 8";
$recent_appointments = mysqli_query($conn, $recent_appointments_sql);

// Get recent users
$recent_users_sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT 8";
$recent_users = mysqli_query($conn, $recent_users_sql);

// Get recent contact messages
$recent_contacts_sql = "SELECT * FROM contact_messages WHERE is_read = 0 ORDER BY created_at DESC LIMIT 5";
$recent_contacts = mysqli_query($conn, $recent_contacts_sql);

// Get monthly appointment statistics for chart
$monthly_chart_sql = "SELECT 
                        DATE_FORMAT(appointment_date, '%Y-%m') as month,
                        COUNT(*) as count 
                      FROM appointments 
                      WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                      GROUP BY DATE_FORMAT(appointment_date, '%Y-%m')
                      ORDER BY month ASC";
$monthly_chart_result = mysqli_query($conn, $monthly_chart_sql);
$monthly_labels = [];
$monthly_data = [];
while ($row = mysqli_fetch_assoc($monthly_chart_result)) {
    $monthly_labels[] = date('M Y', strtotime($row['month'] . '-01'));
    $monthly_data[] = $row['count'];
}

// Get weekly appointment statistics
$weekly_sql = "SELECT 
                DAYNAME(appointment_date) as day,
                COUNT(*) as count 
              FROM appointments 
              WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
              GROUP BY DAYNAME(appointment_date)
              ORDER BY FIELD(DAYNAME(appointment_date), 
                'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')";
$weekly_result = mysqli_query($conn, $weekly_sql);
$weekly_labels = [];
$weekly_data = [];
while ($row = mysqli_fetch_assoc($weekly_result)) {
    $weekly_labels[] = $row['day'];
    $weekly_data[] = $row['count'];
}

// Get department distribution
$dept_chart_sql = "SELECT d.name, COUNT(doc.id) as doctor_count 
                   FROM departments d
                   LEFT JOIN doctors doc ON d.id = doc.department_id
                   GROUP BY d.id
                   HAVING doctor_count > 0
                   ORDER BY doctor_count DESC
                   LIMIT 6";
$dept_chart_result = mysqli_query($conn, $dept_chart_sql);
$dept_labels = [];
$dept_data = [];
$dept_colors = [
    '#4361ee', '#3f37c9', '#4cc9f0', '#f72585', '#f8961e', '#7209b7'
];
while ($row = mysqli_fetch_assoc($dept_chart_result)) {
    $dept_labels[] = $row['name'];
    $dept_data[] = $row['doctor_count'];
}

// Get today's date for greeting
$hour = date('H');
if ($hour < 12) {
    $greeting = 'Good Morning';
} elseif ($hour < 17) {
    $greeting = 'Good Afternoon';
} else {
    $greeting = 'Good Evening';
}
?>
<?php include '../includes/header.php'; ?>

<!-- Custom CSS for Professional Dashboard - NO SIDEBAR VERSION -->
<style>
:root {
    --primary: #4361ee;
    --primary-dark: #3730a3;
    --primary-light: #818cf8;
    --secondary: #0ea5e9;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --info: #6366f1;
    --dark: #1e293b;
    --light: #f8fafc;
    --gray-100: #f1f5f9;
    --gray-200: #e2e8f0;
    --gray-300: #cbd5e1;
    --gray-400: #94a3b8;
    --gray-500: #64748b;
    --gray-600: #475569;
    --gray-700: #334155;
    --gray-800: #1e293b;
    --gray-900: #0f172a;
    
    --header-height: 70px;
    --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --card-shadow-hover: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}

body {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

/* Dashboard Wrapper - Full Width (No Sidebar) */
.dashboard-wrapper {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 0;
}

/* Main Content - Full Width */
.main-content {
    padding: 25px 30px;
    max-width: 1600px;
    margin: 0 auto;
}

/* Top Navigation Bar */
.top-navbar {
    background: white;
    border-radius: 0 0 20px 20px;
    box-shadow: var(--card-shadow);
    padding: 0 30px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    border-bottom: 3px solid var(--primary);
}

.nav-brand {
    display: flex;
    align-items: center;
    padding: 15px 0;
}

.nav-brand img {
    height: 45px;
    margin-right: 15px;
}

.nav-brand h4 {
    margin: 0;
    color: var(--gray-800);
    font-weight: 700;
    font-size: 1.3rem;
}

.nav-brand small {
    color: var(--gray-500);
    font-size: 0.8rem;
    display: block;
    font-weight: normal;
}

.nav-menu {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.nav-item {
    position: relative;
}

.nav-link-top {
    display: flex;
    align-items: center;
    padding: 20px 18px;
    color: var(--gray-600);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    transition: all 0.3s;
    border-bottom: 3px solid transparent;
}

.nav-link-top i {
    margin-right: 8px;
    font-size: 1.1rem;
    color: var(--primary);
}

.nav-link-top:hover {
    color: var(--primary);
    border-bottom-color: var(--primary);
    background: rgba(67, 97, 238, 0.05);
}

.nav-link-top.active {
    color: var(--primary);
    border-bottom-color: var(--primary);
    font-weight: 600;
}

/* Dropdown Menu */
.nav-item.dropdown {
    position: relative;
}

.dropdown-menu-custom {
    position: absolute;
    top: 100%;
    left: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    min-width: 220px;
    padding: 10px 0;
    display: none;
    z-index: 1000;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.nav-item.dropdown:hover .dropdown-menu-custom {
    display: block;
}

.dropdown-item-custom {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: var(--gray-700);
    text-decoration: none;
    transition: all 0.2s;
    font-size: 0.9rem;
}

.dropdown-item-custom i {
    width: 25px;
    color: var(--primary);
    font-size: 1rem;
    margin-right: 10px;
}

.dropdown-item-custom:hover {
    background: linear-gradient(90deg, #f8fafc, #f1f5f9);
    color: var(--primary);
    padding-left: 25px;
}

.dropdown-divider {
    height: 1px;
    background: var(--gray-200);
    margin: 8px 0;
}

/* User Info & Logout */
.user-section {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-left: 15px;
}

.user-info {
    display: flex;
    align-items: center;
    padding: 8px 18px;
    background: var(--gray-100);
    border-radius: 40px;
    border: 1px solid var(--gray-200);
}

.user-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    margin-right: 10px;
}

.user-details {
    line-height: 1.3;
}

.user-name {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.9rem;
}

.user-role {
    font-size: 0.7rem;
    color: var(--gray-500);
}

.btn-logout {
    background: white;
    color: var(--danger);
    border: 1px solid var(--gray-200);
    padding: 10px 20px;
    border-radius: 40px;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.btn-logout:hover {
    background: var(--danger);
    color: white;
    border-color: var(--danger);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
}

/* Top Header */
.top-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    box-shadow: var(--card-shadow);
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-left: 5px solid var(--primary);
}

.header-title h1 {
    margin: 0;
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-800);
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-title h1 i {
    color: var(--primary);
    background: rgba(67, 97, 238, 0.1);
    padding: 12px;
    border-radius: 12px;
}

.welcome-text {
    color: var(--gray-500);
    font-size: 1rem;
    margin-top: 5px;
}

.welcome-text strong {
    color: var(--primary);
}

.header-actions {
    display: flex;
    gap: 12px;
}

.header-actions .btn {
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    border: 1px solid var(--gray-200);
    background: white;
    text-decoration: none;
    color: var(--gray-700);
}

.header-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--card-shadow-hover);
    border-color: var(--primary);
    color: var(--primary);
}

/* Stats Cards Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: var(--card-shadow);
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    border: 1px solid var(--gray-200);
    cursor: pointer;
    text-decoration: none;
    display: block;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    opacity: 0;
    transition: opacity 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--card-shadow-hover);
    border-color: var(--primary-light);
}

.stat-card:hover::before {
    opacity: 1;
}

.stat-card .stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.stat-card .stat-header h6 {
    margin: 0;
    color: var(--gray-500);
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-card .stat-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.stat-card .stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--gray-800);
    line-height: 1.2;
    margin-bottom: 5px;
}

.stat-card .stat-label {
    color: var(--gray-500);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.stat-card .trend-up {
    color: var(--success);
    background: rgba(16, 185, 129, 0.1);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
}

.stat-card .trend-down {
    color: var(--danger);
    background: rgba(239, 68, 68, 0.1);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
}

.stat-card small {
    display: block;
    margin-top: 10px;
    color: var(--gray-500);
}

/* Charts Grid */
.charts-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.chart-card {
    background: white;
    border-radius: 20px;
    box-shadow: var(--card-shadow);
    overflow: hidden;
    border: 1px solid var(--gray-200);
}

.chart-header {
    padding: 20px;
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chart-header h5 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-700);
    display: flex;
    align-items: center;
    gap: 10px;
}

.chart-header h5 i {
    color: var(--primary);
    background: rgba(67, 97, 238, 0.1);
    padding: 8px;
    border-radius: 10px;
}

.chart-body {
    padding: 20px;
    height: 300px;
    position: relative;
}

/* Quick Actions */
.quick-actions {
    background: white;
    border-radius: 20px;
    box-shadow: var(--card-shadow);
    padding: 25px;
    margin-bottom: 30px;
    border: 1px solid var(--gray-200);
}

.quick-actions h5 {
    margin: 0 0 20px 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-700);
    display: flex;
    align-items: center;
    gap: 10px;
}

.quick-actions h5 i {
    color: var(--warning);
    background: rgba(245, 158, 11, 0.1);
    padding: 8px;
    border-radius: 10px;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 10px;
}

.action-item {
    background: var(--gray-100);
    border-radius: 12px;
    padding: 15px 10px;
    text-align: center;
    transition: all 0.3s;
    text-decoration: none;
    color: var(--gray-700);
    border: 1px solid transparent;
}

.action-item:hover {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    transform: translateY(-3px);
    border-color: var(--primary-light);
}

.action-item i {
    font-size: 1.5rem;
    margin-bottom: 8px;
    display: block;
    color: var(--primary);
}

.action-item:hover i {
    color: white;
}

.action-item span {
    font-size: 0.8rem;
    font-weight: 500;
}

/* Recent Activities Grid */
.recent-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.recent-card {
    background: white;
    border-radius: 20px;
    box-shadow: var(--card-shadow);
    overflow: hidden;
    border: 1px solid var(--gray-200);
}

.recent-header {
    padding: 20px;
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.recent-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: var(--gray-700);
    display: flex;
    align-items: center;
    gap: 8px;
}

.recent-header h5 i {
    width: 35px;
    height: 35px;
    background: rgba(67, 97, 238, 0.1);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
}

.recent-body {
    padding: 15px;
    max-height: 400px;
    overflow-y: auto;
}

.recent-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 12px;
    transition: all 0.3s;
    border-bottom: 1px solid var(--gray-100);
}

.recent-item:last-child {
    border-bottom: none;
}

.recent-item:hover {
    background: var(--gray-100);
}

.recent-avatar {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.2rem;
}

.recent-info {
    flex: 1;
}

.recent-info .title {
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 4px;
    font-size: 0.95rem;
}

.recent-info .subtitle {
    color: var(--gray-500);
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.recent-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
.badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
.badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
.badge-info { background: rgba(99, 102, 241, 0.1); color: var(--info); }

/* Badge Counter */
.badge-counter {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--danger);
    color: white;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: bold;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* System Info */
.system-info {
    background: white;
    border-radius: 20px;
    padding: 20px;
    box-shadow: var(--card-shadow);
    border: 1px solid var(--gray-200);
    margin-top: 20px;
}

.system-info-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.system-info-item {
    background: var(--gray-100);
    padding: 15px;
    border-radius: 12px;
    text-align: center;
    transition: all 0.3s;
}

.system-info-item:hover {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    transform: translateY(-2px);
}

.system-info-item small {
    color: var(--gray-500);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
    margin-bottom: 5px;
}

.system-info-item strong {
    font-size: 1.1rem;
    color: var(--gray-800);
}

.system-info-item:hover small,
.system-info-item:hover strong {
    color: white;
}

/* Responsive Design */
@media (max-width: 1400px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .actions-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 1200px) {
    .charts-grid {
        grid-template-columns: 1fr;
    }
    
    .recent-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .system-info-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 992px) {
    .main-content {
        padding: 20px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .nav-menu {
        justify-content: center;
        margin-top: 10px;
        width: 100%;
    }
    
    .user-section {
        width: 100%;
        justify-content: center;
        margin-left: 0;
        margin-top: 10px;
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .recent-grid {
        grid-template-columns: 1fr;
    }
    
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .system-info-grid {
        grid-template-columns: 1fr;
    }
    
    .top-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .header-actions {
        width: 100%;
        flex-direction: column;
    }
    
    .header-actions .btn {
        width: 100%;
        justify-content: center;
    }
    
    .nav-brand {
        width: 100%;
        justify-content: center;
    }
    
    .nav-link-top {
        padding: 15px 10px;
        font-size: 0.85rem;
    }
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: var(--gray-100);
}

::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
}

/* Footer */
.footer {
    text-align: center;
    padding: 20px;
    color: var(--gray-500);
    font-size: 0.9rem;
    border-top: 1px solid var(--gray-200);
    margin-top: 30px;
}
</style>
</head>
<body>

<div class="dashboard-wrapper">
    <!-- Top Navigation Bar (No Sidebar) -->
    <div class="top-navbar">
        <div class="nav-brand">
            <img src="../assets/images/logo.png" alt="Hospital Logo" onerror="this.style.display='none'">
            <div>
                <h4>Delthota Divisional Hospital</h4>
                <small>Admin Panel</small>
            </div>
        </div>
        
        <div class="nav-menu">
            <!-- Dashboard -->
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link-top active">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
            </div>
            
            <!-- Users Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link-top">
                    <i class="fas fa-users"></i>
                    Users <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
                </a>
                <div class="dropdown-menu-custom">
                    <a href="users/index.php" class="dropdown-item-custom">
                        <i class="fas fa-list"></i> All Users
                    </a>
                    <a href="users/create.php" class="dropdown-item-custom">
                        <i class="fas fa-plus-circle"></i> Add New User
                    </a>
                </div>
            </div>
            
            <!-- Doctors Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link-top">
                    <i class="fas fa-user-md"></i>
                    Doctors <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
                </a>
                <div class="dropdown-menu-custom">
                    <a href="doctors/index.php" class="dropdown-item-custom">
                        <i class="fas fa-list"></i> All Doctors
                    </a>
                    <a href="doctors/create.php" class="dropdown-item-custom">
                        <i class="fas fa-plus-circle"></i> Add New Doctor
                    </a>
                    <a href="doctors/assign-department.php" class="dropdown-item-custom">
                        <i class="fas fa-building"></i> Assign Department
                    </a>
                    <a href="doctors/set-schedule.php" class="dropdown-item-custom">
                        <i class="fas fa-clock"></i> Set Schedule
                    </a>
                </div>
            </div>
            
            <!-- Patients Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link-top">
                    <i class="fas fa-wheelchair"></i>
                    Patients <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
                </a>
                <div class="dropdown-menu-custom">
                    <a href="patients/index.php" class="dropdown-item-custom">
                        <i class="fas fa-list"></i> All Patients
                    </a>
                    <a href="patients/create.php" class="dropdown-item-custom">
                        <i class="fas fa-plus-circle"></i> Add New Patient
                    </a>
                    <a href="patients/medical-history.php" class="dropdown-item-custom">
                        <i class="fas fa-notes-medical"></i> Medical History
                    </a>
                    <a href="patients/export.php" class="dropdown-item-custom">
                        <i class="fas fa-download"></i> Export Patients
                    </a>
                </div>
            </div>
            
            <!-- Appointments Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link-top">
                    <i class="fas fa-calendar-check"></i>
                    Appointments <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
                </a>
                <div class="dropdown-menu-custom">
                    <a href="appointments/index.php" class="dropdown-item-custom">
                        <i class="fas fa-list"></i> All Appointments
                    </a>
                    <a href="appointments/create.php" class="dropdown-item-custom">
                        <i class="fas fa-plus-circle"></i> New Appointment
                    </a>
                    <a href="appointments/filter.php" class="dropdown-item-custom">
                        <i class="fas fa-filter"></i> Filter Appointments
                    </a>
                    <a href="appointments/statistics.php" class="dropdown-item-custom">
                        <i class="fas fa-chart-bar"></i> Statistics
                    </a>
                </div>
            </div>
            
            <!-- Departments Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link-top">
                    <i class="fas fa-building"></i>
                    Departments <i class="fas fa-chevron-down ms-1" style="font-size: 0.8rem;"></i>
                </a>
                <div class="dropdown-menu-custom">
                    <a href="departments/index.php" class="dropdown-item-custom">
                        <i class="fas fa-list"></i> All Departments
                    </a>
                    <a href="departments/create.php" class="dropdown-item-custom">
                        <i class="fas fa-plus-circle"></i> Add Department
                    </a>
                    <a href="departments/assign-head.php" class="dropdown-item-custom">
                        <i class="fas fa-user-tie"></i> Assign Head
                    </a>
                </div>
            </div>
            
            <!-- Reports -->
            <div class="nav-item">
                <a href="reports/index.php" class="nav-link-top">
                    <i class="fas fa-chart-bar"></i>
                    Reports
                </a>
            </div>
            
            <!-- Settings -->
            <div class="nav-item">
                <a href="settings/general.php" class="nav-link-top">
                    <i class="fas fa-cog"></i>
                    Settings
                </a>
            </div>
        </div>
        
        <!-- User Info & Logout Section -->
        <div class="user-section">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <div class="user-name"><?php echo $_SESSION['user_name']; ?></div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
            
            <a href="../auth/logout.php" class="btn-logout" onclick="return confirm('Are you sure you want to logout?')">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div class="header-title">
                <h1>
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </h1>
                <div class="welcome-text">
                    <?php echo $greeting; ?>, <strong><?php echo $_SESSION['user_name']; ?></strong>! Here's what's happening at Delthota Hospital.
                </div>
            </div>
            <div class="header-actions">
                <a href="reports/index.php" class="btn">
                    <i class="fas fa-chart-bar text-primary"></i>
                    Reports
                </a>
                <a href="settings/general.php" class="btn">
                    <i class="fas fa-cog text-secondary"></i>
                    Settings
                </a>
                <button class="btn" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt text-success"></i>
                    Refresh
                </button>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <!-- Total Users Card -->
            <a href="users/index.php" class="stat-card">
                <div class="stat-header">
                    <h6>Total Users</h6>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo number_format($total_users); ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-arrow-up"></i> +12%
                    </span>
                    <span>vs last month</span>
                </div>
                <small>
                    <?php echo $total_doctors; ?> Doctors • <?php echo $total_patients; ?> Patients
                </small>
            </a>
            
            <!-- Appointments Card -->
            <a href="appointments/index.php" class="stat-card">
                <div class="stat-header">
                    <h6>Appointments</h6>
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo number_format($total_appointments); ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-arrow-up"></i> +8%
                    </span>
                    <span>completion rate</span>
                </div>
                <small>
                    <span class="text-success"><?php echo $total_completed_appointments; ?> completed</span> • 
                    <span class="text-warning"><?php echo $total_pending_appointments; ?> pending</span>
                </small>
            </a>
            
            <!-- Today's Appointments Card -->
            <a href="appointments/index.php?filter=today" class="stat-card">
                <div class="stat-header">
                    <h6>Today's Schedule</h6>
                    <div class="stat-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo $total_appointments_today; ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-clock"></i> Next in 30min
                    </span>
                </div>
                <small>Updated just now</small>
            </a>
            
            <!-- Medical Records Card -->
            <a href="medical-records/index.php" class="stat-card">
                <div class="stat-header">
                    <h6>Medical Records</h6>
                    <div class="stat-icon">
                        <i class="fas fa-notes-medical"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo number_format($total_medical_records); ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-prescription"></i> <?php echo $total_prescriptions; ?> prescriptions
                    </span>
                </div>
            </a>
        </div>
        
        <!-- Second Row Stats -->
        <div class="stats-grid">
            <!-- Departments Card -->
            <a href="departments/index.php" class="stat-card">
                <div class="stat-header">
                    <h6>Departments</h6>
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo $total_departments; ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-check-circle"></i> All active
                    </span>
                </div>
            </a>
            
            <!-- Blog Posts Card -->
            <a href="blog/index.php" class="stat-card">
                <div class="stat-header">
                    <h6>Blog Posts</h6>
                    <div class="stat-icon">
                        <i class="fas fa-blog"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo $total_blog_posts; ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-newspaper"></i> Published
                    </span>
                </div>
            </a>
            
            <!-- Gallery Images Card -->
            <a href="gallery/index.php" class="stat-card">
                <div class="stat-header">
                    <h6>Gallery</h6>
                    <div class="stat-icon">
                        <i class="fas fa-images"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo $total_gallery_images; ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-images"></i> Images
                    </span>
                </div>
            </a>
            
            <!-- Messages Card with Badge -->
            <a href="contact-messages.php" class="stat-card position-relative">
                <?php if ($total_contacts > 0): ?>
                    <span class="badge-counter"><?php echo $total_contacts; ?></span>
                <?php endif; ?>
                <div class="stat-header">
                    <h6>Messages</h6>
                    <div class="stat-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                <div class="stat-number"><?php echo $total_contacts; ?></div>
                <div class="stat-label">
                    <span class="trend-up">
                        <i class="fas fa-envelope-open-text"></i> Unread
                    </span>
                </div>
            </a>
        </div>
        
        <!-- Charts Section -->
        <div class="charts-grid">
            <!-- Weekly Appointments Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>
                        <i class="fas fa-chart-line"></i>
                        Weekly Appointments Overview
                    </h5>
                    <a href="appointments/statistics.php" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-chart-bar"></i> Details
                    </a>
                </div>
                <div class="chart-body">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
            
            <!-- Department Distribution Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>
                        <i class="fas fa-chart-pie"></i>
                        Department Distribution
                    </h5>
                </div>
                <div class="chart-body">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <h5>
                <i class="fas fa-bolt"></i>
                Quick Actions
            </h5>
            <div class="actions-grid">
                <a href="users/create.php" class="action-item">
                    <i class="fas fa-user-plus"></i>
                    <span>New User</span>
                </a>
                <a href="doctors/create.php" class="action-item">
                    <i class="fas fa-user-md"></i>
                    <span>New Doctor</span>
                </a>
                <a href="patients/create.php" class="action-item">
                    <i class="fas fa-wheelchair"></i>
                    <span>New Patient</span>
                </a>
                <a href="appointments/create.php" class="action-item">
                    <i class="fas fa-calendar-plus"></i>
                    <span>Appointment</span>
                </a>
                <a href="departments/create.php" class="action-item">
                    <i class="fas fa-building"></i>
                    <span>Department</span>
                </a>
                <a href="blog/create.php" class="action-item">
                    <i class="fas fa-blog"></i>
                    <span>Blog Post</span>
                </a>
                <a href="gallery/upload.php" class="action-item">
                    <i class="fas fa-upload"></i>
                    <span>Upload</span>
                </a>
                <a href="settings/backup.php" class="action-item">
                    <i class="fas fa-database"></i>
                    <span>Backup</span>
                </a>
            </div>
        </div>
        
        <!-- Recent Activities Grid -->
        <div class="recent-grid">
            <!-- Recent Appointments -->
            <div class="recent-card">
                <div class="recent-header">
                    <h5>
                        <i class="fas fa-calendar-check"></i>
                        Recent Appointments
                    </h5>
                    <a href="appointments/index.php" class="btn btn-sm btn-link">View All</a>
                </div>
                <div class="recent-body">
                    <?php if ($recent_appointments && mysqli_num_rows($recent_appointments) > 0): ?>
                        <?php while($apt = mysqli_fetch_assoc($recent_appointments)): ?>
                            <div class="recent-item">
                                <div class="recent-avatar">
                                    <?php echo strtoupper(substr($apt['patient_name'], 0, 1)); ?>
                                </div>
                                <div class="recent-info">
                                    <div class="title"><?php echo $apt['patient_name']; ?></div>
                                    <div class="subtitle">
                                        <i class="fas fa-user-md"></i> Dr. <?php echo $apt['doctor_name']; ?>
                                        <i class="fas fa-clock ms-2"></i> <?php echo formatTime($apt['appointment_time']); ?>
                                    </div>
                                </div>
                                <?php 
                                $badge_class = '';
                                switch($apt['status']) {
                                    case 'confirmed': $badge_class = 'badge-success'; break;
                                    case 'pending': $badge_class = 'badge-warning'; break;
                                    case 'completed': $badge_class = 'badge-info'; break;
                                    case 'cancelled': $badge_class = 'badge-danger'; break;
                                }
                                ?>
                                <span class="recent-badge <?php echo $badge_class; ?>">
                                    <?php echo ucfirst($apt['status']); ?>
                                </span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No recent appointments</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- New Users -->
            <div class="recent-card">
                <div class="recent-header">
                    <h5>
                        <i class="fas fa-users"></i>
                        New Users
                    </h5>
                    <a href="users/index.php" class="btn btn-sm btn-link">View All</a>
                </div>
                <div class="recent-body">
                    <?php if ($recent_users && mysqli_num_rows($recent_users) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($recent_users)): ?>
                            <div class="recent-item">
                                <div class="recent-avatar">
                                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                </div>
                                <div class="recent-info">
                                    <div class="title"><?php echo $user['full_name']; ?></div>
                                    <div class="subtitle">
                                        <i class="fas fa-envelope"></i> <?php echo $user['email']; ?>
                                    </div>
                                </div>
                                <?php 
                                $role_class = '';
                                switch($user['role']) {
                                    case 'admin': $role_class = 'badge-danger'; break;
                                    case 'doctor': $role_class = 'badge-success'; break;
                                    case 'patient': $role_class = 'badge-info'; break;
                                }
                                ?>
                                <span class="recent-badge <?php echo $role_class; ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No new users</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Unread Messages -->
            <div class="recent-card">
                <div class="recent-header">
                    <h5>
                        <i class="fas fa-envelope"></i>
                        Unread Messages
                    </h5>
                    <a href="contact-messages.php" class="btn btn-sm btn-link">View All</a>
                </div>
                <div class="recent-body">
                    <?php if ($recent_contacts && mysqli_num_rows($recent_contacts) > 0): ?>
                        <?php while($contact = mysqli_fetch_assoc($recent_contacts)): ?>
                            <div class="recent-item">
                                <div class="recent-avatar">
                                    <?php echo strtoupper(substr($contact['name'], 0, 1)); ?>
                                </div>
                                <div class="recent-info">
                                    <div class="title"><?php echo $contact['name']; ?></div>
                                    <div class="subtitle">
                                        <i class="fas fa-envelope"></i> <?php echo $contact['email']; ?>
                                    </div>
                                    <div class="subtitle">
                                        <?php echo substr($contact['message'], 0, 50); ?>...
                                    </div>
                                </div>
                                <span class="recent-badge badge-warning">
                                    <i class="fas fa-clock"></i> <?php echo timeAgo($contact['created_at']); ?>
                                </span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No unread messages</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- System Information -->
        <div class="system-info">
            <div class="system-info-grid">
                <div class="system-info-item">
                    <small>PHP Version</small>
                    <strong><?php echo phpversion(); ?></strong>
                </div>
                <div class="system-info-item">
                    <small>MySQL Version</small>
                    <strong><?php echo mysqli_get_server_info($conn); ?></strong>
                </div>
                <div class="system-info-item">
                    <small>Server</small>
                    <strong><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'; ?></strong>
                </div>
                <div class="system-info-item">
                    <small>Last Backup</small>
                    <strong>
                        <?php
                        $backup_dir = '../backups/';
                        if (file_exists($backup_dir)) {
                            $backups = glob($backup_dir . '*.sql');
                            if (!empty($backups)) {
                                $latest = max(array_combine(array_map('filemtime', $backups), $backups));
                                echo date('d M Y', filemtime($latest));
                            } else {
                                echo 'No backups';
                            }
                        } else {
                            echo 'No backups';
                        }
                        ?>
                    </strong>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            &copy; <?php echo date('Y'); ?> Delthota Divisional Hospital. All rights reserved.
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Weekly Appointments Chart
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($weekly_labels); ?>,
            datasets: [{
                label: 'Appointments',
                data: <?php echo json_encode($weekly_data); ?>,
                backgroundColor: [
                    'rgba(67, 97, 238, 0.8)',
                    'rgba(67, 97, 238, 0.7)',
                    'rgba(67, 97, 238, 0.6)',
                    'rgba(67, 97, 238, 0.5)',
                    'rgba(67, 97, 238, 0.4)',
                    'rgba(67, 97, 238, 0.3)',
                    'rgba(67, 97, 238, 0.2)'
                ],
                borderColor: '#4361ee',
                borderWidth: 2,
                borderRadius: 8,
                maxBarThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    callbacks: {
                        label: function(context) {
                            return context.raw + ' appointment' + (context.raw > 1 ? 's' : '');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        stepSize: 1,
                        callback: function(value) {
                            return value;
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    
    // Department Distribution Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(deptCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($dept_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($dept_data); ?>,
                backgroundColor: <?php echo json_encode(array_slice($dept_colors, 0, count($dept_data))); ?>,
                borderWidth: 0,
                hoverOffset: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15,
                        font: { size: 11 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.raw + ' doctor' + (context.raw > 1 ? 's' : '');
                        }
                    }
                }
            }
        }
    });
</script>

<?php include '../includes/footer.php'; ?>