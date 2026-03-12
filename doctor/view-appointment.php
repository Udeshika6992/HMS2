<?php
$page_title = 'View Appointment';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get appointment details
$sql = "SELECT a.*, 
               u.full_name as patient_name,
               u.phone as patient_phone,
               u.email as patient_email,
               u.address as patient_address,
               u.profile_image as patient_image,
               p.date_of_birth,
               p.gender,
               p.blood_group,
               p.emergency_contact,
               p.emergency_name,
               p.allergies,
               p.chronic_diseases,
               p.current_medications,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as patient_age
        FROM appointments a
        JOIN users u ON a.patient_id = u.id
        LEFT JOIN patients p ON u.id = p.user_id
        WHERE a.id = $appointment_id AND a.doctor_id = $doctor_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('appointments.php');
}

$appointment = mysqli_fetch_assoc($result);

// Get previous appointments
$prev_sql = "SELECT a.*, 
                    COUNT(*) as visit_count,
                    MAX(a.appointment_date) as last_visit
             FROM appointments a
             WHERE a.patient_id = {$appointment['patient_id']} 
               AND a.id != $appointment_id
               AND a.status = 'completed'
             GROUP BY a.patient_id";
$prev_result = mysqli_query($conn, $prev_sql);
$previous = mysqli_fetch_assoc($prev_result);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="view-appointment-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-calendar-check"></i>
            Appointment Details
        </h1>
        <div class="header-actions">
            <a href="appointments.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Appointments
            </a>
        </div>
    </div>

    <!-- Appointment Status Bar -->
    <div class="status-bar status-<?php echo $appointment['status']; ?>">
        <div class="status-info">
            <span class="status-label">Current Status:</span>
            <span class="status-value"><?php echo ucfirst($appointment['status']); ?></span>
        </div>
        <div class="status-actions">
            <?php if ($appointment['status'] == 'pending'): ?>
                <a href="confirm-appointment.php?id=<?php echo $appointment_id; ?>" class="btn-action success" onclick="return confirm('Confirm this appointment?')">
                    <i class="fas fa-check"></i> Confirm Appointment
                </a>
                <a href="cancel-appointment.php?id=<?php echo $appointment_id; ?>" class="btn-action danger" onclick="return confirm('Cancel this appointment?')">
                    <i class="fas fa-times"></i> Cancel Appointment
                </a>
            <?php elseif ($appointment['status'] == 'confirmed'): ?>
                <a href="complete-appointment.php?id=<?php echo $appointment_id; ?>" class="btn-action info" onclick="return confirm('Mark as completed?')">
                    <i class="fas fa-check-double"></i> Mark Completed
                </a>
                <a href="cancel-appointment.php?id=<?php echo $appointment_id; ?>" class="btn-action danger" onclick="return confirm('Cancel this appointment?')">
                    <i class="fas fa-times"></i> Cancel Appointment
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Patient Information -->
        <div class="col-lg-4">
            <div class="info-card patient-card">
                <div class="card-header">
                    <h5><i class="fas fa-user"></i> Patient Information</h5>
                </div>
                <div class="card-body">
                    <div class="patient-profile">
                        <div class="patient-avatar-large">
                            <?php echo strtoupper(substr($appointment['patient_name'], 0, 1)); ?>
                        </div>
                        <div class="patient-name-title">
                            <h3><?php echo $appointment['patient_name']; ?></h3>
                            <span class="badge bg-info">Patient ID: #<?php echo $appointment['patient_id']; ?></span>
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <i class="fas fa-birthday-cake"></i>
                            <div>
                                <label>Age</label>
                                <span><?php echo $appointment['patient_age'] ?? 'N/A'; ?> years</span>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-venus-mars"></i>
                            <div>
                                <label>Gender</label>
                                <span><?php echo ucfirst($appointment['gender'] ?? 'N/A'); ?></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-tint"></i>
                            <div>
                                <label>Blood Group</label>
                                <span><?php echo $appointment['blood_group'] ?? 'N/A'; ?></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <label>Phone</label>
                                <span><?php echo $appointment['patient_phone'] ?? 'N/A'; ?></span>
                            </div>
                        </div>
                        <div class="info-item full-width">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <label>Email</label>
                                <span><?php echo $appointment['patient_email']; ?></span>
                            </div>
                        </div>
                        <div class="info-item full-width">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <label>Address</label>
                                <span><?php echo $appointment['patient_address'] ?? 'N/A'; ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if ($appointment['emergency_name']): ?>
                        <div class="emergency-contact">
                            <h6><i class="fas fa-exclamation-triangle text-danger"></i> Emergency Contact</h6>
                            <p><strong><?php echo $appointment['emergency_name']; ?></strong> - <?php echo $appointment['emergency_contact']; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="patient-medical-history.php?patient_id=<?php echo $appointment['patient_id']; ?>" class="btn btn-primary w-100">
                        <i class="fas fa-notes-medical"></i> View Full Medical History
                    </a>
                </div>
            </div>

            <!-- Previous Visit Info -->
            <?php if ($previous): ?>
                <div class="info-card previous-visit-card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-history"></i> Previous Visit</h5>
                    </div>
                    <div class="card-body">
                        <div class="visit-stats">
                            <div class="stat">
                                <label>Total Visits</label>
                                <span class="value"><?php echo $previous['visit_count']; ?></span>
                            </div>
                            <div class="stat">
                                <label>Last Visit</label>
                                <span class="value"><?php echo date('d M Y', strtotime($previous['last_visit'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Appointment Details & Actions -->
        <div class="col-lg-8">
            <div class="info-card appointment-card">
                <div class="card-header">
                    <h5><i class="fas fa-clock"></i> Appointment Details</h5>
                </div>
                <div class="card-body">
                    <div class="appointment-datetime">
                        <div class="datetime-box">
                            <span class="day"><?php echo date('d', strtotime($appointment['appointment_date'])); ?></span>
                            <span class="month"><?php echo date('M', strtotime($appointment['appointment_date'])); ?></span>
                            <span class="year"><?php echo date('Y', strtotime($appointment['appointment_date'])); ?></span>
                        </div>
                        <div class="time-box">
                            <i class="fas fa-clock"></i>
                            <span><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></span>
                        </div>
                    </div>

                    <?php if ($appointment['symptoms']): ?>
                        <div class="section-box">
                            <h6><i class="fas fa-notes-medical"></i> Symptoms / Reason for Visit</h6>
                            <p><?php echo nl2br($appointment['symptoms']); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ($appointment['notes']): ?>
                        <div class="section-box">
                            <h6><i class="fas fa-sticky-note"></i> Additional Notes</h6>
                            <p><?php echo nl2br($appointment['notes']); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Medical Information -->
                    <?php if ($appointment['allergies'] || $appointment['chronic_diseases'] || $appointment['current_medications']): ?>
                        <div class="medical-info">
                            <h6><i class="fas fa-notes-medical"></i> Medical Information</h6>
                            
                            <?php if ($appointment['allergies']): ?>
                                <div class="info-row">
                                    <label>Allergies:</label>
                                    <span><?php echo nl2br($appointment['allergies']); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($appointment['chronic_diseases']): ?>
                                <div class="info-row">
                                    <label>Chronic Diseases:</label>
                                    <span><?php echo nl2br($appointment['chronic_diseases']); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($appointment['current_medications']): ?>
                                <div class="info-row">
                                    <label>Current Medications:</label>
                                    <span><?php echo nl2br($appointment['current_medications']); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions-grid">
                <a href="add-medical-record.php?patient_id=<?php echo $appointment['patient_id']; ?>&appointment_id=<?php echo $appointment_id; ?>" class="quick-action-card">
                    <i class="fas fa-notes-medical"></i>
                    <span>Add Medical Record</span>
                </a>
                <a href="add-prescription.php?patient_id=<?php echo $appointment['patient_id']; ?>&appointment_id=<?php echo $appointment_id; ?>" class="quick-action-card">
                    <i class="fas fa-prescription"></i>
                    <span>Write Prescription</span>
                </a>
                <a href="add-progress.php?patient_id=<?php echo $appointment['patient_id']; ?>" class="quick-action-card">
                    <i class="fas fa-chart-line"></i>
                    <span>Track Progress</span>
                </a>
                <a href="patient-progress.php?patient_id=<?php echo $appointment['patient_id']; ?>" class="quick-action-card">
                    <i class="fas fa-chart-bar"></i>
                    <span>View Progress</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.view-appointment-page {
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

/* Status Bar */
.status-bar {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    border-left: 4px solid;
}

.status-bar.status-pending { border-left-color: #ffc107; }
.status-bar.status-confirmed { border-left-color: #198754; }
.status-bar.status-completed { border-left-color: #0dcaf0; }
.status-bar.status-cancelled { border-left-color: #dc3545; }

.status-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.status-label {
    font-size: 0.9rem;
    color: #6c757d;
}

.status-value {
    font-size: 1.1rem;
    font-weight: 600;
    padding: 5px 15px;
    border-radius: 20px;
}

.status-pending .status-value { background: #fff3cd; color: #856404; }
.status-confirmed .status-value { background: #d1e7dd; color: #0f5132; }
.status-completed .status-value { background: #cff4fc; color: #055160; }
.status-cancelled .status-value { background: #f8d7da; color: #842029; }

.status-actions {
    display: flex;
    gap: 10px;
}

.btn-action {
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-action.success {
    background: #d1e7dd;
    color: #0f5132;
}

.btn-action.success:hover {
    background: #198754;
    color: white;
}

.btn-action.danger {
    background: #f8d7da;
    color: #842029;
}

.btn-action.danger:hover {
    background: #dc3545;
    color: white;
}

.btn-action.info {
    background: #cff4fc;
    color: #055160;
}

.btn-action.info:hover {
    background: #0dcaf0;
    color: white;
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
}

.card-header h5 i {
    color: #0d6efd;
    margin-right: 8px;
}

.card-body {
    padding: 20px;
}

.card-footer {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

/* Patient Profile */
.patient-profile {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.patient-avatar-large {
    width: 80px;
    height: 80px;
    background: #e7f1ff;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: #0d6efd;
}

.patient-name-title h3 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    color: #212529;
}

.patient-name-title .badge {
    margin-top: 5px;
    font-size: 0.7rem;
    padding: 4px 8px;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.info-item i {
    width: 24px;
    color: #0d6efd;
    font-size: 1.1rem;
}

.info-item div {
    flex: 1;
}

.info-item label {
    display: block;
    font-size: 0.7rem;
    color: #6c757d;
    margin-bottom: 2px;
}

.info-item span {
    font-size: 0.9rem;
    color: #212529;
    font-weight: 500;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

/* Emergency Contact */
.emergency-contact {
    background: #fff3cd;
    border-radius: 10px;
    padding: 15px;
    margin-top: 20px;
}

.emergency-contact h6 {
    margin: 0 0 10px 0;
    color: #856404;
    font-size: 0.9rem;
}

.emergency-contact p {
    margin: 0;
    color: #856404;
    font-size: 0.9rem;
}

/* Appointment Datetime */
.appointment-datetime {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
}

.datetime-box {
    text-align: center;
    background: white;
    padding: 10px 20px;
    border-radius: 10px;
    min-width: 100px;
}

.datetime-box .day {
    font-size: 2rem;
    font-weight: 700;
    color: #0d6efd;
    display: block;
    line-height: 1;
}

.datetime-box .month {
    font-size: 1rem;
    color: #495057;
}

.datetime-box .year {
    font-size: 0.8rem;
    color: #6c757d;
}

.time-box {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.5rem;
    color: #212529;
}

.time-box i {
    color: #0d6efd;
}

/* Section Box */
.section-box {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
}

.section-box h6 {
    margin: 0 0 10px 0;
    color: #495057;
    font-size: 0.9rem;
}

.section-box h6 i {
    color: #0d6efd;
    margin-right: 8px;
}

.section-box p {
    margin: 0;
    color: #212529;
    font-size: 0.9rem;
}

/* Medical Info */
.medical-info {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
}

.medical-info h6 {
    margin: 0 0 15px 0;
    color: #495057;
    font-size: 0.9rem;
}

.info-row {
    display: flex;
    margin-bottom: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9ecef;
}

.info-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-row label {
    width: 120px;
    font-size: 0.85rem;
    color: #6c757d;
}

.info-row span {
    flex: 1;
    font-size: 0.85rem;
    color: #212529;
}

/* Quick Actions Grid */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-top: 25px;
}

.quick-action-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    text-decoration: none;
    color: #212529;
    transition: all 0.3s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.quick-action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    background: #0d6efd;
    color: white;
}

.quick-action-card i {
    font-size: 1.8rem;
    color: #0d6efd;
    margin-bottom: 10px;
    display: block;
}

.quick-action-card:hover i {
    color: white;
}

.quick-action-card span {
    font-size: 0.85rem;
    font-weight: 500;
}

/* Visit Stats */
.visit-stats {
    display: flex;
    justify-content: space-around;
}

.stat {
    text-align: center;
}

.stat label {
    display: block;
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 5px;
}

.stat .value {
    font-size: 1.2rem;
    font-weight: 600;
    color: #212529;
}

/* Responsive */
@media (max-width: 768px) {
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .status-bar {
        flex-direction: column;
        gap: 15px;
    }
    
    .appointment-datetime {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>