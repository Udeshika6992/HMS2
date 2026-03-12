<?php
// Patient Header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Patient Portal - Delthota Hospital</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/patient.css">
    <?php if (isset($extra_css)): ?>
        <?php echo $extra_css; ?>
    <?php endif; ?>
</head>
<body>

<!-- Patient Top Bar -->
<header class="patient-top-bar">
    <div class="top-bar-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title">
            <h2><?php echo $page_title ?? 'Dashboard'; ?></h2>
        </div>
    </div>
    
    <div class="top-bar-right">
        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="book-appointment.php" class="quick-action-btn" title="Book Appointment">
                <i class="fas fa-calendar-plus"></i>
            </a>
            <a href="doctors.php" class="quick-action-btn" title="Find Doctors">
                <i class="fas fa-user-md"></i>
            </a>
        </div>
        
        <!-- Notifications -->
        <div class="notifications-dropdown">
            <a href="notifications.php" class="notification-icon">
                <i class="fas fa-bell"></i>
                <?php
                $user_id = $_SESSION['user_id'];
                $notif_sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = $user_id AND is_read = 0";
                $notif_result = mysqli_query($conn, $notif_sql);
                if ($notif_result) {
                    $notif_row = mysqli_fetch_assoc($notif_result);
                    if ($notif_row['count'] > 0) {
                        echo '<span class="badge">' . $notif_row['count'] . '</span>';
                    }
                }
                ?>
            </a>
        </div>
        
        <!-- Patient Profile -->
        <div class="patient-profile-dropdown">
            <div class="profile-info">
                <div class="profile-avatar">
                    <?php 
                    $initial = isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : 'P';
                    echo $initial; 
                    ?>
                </div>
                <div class="profile-details">
                    <span class="profile-name"><?php echo $_SESSION['user_name'] ?? 'Patient'; ?></span>
                    <span class="profile-role">
                        <i class="fas fa-circle" style="color: #10b981; font-size: 0.5rem;"></i> Online
                    </span>
                </div>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-menu">
                <a href="profile.php"><i class="fas fa-user-circle"></i> My Profile</a>
                <a href="edit-profile.php"><i class="fas fa-edit"></i> Edit Profile</a>
                <div class="dropdown-divider"></div>
                <a href="change-password.php"><i class="fas fa-key"></i> Change Password</a>
                <div class="dropdown-divider"></div>
                <a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</header>

<!-- Main Wrapper -->
<div class="patient-wrapper">
    <!-- Include Sidebar -->
    <?php include 'sidebar-patient.php'; ?>
    
    <!-- Main Content Area -->
    <main class="patient-main-content">

<style>
:root {
    --patient-primary: #10b981;
    --patient-primary-dark: #059669;
    --patient-primary-light: #34d399;
    --patient-secondary: #0ea5e9;
    --patient-success: #10b981;
    --patient-info: #3b82f6;
    --patient-warning: #f59e0b;
    --patient-danger: #ef4444;
    --sidebar-width: 280px;
    --header-height: 70px;
}

/* Patient Top Bar */
.patient-top-bar {
    background: white;
    height: var(--header-height);
    position: fixed;
    top: 0;
    right: 0;
    left: var(--sidebar-width);
    z-index: 900;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: left 0.3s ease;
    border-bottom: 3px solid var(--patient-primary);
}

.top-bar-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.sidebar-toggle {
    background: none;
    border: none;
    font-size: 1.3rem;
    color: var(--patient-primary);
    cursor: pointer;
    display: none;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    transition: all 0.3s;
}

.sidebar-toggle:hover {
    background: rgba(16, 185, 129, 0.1);
}

.page-title h2 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    color: #1f2937;
}

.top-bar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* Quick Actions */
.quick-actions {
    display: flex;
    gap: 10px;
}

.quick-action-btn {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--patient-primary);
    text-decoration: none;
    transition: all 0.3s;
}

.quick-action-btn:hover {
    background: var(--patient-primary);
    color: white;
    transform: translateY(-2px);
}

/* Notifications */
.notifications-dropdown {
    position: relative;
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1f2937;
    text-decoration: none;
    position: relative;
    transition: all 0.3s;
}

.notification-icon:hover {
    background: var(--patient-primary);
    color: white;
}

.notification-icon .badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--patient-danger);
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 0.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Patient Profile Dropdown */
.patient-profile-dropdown {
    position: relative;
    cursor: pointer;
}

.profile-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 5px 10px;
    border-radius: 10px;
    transition: all 0.3s;
}

.profile-info:hover {
    background: #f8f9fa;
}

.profile-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--patient-primary), var(--patient-secondary));
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.1rem;
}

.profile-details {
    line-height: 1.3;
}

.profile-name {
    font-weight: 600;
    color: #1f2937;
    font-size: 0.9rem;
    display: block;
}

.profile-role {
    font-size: 0.7rem;
    color: #6c757d;
    display: flex;
    align-items: center;
    gap: 4px;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    min-width: 220px;
    padding: 8px 0;
    display: none;
    z-index: 1000;
    margin-top: 10px;
}

.patient-profile-dropdown:hover .dropdown-menu {
    display: block;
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

.dropdown-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    color: #1f2937;
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.85rem;
}

.dropdown-menu a i {
    width: 20px;
    color: var(--patient-primary);
}

.dropdown-menu a:hover {
    background: #f8f9fa;
    padding-left: 25px;
}

.dropdown-divider {
    height: 1px;
    background: #e9ecef;
    margin: 8px 0;
}

/* Main Content */
.patient-wrapper {
    display: flex;
    min-height: 100vh;
    background: #f0f9f5;
}

.patient-main-content {
    flex: 1;
    margin-left: var(--sidebar-width);
    margin-top: var(--header-height);
    padding: 25px;
    transition: margin-left 0.3s ease;
    min-height: calc(100vh - var(--header-height));
}

/* Mobile Responsive */
@media (max-width: 992px) {
    .patient-top-bar {
        left: 0;
    }
    
    .sidebar-toggle {
        display: block;
    }
    
    .patient-main-content {
        margin-left: 0;
    }
}

@media (max-width: 768px) {
    .quick-actions {
        display: none;
    }
    
    .profile-details {
        display: none;
    }
}
</style>

<script>
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.querySelector('.patient-sidebar').classList.toggle('show');
});
</script>