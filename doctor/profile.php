<?php
$page_title = 'My Profile';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get doctor details with department
$sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about,
               d.available_days, d.available_time_start, d.available_time_end,
               dep.name as department_name
        FROM users u
        JOIN doctors d ON u.id = d.user_id
        LEFT JOIN departments dep ON d.department_id = dep.id
        WHERE u.id = $doctor_id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$doctor = mysqli_fetch_assoc($result);

// Check if feedback table exists and has appointment_id column
$feedback_check = mysqli_query($conn, "SHOW TABLES LIKE 'feedback'");
$feedback_exists = mysqli_num_rows($feedback_check) > 0;

if ($feedback_exists) {
    // Check if appointment_id column exists in feedback table
    $column_check = mysqli_query($conn, "SHOW COLUMNS FROM feedback LIKE 'appointment_id'");
    $appointment_id_exists = mysqli_num_rows($column_check) > 0;
    
    if ($appointment_id_exists) {
        // Query with feedback table
        $stats_sql = "SELECT 
                        COUNT(DISTINCT a.patient_id) as total_patients,
                        COUNT(*) as total_appointments,
                        SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
                        AVG(f.rating) as avg_rating
                      FROM appointments a
                      LEFT JOIN feedback f ON a.id = f.appointment_id
                      WHERE a.doctor_id = $doctor_id";
    } else {
        // Feedback table exists but no appointment_id - use simpler join or no join
        $stats_sql = "SELECT 
                        COUNT(DISTINCT a.patient_id) as total_patients,
                        COUNT(*) as total_appointments,
                        SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
                        (SELECT AVG(rating) FROM feedback WHERE doctor_id = $doctor_id) as avg_rating
                      FROM appointments a
                      WHERE a.doctor_id = $doctor_id";
    }
} else {
    // No feedback table - simple query
    $stats_sql = "SELECT 
                    COUNT(DISTINCT a.patient_id) as total_patients,
                    COUNT(*) as total_appointments,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed
                  FROM appointments a
                  WHERE a.doctor_id = $doctor_id";
}

$stats_result = mysqli_query($conn, $stats_sql);

if (!$stats_result) {
    // Ultimate fallback - initialize with zeros
    $stats = [
        'total_patients' => 0,
        'total_appointments' => 0,
        'completed' => 0,
        'avg_rating' => 0
    ];
} else {
    $stats = mysqli_fetch_assoc($stats_result);
    // Ensure avg_rating is set
    if (!isset($stats['avg_rating'])) {
        $stats['avg_rating'] = 0;
    }
}

// Get recent activity
$activity_sql = "SELECT * FROM activity_logs 
                 WHERE user_id = $doctor_id 
                 ORDER BY created_at DESC 
                 LIMIT 10";
$activity_result = mysqli_query($conn, $activity_sql);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="profile-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-user-circle"></i>
            My Profile
        </h1>
        <div class="header-actions">
            <a href="edit-profile.php" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
            <a href="change-password.php" class="btn btn-outline-secondary">
                <i class="fas fa-key"></i> Change Password
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar-large">
                        <?php echo strtoupper(substr($doctor['full_name'], 0, 1)); ?>
                    </div>
                    <h2><?php echo $doctor['full_name']; ?></h2>
                    <p class="specialization"><?php echo $doctor['specialization']; ?></p>
                    <p class="doctor-id">Doctor ID: #<?php echo str_pad($doctor_id, 4, '0', STR_PAD_LEFT); ?></p>
                </div>

                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-value"><?php echo $stats['total_patients'] ?? 0; ?></span>
                        <span class="stat-label">Patients</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value"><?php echo $stats['total_appointments'] ?? 0; ?></span>
                        <span class="stat-label">Appointments</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value"><?php echo isset($stats['avg_rating']) ? number_format($stats['avg_rating'], 1) : '0.0'; ?></span>
                        <span class="stat-label">Rating</span>
                    </div>
                </div>

                <div class="profile-contact">
                    <h6><i class="fas fa-envelope"></i> Email</h6>
                    <p><?php echo $doctor['email']; ?></p>

                    <h6><i class="fas fa-phone-alt"></i> Phone</h6>
                    <p><?php echo $doctor['phone'] ?? 'Not provided'; ?></p>

                    <h6><i class="fas fa-map-marker-alt"></i> Address</h6>
                    <p><?php echo $doctor['address'] ?? 'Not provided'; ?></p>
                </div>
            </div>
        </div>

        <!-- Details & Activity -->
        <div class="col-lg-8">
            <!-- Professional Info -->
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-stethoscope"></i> Professional Information</h5>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-row">
                            <label>Specialization:</label>
                            <span><?php echo $doctor['specialization']; ?></span>
                        </div>
                        <div class="info-row">
                            <label>Qualification:</label>
                            <span><?php echo $doctor['qualification'] ?? 'Not specified'; ?></span>
                        </div>
                        <div class="info-row">
                            <label>Experience:</label>
                            <span><?php echo $doctor['experience'] ?? '0'; ?> years</span>
                        </div>
                        <div class="info-row">
                            <label>Department:</label>
                            <span><?php echo $doctor['department_name'] ?? 'Not assigned'; ?></span>
                        </div>
                    </div>

                    <?php if ($doctor['about']): ?>
                        <div class="about-section">
                            <h6>About</h6>
                            <p><?php echo nl2br($doctor['about']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Availability -->
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-clock"></i> Availability Schedule</h5>
                    <a href="set-availability.php" class="btn-edit">Edit Schedule</a>
                </div>
                <div class="card-body">
                    <?php if ($doctor['available_days']): ?>
                        <div class="availability-days">
                            <?php 
                            $days_map = [
                                'Mon' => 'Monday',
                                'Tue' => 'Tuesday',
                                'Wed' => 'Wednesday',
                                'Thu' => 'Thursday',
                                'Fri' => 'Friday',
                                'Sat' => 'Saturday',
                                'Sun' => 'Sunday'
                            ];
                            $available_days = explode(',', $doctor['available_days']);
                            foreach ($available_days as $day): ?>
                                <span class="day-badge">
                                    <?php echo $days_map[$day] ?? $day; ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <div class="availability-time">
                            <i class="fas fa-hourglass-start"></i> Start: <?php echo date('h:i A', strtotime($doctor['available_time_start'])); ?>
                            <i class="fas fa-hourglass-end ms-3"></i> End: <?php echo date('h:i A', strtotime($doctor['available_time_end'])); ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No availability set. <a href="set-availability.php">Set your schedule</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-history"></i> Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        <?php if ($activity_result && mysqli_num_rows($activity_result) > 0): ?>
                            <?php while($activity = mysqli_fetch_assoc($activity_result)): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="fas fa-circle"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p><?php echo $activity['action']; ?></p>
                                        <small><?php echo date('d M Y H:i', strtotime($activity['created_at'])); ?></small>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted text-center">No recent activity</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Add all your existing CSS styles here */
.profile-page {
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

/* Profile Card */
.profile-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

.profile-header {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    color: white;
    padding: 30px 20px;
    text-align: center;
}

.profile-avatar-large {
    width: 100px;
    height: 100px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: bold;
    margin: 0 auto 20px;
    border: 4px solid white;
}

.profile-header h2 {
    margin: 0 0 5px 0;
    font-size: 1.5rem;
}

.profile-header .specialization {
    margin: 0;
    opacity: 0.9;
    font-size: 1rem;
}

.profile-header .doctor-id {
    margin: 10px 0 0 0;
    opacity: 0.8;
    font-size: 0.85rem;
}

.profile-stats {
    display: flex;
    border-bottom: 1px solid #e9ecef;
}

.stat-item {
    flex: 1;
    text-align: center;
    padding: 20px;
}

.stat-value {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: #212529;
}

.stat-label {
    font-size: 0.8rem;
    color: #6c757d;
}

.profile-contact {
    padding: 20px;
}

.profile-contact h6 {
    margin: 15px 0 5px 0;
    color: #0d6efd;
    font-size: 0.9rem;
}

.profile-contact h6 i {
    width: 20px;
    margin-right: 8px;
}

.profile-contact p {
    margin: 0 0 10px 25px;
    color: #495057;
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 25px;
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
    color: #495057;
}

.card-header h5 i {
    color: #0d6efd;
    margin-right: 8px;
}

.btn-edit {
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.85rem;
}

.card-body {
    padding: 20px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}

.info-row {
    display: flex;
    flex-direction: column;
}

.info-row label {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.info-row span {
    font-size: 0.95rem;
    color: #212529;
    font-weight: 500;
}

.about-section {
    border-top: 1px solid #e9ecef;
    padding-top: 20px;
    margin-top: 10px;
}

.about-section h6 {
    color: #0d6efd;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.about-section p {
    color: #495057;
    line-height: 1.6;
}

/* Availability */
.availability-days {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}

.day-badge {
    background: #e7f1ff;
    color: #0d6efd;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
}

.availability-time {
    color: #495057;
    font-size: 0.95rem;
}

.availability-time i {
    color: #0d6efd;
    margin-right: 5px;
}

/* Activity Timeline */
.activity-timeline {
    max-height: 300px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #f1f3f5;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    color: #0d6efd;
    font-size: 0.5rem;
    padding-top: 6px;
}

.activity-content {
    flex: 1;
}

.activity-content p {
    margin: 0 0 4px 0;
    color: #212529;
    font-size: 0.9rem;
}

.activity-content small {
    color: #6c757d;
    font-size: 0.75rem;
}

/* Responsive */
@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>