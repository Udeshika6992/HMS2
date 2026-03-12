<?php
// Doctor Header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Doctor Panel - Delthota Hospital</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/doctor.css">
    <?php if (isset($extra_css)): ?>
        <?php echo $extra_css; ?>
    <?php endif; ?>
</head>
<body>

<!-- Doctor Top Bar -->
<header class="doctor-top-bar">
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
            <a href="add-medical-record.php" class="quick-action-btn" title="Add Medical Record">
                <i class="fas fa-notes-medical"></i>
            </a>
            <a href="add-prescription.php" class="quick-action-btn" title="New Prescription">
                <i class="fas fa-prescription"></i>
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
        
        <!-- Doctor Profile -->
        <div class="doctor-profile-dropdown">
            <div class="profile-info">
                <div class="profile-avatar">
                    <?php 
                    $initial = isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : 'D';
                    echo $initial; 
                    ?>
                </div>
                <div class="profile-details">
                    <span class="profile-name"><?php echo $_SESSION['user_name'] ?? 'Doctor'; ?></span>
                    <span class="profile-role">
                        <i class="fas fa-circle" style="color: #10b981; font-size: 0.5rem;"></i> Online
                    </span>
                </div>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="dropdown-menu">
                <a href="profile.php"><i class="fas fa-user-circle"></i> My Profile</a>
                <a href="edit-profile.php"><i class="fas fa-edit"></i> Edit Profile</a>
                <a href="schedule.php"><i class="fas fa-clock"></i> My Schedule</a>
                <div class="dropdown-divider"></div>
                <a href="change-password.php"><i class="fas fa-key"></i> Change Password</a>
                <div class="dropdown-divider"></div>
                <a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</header>

<!-- Main Wrapper -->
<div class="doctor-wrapper">
    <!-- Include Sidebar -->
    <?php include 'sidebar-doctor.php'; ?>
    
    <!-- Main Content Area -->
    <main class="doctor-main-content">

<style>
:root {
    --doctor-primary: #0d6efd;
    --doctor-secondary: #0b5ed7;
    --doctor-success: #198754;
    --doctor-info: #0dcaf0;
    --doctor-warning: #ffc107;
    --doctor-danger: #dc3545;
    --doctor-light: #f8f9fa;
    --doctor-dark: #212529;
    --sidebar-width: 280px;
    --header-height: 70px;
}

/* Doctor Top Bar */
.doctor-top-bar {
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
    border-bottom: 3px solid var(--doctor-primary);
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
    color: var(--doctor-primary);
    cursor: pointer;
    display: none;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    transition: all 0.3s;
}

.sidebar-toggle:hover {
    background: rgba(13, 110, 253, 0.1);
}

.page-title h2 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--doctor-dark);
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
    background: var(--doctor-light);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--doctor-primary);
    text-decoration: none;
    transition: all 0.3s;
}

.quick-action-btn:hover {
    background: var(--doctor-primary);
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
    background: var(--doctor-light);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--doctor-dark);
    text-decoration: none;
    position: relative;
    transition: all 0.3s;
}

.notification-icon:hover {
    background: var(--doctor-primary);
    color: white;
}

.notification-icon .badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--doctor-danger);
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 0.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Doctor Profile Dropdown */
.doctor-profile-dropdown {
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
    background: var(--doctor-light);
}

.profile-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--doctor-primary), var(--doctor-info));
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
    color: var(--doctor-dark);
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

.doctor-profile-dropdown:hover .dropdown-menu {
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
    color: var(--doctor-dark);
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.85rem;
}

.dropdown-menu a i {
    width: 20px;
    color: var(--doctor-primary);
}

.dropdown-menu a:hover {
    background: var(--doctor-light);
    padding-left: 25px;
}

.dropdown-divider {
    height: 1px;
    background: #e9ecef;
    margin: 8px 0;
}

/* Main Content */
.doctor-wrapper {
    display: flex;
    min-height: 100vh;
    background: #f4f7fc;
}

.doctor-main-content {
    flex: 1;
    margin-left: var(--sidebar-width);
    margin-top: var(--header-height);
    padding: 25px;
    transition: margin-left 0.3s ease;
    min-height: calc(100vh - var(--header-height));
}

/* Mobile Responsive */
@media (max-width: 992px) {
    .doctor-top-bar {
        left: 0;
    }
    
    .sidebar-toggle {
        display: block;
    }
    
    .doctor-main-content {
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
    document.querySelector('.doctor-sidebar').classList.toggle('show');
});
</script>