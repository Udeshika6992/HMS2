<?php
// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

// Helper function to check active menu
function isDoctorActive($page) {
    global $current_page;
    return ($current_page == $page) ? 'active' : '';
}

function isDoctorSubActive($pages) {
    global $current_page;
    return in_array($current_page, $pages) ? 'active' : '';
}

// Get unread notifications count
$unread_notifications = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $notif_sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = $user_id AND is_read = 0";
    $notif_result = mysqli_query($conn, $notif_sql);
    if ($notif_result) {
        $notif_row = mysqli_fetch_assoc($notif_result);
        $unread_notifications = $notif_row['count'];
    }
}

// Get today's appointments count
$today_appointments = 0;
if (isset($_SESSION['user_id'])) {
    $doctor_id = $_SESSION['user_id'];
    $today = date('Y-m-d');
    $appt_sql = "SELECT COUNT(*) as count FROM appointments WHERE doctor_id = $doctor_id AND appointment_date = '$today' AND status = 'pending'";
    $appt_result = mysqli_query($conn, $appt_sql);
    if ($appt_result) {
        $appt_row = mysqli_fetch_assoc($appt_result);
        $today_appointments = $appt_row['count'];
    }
}
?>

<!-- Doctor Sidebar -->
<nav id="doctorSidebar" class="doctor-sidebar">
    <div class="sidebar-header">
        <div class="hospital-logo">
            <i class="fas fa-hospital-alt"></i>
            <div class="logo-text">
                <h4>Delthota Hospital</h4>
                <span>Doctor Panel</span>
            </div>
        </div>
    </div>

    <div class="doctor-profile">
        <div class="profile-image">
            <?php 
            $doctor_name = $_SESSION['user_name'] ?? 'Doctor';
            $initial = strtoupper(substr($doctor_name, 0, 1));
            echo $initial;
            ?>
        </div>
        <div class="profile-info">
            <h5><?php echo $doctor_name; ?></h5>
            <span class="badge bg-success">Online</span>
        </div>
    </div>

    <div class="sidebar-menu">
        <ul class="nav-menu">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo isDoctorActive('dashboard.php'); ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                    <?php if ($today_appointments > 0): ?>
                        <span class="badge-counter"><?php echo $today_appointments; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Appointments Menu -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#appointmentsMenu">
                    <i class="fas fa-calendar-check"></i>
                    <span>Appointments</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="appointmentsMenu">
                    <li>
                        <a href="appointments.php" class="<?php echo isDoctorActive('appointments.php'); ?>">
                            <i class="fas fa-list"></i> All Appointments
                        </a>
                    </li>
                    <li>
                        <a href="appointments.php?filter=today" class="<?php echo isDoctorSubActive(['appointments.php']); ?>">
                            <i class="fas fa-calendar-day"></i> Today's Schedule
                        </a>
                    </li>
                    <li>
                        <a href="appointments.php?filter=pending" class="<?php echo isDoctorSubActive(['appointments.php']); ?>">
                            <i class="fas fa-clock"></i> Pending
                            <?php if ($today_appointments > 0): ?>
                                <span class="badge-counter small"><?php echo $today_appointments; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="appointments.php?filter=completed" class="<?php echo isDoctorSubActive(['appointments.php']); ?>">
                            <i class="fas fa-check-circle"></i> Completed
                        </a>
                    </li>
                </ul>
            </li>

            <!-- My Patients Menu -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#patientsMenu">
                    <i class="fas fa-users"></i>
                    <span>My Patients</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="patientsMenu">
                    <li>
                        <a href="my-patients.php" class="<?php echo isDoctorActive('my-patients.php'); ?>">
                            <i class="fas fa-list"></i> All Patients
                        </a>
                    </li>
                    <li>
                        <a href="my-patients.php?filter=recent" class="<?php echo isDoctorSubActive(['my-patients.php']); ?>">
                            <i class="fas fa-clock"></i> Recent Patients
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Medical Records Menu -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#recordsMenu">
                    <i class="fas fa-notes-medical"></i>
                    <span>Medical Records</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="recordsMenu">
                    <li>
                        <a href="patient-medical-history.php" class="<?php echo isDoctorActive('patient-medical-history.php'); ?>">
                            <i class="fas fa-history"></i> View History
                        </a>
                    </li>
                    <li>
                        <a href="add-medical-record.php" class="<?php echo isDoctorActive('add-medical-record.php'); ?>">
                            <i class="fas fa-plus-circle"></i> Add Record
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Patient Progress Menu -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#progressMenu">
                    <i class="fas fa-chart-line"></i>
                    <span>Patient Progress</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="progressMenu">
                    <li>
                        <a href="patient-progress.php" class="<?php echo isDoctorActive('patient-progress.php'); ?>">
                            <i class="fas fa-chart-bar"></i> Track Progress
                        </a>
                    </li>
                    <li>
                        <a href="progress-charts.php" class="<?php echo isDoctorActive('progress-charts.php'); ?>">
                            <i class="fas fa-chart-pie"></i> Charts & Analytics
                        </a>
                    </li>
                    <li>
                        <a href="add-progress.php" class="<?php echo isDoctorActive('add-progress.php'); ?>">
                            <i class="fas fa-plus"></i> Add Progress
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Prescriptions Menu -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#prescriptionsMenu">
                    <i class="fas fa-prescription"></i>
                    <span>Prescriptions</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="prescriptionsMenu">
                    <li>
                        <a href="add-prescription.php" class="<?php echo isDoctorActive('add-prescription.php'); ?>">
                            <i class="fas fa-plus"></i> New Prescription
                        </a>
                    </li>
                    <li>
                        <a href="prescriptions-list.php" class="<?php echo isDoctorActive('prescriptions-list.php'); ?>">
                            <i class="fas fa-list"></i> All Prescriptions
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Schedule Menu -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#scheduleMenu">
                    <i class="fas fa-clock"></i>
                    <span>My Schedule</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="scheduleMenu">
                    <li>
                        <a href="schedule.php" class="<?php echo isDoctorActive('schedule.php'); ?>">
                            <i class="fas fa-calendar-alt"></i> View Schedule
                        </a>
                    </li>
                    <li>
                        <a href="set-availability.php" class="<?php echo isDoctorActive('set-availability.php'); ?>">
                            <i class="fas fa-clock"></i> Set Availability
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Notifications -->
            <li class="nav-item">
                <a href="notifications.php" class="nav-link <?php echo isDoctorActive('notifications.php'); ?>">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                    <?php if ($unread_notifications > 0): ?>
                        <span class="badge-counter"><?php echo $unread_notifications; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Divider -->
            <li class="nav-divider"></li>

            <!-- Profile Menu -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#profileMenu">
                    <i class="fas fa-user-circle"></i>
                    <span>My Account</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="profileMenu">
                    <li>
                        <a href="profile.php" class="<?php echo isDoctorActive('profile.php'); ?>">
                            <i class="fas fa-id-card"></i> View Profile
                        </a>
                    </li>
                    <li>
                        <a href="edit-profile.php" class="<?php echo isDoctorActive('edit-profile.php'); ?>">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </li>
                    <li>
                        <a href="change-password.php" class="<?php echo isDoctorActive('change-password.php'); ?>">
                            <i class="fas fa-key"></i> Change Password
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Logout -->
            <li class="nav-item">
                <a href="../auth/logout.php" class="nav-link text-danger" onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="hospital-contact">
            <i class="fas fa-phone-alt"></i>
            <span>Emergency: 1990</span>
        </div>
        <div class="version">
            <small>v2.0.0 | Doctor Panel</small>
        </div>
    </div>
</nav>

<style>
:root {
    --doctor-primary: #29569b;
    --doctor-secondary: #2e548f;
    --doctor-success: #198754;
    --doctor-info: #0dcaf0;
    --doctor-warning: #ffc107;
    --doctor-danger: #dc3545;
    --doctor-light: #f8f9fa;
    --doctor-dark: #212529;
    --sidebar-width: 280px;
}

.doctor-sidebar {
    width: var(--sidebar-width);
    background: linear-gradient(180deg, #446395 0%, #638bb3 100%);
    color: #fff;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
    overflow-x: hidden;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    z-index: 1000;
    transition: all 0.3s ease;
}

/* Sidebar Header */
.sidebar-header {
    padding: 25px 20px;
    border-bottom: 1px solid rgba(186, 171, 171, 0.1);
}

.hospital-logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.hospital-logo i {
    font-size: 2rem;
    color: var(--doctor-info);
    background: rgba(13, 202, 240, 0.1);
    padding: 10px;
    border-radius: 12px;
}

.logo-text h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
}

.logo-text span {
    font-size: 0.75rem;
    color: #a0aec0;
}

/* Doctor Profile */
.doctor-profile {
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.profile-image {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--doctor-primary), var(--doctor-info));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    font-weight: bold;
    color: white;
}

.profile-info h5 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: white;
}

.profile-info .badge {
    font-size: 0.65rem;
    padding: 3px 8px;
    margin-top: 5px;
}

/* Navigation Menu */
.sidebar-menu {
    padding: 20px 10px;
}

.nav-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.nav-item {
    margin-bottom: 2px;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: #e2e8f0;
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s;
    position: relative;
}

.nav-link:hover {
    background: rgba(255,255,255,0.1);
    color: white;
    transform: translateX(5px);
}

.nav-link.active {
    background: linear-gradient(135deg, var(--doctor-primary), var(--doctor-secondary));
    color: white;
    box-shadow: 0 5px 10px rgba(13, 110, 253, 0.3);
}

.nav-link i {
    width: 25px;
    font-size: 1.1rem;
    color: var(--doctor-info);
}

.nav-link.active i {
    color: white;
}

.nav-link span {
    flex: 1;
    font-size: 0.9rem;
    font-weight: 500;
}

.nav-link .arrow {
    font-size: 0.7rem;
    transition: transform 0.3s;
    color: #8798ae;
}

.nav-link[aria-expanded="true"] .arrow {
    transform: rotate(90deg);
}

/* Badge Counter */
.badge-counter {
    background: linear-gradient(135deg, var(--doctor-danger), #c82333);
    color: white;
    border-radius: 20px;
    padding: 2px 8px;
    font-size: 0.65rem;
    font-weight: 600;
    margin-left: 5px;
    animation: pulse 2s infinite;
}

.badge-counter.small {
    font-size: 0.6rem;
    padding: 2px 6px;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Submenu */
.submenu {
    list-style: none;
    padding-left: 45px;
    margin: 5px 0;
}

.submenu li a {
    display: flex;
    align-items: center;
    padding: 10px 15px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 0.85rem;
    border-radius: 8px;
    transition: all 0.3s;
}

.submenu li a i {
    width: 20px;
    font-size: 0.8rem;
    margin-right: 8px;
    color: var(--doctor-info);
}

.submenu li a:hover {
    background: rgba(255,255,255,0.05);
    color: white;
    padding-left: 20px;
}

.submenu li a.active {
    background: rgba(13, 202, 240, 0.1);
    color: var(--doctor-info);
}

/* Nav Divider */
.nav-divider {
    height: 1px;
    background: rgba(255,255,255,0.1);
    margin: 15px 0;
}

/* Sidebar Footer */
.sidebar-footer {
    padding: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
    margin-top: 20px;
}

.hospital-contact {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #a0aec0;
    font-size: 0.8rem;
    margin-bottom: 10px;
}

.hospital-contact i {
    color: var(--doctor-info);
}

.version {
    text-align: center;
    color: #6c757d;
    font-size: 0.7rem;
}

/* Custom Scrollbar */
.doctor-sidebar::-webkit-scrollbar {
    width: 5px;
}

.doctor-sidebar::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
}

.doctor-sidebar::-webkit-scrollbar-thumb {
    background: var(--doctor-info);
    border-radius: 10px;
}

.doctor-sidebar::-webkit-scrollbar-thumb:hover {
    background: var(--doctor-primary);
}

/* Mobile Responsive */
@media (max-width: 992px) {
    .doctor-sidebar {
        transform: translateX(-100%);
    }
    
    .doctor-sidebar.show {
        transform: translateX(0);
    }
}
</style>

<script>
// Toggle submenus
document.querySelectorAll('.has-submenu > .nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('data-target'));
        const arrow = this.querySelector('.arrow');
        
        // Close other open submenus
        document.querySelectorAll('.submenu.show').forEach(menu => {
            if (menu !== target) {
                menu.classList.remove('show');
                const otherLink = document.querySelector(`[data-target="#${menu.id}"]`);
                if (otherLink) {
                    otherLink.setAttribute('aria-expanded', 'false');
                }
            }
        });
        
        // Toggle current
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
        target.classList.toggle('show');
    });
});

// Auto-expand active submenu
document.addEventListener('DOMContentLoaded', function() {
    const activeLinks = document.querySelectorAll('.submenu .active');
    activeLinks.forEach(link => {
        const parentSubmenu = link.closest('.submenu');
        if (parentSubmenu) {
            parentSubmenu.classList.add('show');
            const parentLink = document.querySelector(`[data-target="#${parentSubmenu.id}"]`);
            if (parentLink) {
                parentLink.setAttribute('aria-expanded', 'true');
            }
        }
    });
});
</script>