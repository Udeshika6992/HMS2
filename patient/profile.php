<?php
$page_title = 'My Profile';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get patient details
$sql = "SELECT u.*, p.date_of_birth, p.gender, p.blood_group,
               p.emergency_contact, p.emergency_name,
               p.allergies, p.chronic_diseases, p.current_medications,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age
        FROM users u
        JOIN patients p ON u.id = p.user_id
        WHERE u.id = $patient_id";

$result = mysqli_query($conn, $sql);
$patient = mysqli_fetch_assoc($result);

// Get statistics
$stats_sql = "SELECT 
                COUNT(*) as total_appointments,
                COUNT(DISTINCT doctor_id) as total_doctors,
                MAX(appointment_date) as last_visit
              FROM appointments
              WHERE patient_id = $patient_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);

// Get recent activity
$activity_sql = "SELECT * FROM activity_logs 
                 WHERE user_id = $patient_id 
                 ORDER BY created_at DESC 
                 LIMIT 5";
$activity_result = mysqli_query($conn, $activity_sql);
?>
<?php include '../includes/patient-header.php'; ?>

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
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($patient['full_name'], 0, 1)); ?>
                    </div>
                    <h2><?php echo $patient['full_name']; ?></h2>
                    <p class="patient-id">Patient ID: #<?php echo str_pad($patient_id, 6, '0', STR_PAD_LEFT); ?></p>
                </div>

                <div class="profile-stats">
                    <div class="stat-item">
                        <span class="stat-value"><?php echo $stats['total_appointments'] ?? 0; ?></span>
                        <span class="stat-label">Appointments</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value"><?php echo $stats['total_doctors'] ?? 0; ?></span>
                        <span class="stat-label">Doctors</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value"><?php echo $patient['age'] ?? 0; ?></span>
                        <span class="stat-label">Age</span>
                    </div>
                </div>

                <div class="profile-contact">
                    <h6><i class="fas fa-envelope"></i> Email</h6>
                    <p><?php echo $patient['email']; ?></p>

                    <h6><i class="fas fa-phone-alt"></i> Phone</h6>
                    <p><?php echo $patient['phone'] ?? 'Not provided'; ?></p>

                    <h6><i class="fas fa-map-marker-alt"></i> Address</h6>
                    <p><?php echo $patient['address'] ?? 'Not provided'; ?></p>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="info-card">
                <h5><i class="fas fa-user"></i> Personal Information</h5>
                <div class="info-grid">
                    <div class="info-row">
                        <label>Full Name</label>
                        <span><?php echo $patient['full_name']; ?></span>
                    </div>
                    <div class="info-row">
                        <label>Date of Birth</label>
                        <span><?php echo $patient['date_of_birth'] ? date('d M Y', strtotime($patient['date_of_birth'])) : 'Not provided'; ?></span>
                    </div>
                    <div class="info-row">
                        <label>Gender</label>
                        <span><?php echo ucfirst($patient['gender'] ?? 'Not provided'); ?></span>
                    </div>
                    <div class="info-row">
                        <label>Blood Group</label>
                        <span><?php echo $patient['blood_group'] ?? 'Not provided'; ?></span>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="info-card">
                <h5><i class="fas fa-exclamation-triangle"></i> Emergency Contact</h5>
                <div class="info-grid">
                    <div class="info-row">
                        <label>Contact Name</label>
                        <span><?php echo $patient['emergency_name'] ?? 'Not provided'; ?></span>
                    </div>
                    <div class="info-row">
                        <label>Contact Number</label>
                        <span><?php echo $patient['emergency_contact'] ?? 'Not provided'; ?></span>
                    </div>
                </div>
            </div>

            <!-- Medical Information -->
            <div class="info-card">
                <h5><i class="fas fa-notes-medical"></i> Medical Information</h5>
                
                <?php if ($patient['allergies']): ?>
                    <div class="info-row full">
                        <label>Allergies</label>
                        <p><?php echo nl2br($patient['allergies']); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($patient['chronic_diseases']): ?>
                    <div class="info-row full">
                        <label>Chronic Diseases</label>
                        <p><?php echo nl2br($patient['chronic_diseases']); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($patient['current_medications']): ?>
                    <div class="info-row full">
                        <label>Current Medications</label>
                        <p><?php echo nl2br($patient['current_medications']); ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!$patient['allergies'] && !$patient['chronic_diseases'] && !$patient['current_medications']): ?>
                    <p class="text-muted">No medical information provided.</p>
                <?php endif; ?>
            </div>

            <!-- Recent Activity -->
            <div class="info-card">
                <h5><i class="fas fa-history"></i> Recent Activity</h5>
                <div class="activity-list">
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
                        <p class="text-muted">No recent activity</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 30px 20px;
    text-align: center;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    background: rgba(255,255,255,0.2);
    border-radius: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: bold;
    margin: 0 auto 15px;
    border: 4px solid white;
}

.profile-header h2 {
    margin: 0 0 5px 0;
    font-size: 1.3rem;
}

.patient-id {
    margin: 0;
    opacity: 0.9;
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
    color: #1f2937;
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
    color: #10b981;
    font-size: 0.9rem;
}

.profile-contact h6 i {
    width: 20px;
    margin-right: 8px;
}

.profile-contact p {
    margin: 0 0 10px 25px;
    color: #4b5563;
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 25px;
    margin-bottom: 25px;
}

.info-card h5 {
    margin: 0 0 20px 0;
    color: #1f2937;
    font-size: 1rem;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
}

.info-card h5 i {
    color: #10b981;
    margin-right: 8px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.info-row {
    display: flex;
    flex-direction: column;
}

.info-row.full {
    grid-column: 1 / -1;
}

.info-row label {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.info-row span {
    font-size: 0.95rem;
    color: #1f2937;
    font-weight: 500;
}

.info-row p {
    margin: 0;
    color: #4b5563;
    line-height: 1.5;
}

/* Activity List */
.activity-list {
    margin-top: 10px;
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
    color: #10b981;
    font-size: 0.5rem;
    padding-top: 6px;
}

.activity-content {
    flex: 1;
}

.activity-content p {
    margin: 0 0 4px 0;
    color: #1f2937;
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

<?php include '../includes/patient-footer.php'; ?>