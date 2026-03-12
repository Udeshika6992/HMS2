<?php
// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

// Helper function to check active menu
function isPatientActive($page) {
    global $current_page;
    return ($current_page == $page) ? 'active' : '';
}

function isPatientSubActive($pages) {
    global $current_page;
    return in_array($current_page, $pages) ? 'active' : '';
}

// Get counts for badges
$unread_notifications = getUnreadNotificationsCount($_SESSION['user_id'] ?? 0);
$unread_alerts = getUnreadAlertsCount($_SESSION['user_id'] ?? 0);
$upcoming_appointments = 0;
$pending_meds = 0;
$active_goals = 0;

if (isset($_SESSION['user_id'])) {
    $patient_id = $_SESSION['user_id'];
    $today = date('Y-m-d');
    
    // Upcoming appointments
    $appt_sql = "SELECT COUNT(*) as count FROM appointments WHERE patient_id = $patient_id AND appointment_date >= '$today' AND status IN ('pending', 'confirmed')";
    $appt_result = mysqli_query($conn, $appt_sql);
    if ($appt_result) {
        $appt_row = mysqli_fetch_assoc($appt_result);
        $upcoming_appointments = $appt_row['count'];
    }
    
    // Pending medications
    $meds_sql = "SELECT COUNT(*) as count FROM medication_tracker WHERE patient_id = $patient_id AND recorded_date = '$today' AND taken = 0";
    $meds_result = mysqli_query($conn, $meds_sql);
    if ($meds_result) {
        $meds_row = mysqli_fetch_assoc($meds_result);
        $pending_meds = $meds_row['count'];
    }
    
    // Active goals
    $goals_sql = "SELECT COUNT(*) as count FROM health_goals WHERE patient_id = $patient_id AND status = 'active'";
    $goals_result = mysqli_query($conn, $goals_sql);
    if ($goals_result) {
        $goals_row = mysqli_fetch_assoc($goals_result);
        $active_goals = $goals_row['count'];
    }
}
?>

<!-- Patient Sidebar -->
<nav id="patientSidebar" class="patient-sidebar">
    <div class="sidebar-header">
        <div class="hospital-logo">
            <i class="fas fa-hospital-alt"></i>
            <div class="logo-text">
                <h4>Delthota Hospital</h4>
                <span>Patient Portal</span>
            </div>
        </div>
    </div>

    <div class="patient-profile">
        <div class="profile-image">
            <?php 
            $patient_name = $_SESSION['user_name'] ?? 'Patient';
            $initial = strtoupper(substr($patient_name, 0, 1));
            echo $initial;
            ?>
        </div>
        <div class="profile-info">
            <h5><?php echo $patient_name; ?></h5>
            <span class="badge bg-success">Active</span>
        </div>
    </div>

    <div class="sidebar-menu">
        <ul class="nav-menu">
            
            <!-- ========== SECTION 1: DASHBOARD ========== -->
            <li class="nav-section">MAIN</li>
            
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo isPatientActive('dashboard.php'); ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span class="nav-text">Dashboard</span>
                    <?php if ($upcoming_appointments > 0): ?>
                        <span class="badge-counter"><?php echo $upcoming_appointments; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Appointments Hub -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#appointmentsMenu">
                    <i class="fas fa-calendar-check"></i>
                    <span class="nav-text">Appointments</span>
                    <?php if ($upcoming_appointments > 0): ?>
                        <span class="badge-counter"><?php echo $upcoming_appointments; ?></span>
                    <?php endif; ?>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="appointmentsMenu">
                    <li>
                        <a href="book-appointment.php" class="<?php echo isPatientActive('book-appointment.php'); ?>">
                            <i class="fas fa-plus-circle"></i> Book New Appointment
                        </a>
                    </li>
                    <li>
                        <a href="my-appointments.php" class="<?php echo isPatientActive('my-appointments.php'); ?>">
                            <i class="fas fa-list"></i> All Appointments
                        </a>
                    </li>
                    <li>
                        <a href="my-appointments.php?filter=upcoming" class="<?php echo isPatientSubActive(['my-appointments.php']); ?>">
                            <i class="fas fa-clock"></i> Upcoming
                            <?php if ($upcoming_appointments > 0): ?>
                                <span class="badge-counter small"><?php echo $upcoming_appointments; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                   
                    <li class="submenu-divider"></li>
                    
                    
                </ul>
            </li>

            <!-- ========== SECTION 2: HEALTH TRACKING ========== -->
            <li class="nav-section">HEALTH TRACKING</li>

            <!-- Progress Dashboard (Main Hub) -->
            <li class="nav-item">
                <a href="progress-dashboard.php" class="nav-link <?php echo isPatientActive('progress-dashboard.php'); ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span class="nav-text">Health Dashboard</span>
                    <?php if ($unread_alerts > 0): ?>
                        <span class="badge-counter" style="background: #f59e0b;"><?php echo $unread_alerts; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Log Data (Quick Actions) -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#logDataMenu">
                    <i class="fas fa-pen"></i>
                    <span class="nav-text">Log Health Data</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="logDataMenu">
                    <li>
                        <a href="log-progress.php" class="<?php echo isPatientActive('log-progress.php'); ?>">
                            <i class="fas fa-heartbeat"></i> Log Vital Signs
                        </a>
                    </li>
                    <li>
                        <a href="log-symptom.php" class="<?php echo isPatientActive('log-symptom.php'); ?>">
                            <i class="fas fa-notes-medical"></i> Log Symptom
                        </a>
                    </li>
                    <li>
                        <a href="medication-tracker.php" class="<?php echo isPatientActive('medication-tracker.php'); ?>">
                            <i class="fas fa-pills"></i> Track Medications
                            <?php if ($pending_meds > 0): ?>
                                <span class="badge-counter small"><?php echo $pending_meds; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- View Progress -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#viewProgressMenu">
                    <i class="fas fa-chart-line"></i>
                    <span class="nav-text">View Progress</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="viewProgressMenu">
                    <li>
                        <a href="my-progress.php" class="<?php echo isPatientActive('my-progress.php'); ?>">
                            <i class="fas fa-chart-bar"></i> My Progress
                        </a>
                    </li>
                    <li>
                        <a href="progress-charts.php" class="<?php echo isPatientActive('progress-charts.php'); ?>">
                            <i class="fas fa-chart-pie"></i> Progress Charts
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Analytics & Insights -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#analyticsMenu">
                    <i class="fas fa-brain"></i>
                    <span class="nav-text">Analytics & Insights</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="analyticsMenu">
                    <li>
                        <a href="advanced-analytics.php" class="<?php echo isPatientActive('advanced-analytics.php'); ?>">
                            <i class="fas fa-chart-pie"></i> Advanced Analytics
                        </a>
                    </li>
                    <li>
                        <a href="compare-periods.php" class="<?php echo isPatientActive('compare-periods.php'); ?>">
                            <i class="fas fa-balance-scale"></i> Compare Periods
                        </a>
                    </li>
                    <li>
                        <a href="trends-analysis.php" class="<?php echo isPatientActive('trends-analysis.php'); ?>">
                            <i class="fas fa-chart-line"></i> Trend Analysis
                        </a>
                    </li>
                    <li>
                        <a href="health-correlations.php" class="<?php echo isPatientActive('correlations.php'); ?>">
                            <i class="fas fa-link"></i> Health Correlations
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Goals & Achievements -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#goalsMenu">
                    <i class="fas fa-bullseye"></i>
                    <span class="nav-text">Goals & Achievements</span>
                    <?php if ($active_goals > 0): ?>
                        <span class="badge-counter"><?php echo $active_goals; ?></span>
                    <?php endif; ?>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="goalsMenu">
                    <li>
                        <a href="goals-list.php" class="<?php echo isPatientActive('goals-list.php'); ?>">
                            <i class="fas fa-list"></i> My Goals
                        </a>
                    </li>
                    <li>
                        <a href="add-goal.php" class="<?php echo isPatientActive('add-goal.php'); ?>">
                            <i class="fas fa-plus-circle"></i> Add New Goal
                        </a>
                    </li>
                    <li>
                        <a href="update-goal.php" class="<?php echo isPatientActive('update-goal.php'); ?>">
                            <i class="fas fa-edit"></i> Update Progress
                        </a>
                    </li>
                    <li>
                        <a href="achievement-badges.php" class="<?php echo isPatientActive('achievement-badges.php'); ?>">
                            <i class="fas fa-medal"></i> Achievements
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Reports & Export -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#reportsMenu">
                    <i class="fas fa-file-alt"></i>
                    <span class="nav-text">Reports & Export</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="reportsMenu">
                    <li>
                        <a href="progress-reports.php" class="<?php echo isPatientActive('progress-reports.php'); ?>">
                            <i class="fas fa-file-pdf"></i> Generate Report
                        </a>
                    </li>
                    <li>
                        <a href="export-progress.php" class="<?php echo isPatientActive('export-progress.php'); ?>">
                            <i class="fas fa-download"></i> Export Data
                        </a>
                    </li>
                </ul>
            </li>

            <!-- ========== SECTION 3: MEDICAL RECORDS ========== -->
            <li class="nav-section">MEDICAL RECORDS</li>

            <!-- Medical Records -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#medicalMenu">
                    <i class="fas fa-notes-medical"></i>
                    <span class="nav-text">Medical Records</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="medicalMenu">
                    <li>
                        <a href="medical-history.php" class="<?php echo isPatientActive('medical-history.php'); ?>">
                            <i class="fas fa-history"></i> Medical History
                        </a>
                    </li>
                    <li>
                        <a href="view-record.php" class="<?php echo isPatientActive('view-record.php'); ?>">
                            <i class="fas fa-file-medical"></i> View Records
                        </a>
                    </li>
                    <li>
                        <a href="download-record.php" class="<?php echo isPatientActive('download-record.php'); ?>">
                            <i class="fas fa-download"></i> Download Records
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Prescriptions -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#prescriptionsMenu">
                    <i class="fas fa-prescription"></i>
                    <span class="nav-text">Prescriptions</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="prescriptionsMenu">
                    <li>
                        <a href="prescriptions.php" class="<?php echo isPatientActive('prescriptions.php'); ?>">
                            <i class="fas fa-list"></i> All Prescriptions
                        </a>
                    </li>
                    <li>
                        <a href="view-prescription.php" class="<?php echo isPatientActive('view-prescription.php'); ?>">
                            <i class="fas fa-eye"></i> View Prescription
                        </a>
                    </li>
                    <li>
                        <a href="download-prescription.php" class="<?php echo isPatientActive('download-prescription.php'); ?>">
                            <i class="fas fa-download"></i> Download Prescription
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Symptoms -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#symptomMenu">
                    <i class="fas fa-thermometer-half"></i>
                    <span class="nav-text">Symptoms</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="symptomMenu">
                    <li>
                        <a href="log-symptom.php" class="<?php echo isPatientActive('log-symptom.php'); ?>">
                            <i class="fas fa-plus-circle"></i> Log Symptom
                        </a>
                    </li>
                    <li>
                        <a href="symptom-history.php" class="<?php echo isPatientActive('symptom-history.php'); ?>">
                            <i class="fas fa-list"></i> Symptom History
                        </a>
                    </li>
                    <li>
                        <a href="symptom-details.php" class="<?php echo isPatientActive('symptom-details.php'); ?>">
                            <i class="fas fa-eye"></i> Symptom Details
                        </a>
                    </li>
                    <li>
                        <a href="edit-symptom.php" class="<?php echo isPatientActive('edit-symptom.php'); ?>">
                            <i class="fas fa-edit"></i> Edit Symptom
                        </a>
                    </li>
                    <li>
                        <a href="delete-symptom.php" class="<?php echo isPatientActive('delete-symptom.php'); ?>">
                            <i class="fas fa-trash"></i> Delete Symptom
                        </a>
                    </li>
                </ul>
            </li>

            <!-- ========== SECTION 4: DOCTORS & FEEDBACK ========== -->
            <li class="nav-section">DOCTORS & FEEDBACK</li>

            <!-- Doctors -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#doctorsMenu">
                    <i class="fas fa-user-md"></i>
                    <span class="nav-text">Doctors</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="doctorsMenu">
                    <li>
                        <a href="doctors.php" class="<?php echo isPatientActive('doctors.php'); ?>">
                            <i class="fas fa-list"></i> All Doctors
                        </a>
                    </li>
                    <li>
                        <a href="doctor-details.php" class="<?php echo isPatientActive('doctor-details.php'); ?>">
                            <i class="fas fa-user-md"></i> Doctor Details
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Feedback -->
            <li class="nav-item">
                <a href="feedback.php" class="nav-link <?php echo isPatientActive('feedback.php'); ?>">
                    <i class="fas fa-star"></i>
                    <span class="nav-text">Give Feedback</span>
                </a>
            </li>

            <!-- ========== SECTION 5: NOTIFICATIONS ========== -->
            <li class="nav-section">ALERTS</li>

            <!-- Notifications -->
            <li class="nav-item">
                <a href="notifications.php" class="nav-link <?php echo isPatientActive('notifications.php'); ?>">
                    <i class="fas fa-bell"></i>
                    <span class="nav-text">Notifications</span>
                    <?php if ($unread_notifications + $unread_alerts > 0): ?>
                        <span class="badge-counter"><?php echo $unread_notifications + $unread_alerts; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Health Alerts -->
            <?php if ($unread_alerts > 0): ?>
            <li class="nav-item">
                <a href="progress-dashboard.php#alerts" class="nav-link">
                    <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
                    <span class="nav-text">Health Alerts</span>
                    <span class="badge-counter" style="background: #f59e0b;"><?php echo $unread_alerts; ?></span>
                </a>
            </li>
            <?php endif; ?>

            <!-- Alert Dismissal -->
            <li class="nav-item">
                <a href="dismiss-alert.php" class="nav-link <?php echo isPatientActive('dismiss-alert.php'); ?>">
                    <i class="fas fa-check-circle"></i>
                    <span class="nav-text">Dismiss Alerts</span>
                </a>
            </li>

            <!-- ========== SECTION 6: ACCOUNT ========== -->
            <li class="nav-section">ACCOUNT</li>

            <!-- Profile -->
            <li class="nav-item has-submenu">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#profileMenu">
                    <i class="fas fa-user-circle"></i>
                    <span class="nav-text">My Account</span>
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <ul class="submenu collapse" id="profileMenu">
                    <li>
                        <a href="profile.php" class="<?php echo isPatientActive('profile.php'); ?>">
                            <i class="fas fa-id-card"></i> View Profile
                        </a>
                    </li>
                    <li>
                        <a href="edit-profile.php" class="<?php echo isPatientActive('edit-profile.php'); ?>">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </li>
                    <li>
                        <a href="change-password.php" class="<?php echo isPatientActive('change-password.php'); ?>">
                            <i class="fas fa-key"></i> Change Password
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Logout -->
            <li class="nav-item">
                <a href="../auth/logout.php" class="nav-link text-danger" onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="nav-text">Logout</span>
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
            <small>v2.0.0 | Patient Portal</small>
        </div>
    </div>
</nav>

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
}

.patient-sidebar {
    width: var(--sidebar-width);
    background: linear-gradient(180deg, #064e3b 0%, #0f766e 100%);
    color: #ffffff;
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

/* Force white text */
.patient-sidebar,
.patient-sidebar *,
.nav-link,
.nav-link span,
.nav-link i,
.submenu li a,
.submenu li a i,
.hospital-contact span,
.logo-text h4,
.logo-text span,
.profile-info h5,
.sidebar-footer .version small {
    color: #ffffff !important;
}

/* Section Headers */
.nav-section {
    padding: 15px 20px 5px;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255,255,255,0.5) !important;
    font-weight: 600;
}

/* Sidebar Header */
.sidebar-header {
    padding: 25px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.hospital-logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.hospital-logo i {
    font-size: 2rem;
    color: #ffffff;
    background: rgba(255,255,255,0.1);
    padding: 10px;
    border-radius: 12px;
}

.logo-text h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.logo-text span {
    font-size: 0.75rem;
    opacity: 0.8;
}

/* Patient Profile */
.patient-profile {
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.profile-image {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--patient-primary), var(--patient-secondary));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    font-weight: bold;
}

.profile-info h5 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 600;
}

.profile-info .badge {
    font-size: 0.65rem;
    padding: 3px 8px;
    margin-top: 5px;
    background: rgba(255,255,255,0.2) !important;
}

/* Navigation Menu */
.sidebar-menu {
    padding: 10px 10px;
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
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s;
    position: relative;
}

.nav-link:hover {
    background: rgba(255,255,255,0.1);
    transform: translateX(5px);
}

.nav-link.active {
    background: linear-gradient(135deg, var(--patient-primary), var(--patient-primary-dark));
    box-shadow: 0 5px 10px rgba(16, 185, 129, 0.3);
}

.nav-link i {
    width: 25px;
    font-size: 1.1rem;
}

.nav-text {
    flex: 1;
    font-size: 0.9rem;
    font-weight: 500;
}

.nav-link .arrow {
    font-size: 0.7rem;
    transition: transform 0.3s;
}

.nav-link[aria-expanded="true"] .arrow {
    transform: rotate(90deg);
}

/* Badge Counter */
.badge-counter {
    background: linear-gradient(135deg, var(--patient-danger), #b91c1c);
    border-radius: 20px;
    padding: 2px 8px;
    font-size: 0.65rem;
    font-weight: 600;
    margin-left: 5px;
    animation: pulse 2s infinite;
    color: #ffffff !important;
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
    padding: 8px 15px;
    text-decoration: none;
    font-size: 0.85rem;
    border-radius: 8px;
    transition: all 0.3s;
    opacity: 0.9;
}

.submenu li a i {
    width: 20px;
    font-size: 0.8rem;
    margin-right: 8px;
}

.submenu li a:hover {
    background: rgba(255,255,255,0.1);
    padding-left: 20px;
    opacity: 1;
}

.submenu li a.active {
    background: rgba(16, 185, 129, 0.3);
    opacity: 1;
}

.submenu-divider {
    height: 1px;
    background: rgba(255,255,255,0.1);
    margin: 8px 0;
}

/* Nav Divider */
.nav-divider {
    height: 1px;
    background: rgba(255,255,255,0.15);
    margin: 15px 0;
}

/* Sidebar Footer */
.sidebar-footer {
    padding: 20px;
    border-top: 1px solid rgba(255,255,255,0.15);
    margin-top: 20px;
}

.hospital-contact {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    margin-bottom: 10px;
}

.version {
    text-align: center;
    opacity: 0.5;
    font-size: 0.7rem;
}

/* Custom Scrollbar */
.patient-sidebar::-webkit-scrollbar {
    width: 5px;
}

.patient-sidebar::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
}

.patient-sidebar::-webkit-scrollbar-thumb {
    background: var(--patient-primary);
    border-radius: 10px;
}

.patient-sidebar::-webkit-scrollbar-thumb:hover {
    background: var(--patient-primary-dark);
}

/* Mobile Responsive */
@media (max-width: 992px) {
    .patient-sidebar {
        transform: translateX(-100%);
    }
    
    .patient-sidebar.show {
        transform: translateX(0);
    }
}

/* Text colors override */
.text-danger {
    color: #fca5a5 !important;
}

.text-danger:hover {
    color: #ffffff !important;
    background: rgba(239, 68, 68, 0.3) !important;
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