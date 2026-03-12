<?php
$page_title = 'View Appointment';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get appointment details
$sql = "SELECT a.*, 
               u.full_name as doctor_name,
               u.email as doctor_email,
               u.phone as doctor_phone,
               d.specialization,
               d.qualification,
               d.about as doctor_about,
               dep.name as department_name
        FROM appointments a
        JOIN users u ON a.doctor_id = u.id
        LEFT JOIN doctors d ON u.id = d.user_id
        LEFT JOIN departments dep ON d.department_id = dep.id
        WHERE a.id = $appointment_id AND a.patient_id = $patient_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('my-appointments.php');
}

$appointment = mysqli_fetch_assoc($result);
?>
<?php include '../includes/patient-header.php'; ?>

<div class="view-appointment-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-calendar-check"></i>
            Appointment Details
        </h1>
        <div class="header-actions">
            <a href="my-appointments.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Appointments
            </a>
        </div>
    </div>

    <!-- Appointment Status Banner -->
    <div class="status-banner status-<?php echo $appointment['status']; ?>">
        <div class="status-icon">
            <i class="fas fa-<?php 
                echo $appointment['status'] == 'confirmed' ? 'check-circle' : 
                    ($appointment['status'] == 'pending' ? 'clock' : 
                    ($appointment['status'] == 'completed' ? 'check-double' : 'times-circle')); 
            ?>"></i>
        </div>
        <div class="status-info">
            <h3>Appointment <?php echo ucfirst($appointment['status']); ?></h3>
            <p>
                <?php 
                if ($appointment['status'] == 'confirmed') {
                    echo 'Your appointment has been confirmed. Please arrive 15 minutes early.';
                } elseif ($appointment['status'] == 'pending') {
                    echo 'Your appointment is pending confirmation from the doctor.';
                } elseif ($appointment['status'] == 'completed') {
                    echo 'This appointment has been completed. Thank you for visiting.';
                } else {
                    echo 'This appointment has been cancelled.';
                }
                ?>
            </p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Appointment Details -->
        <div class="col-lg-8">
            <div class="details-card">
                <div class="card-header">
                    <h5><i class="fas fa-clock"></i> Appointment Information</h5>
                </div>
                <div class="card-body">
                    <div class="appointment-datetime">
                        <div class="date-box">
                            <span class="day"><?php echo date('d', strtotime($appointment['appointment_date'])); ?></span>
                            <span class="month"><?php echo date('M', strtotime($appointment['appointment_date'])); ?></span>
                            <span class="year"><?php echo date('Y', strtotime($appointment['appointment_date'])); ?></span>
                        </div>
                        <div class="time-box">
                            <i class="fas fa-clock"></i>
                            <span><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></span>
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="info-row">
                            <label>Appointment ID:</label>
                            <span>#<?php echo str_pad($appointment['id'], 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        <div class="info-row">
                            <label>Booked On:</label>
                            <span><?php echo date('d M Y, h:i A', strtotime($appointment['created_at'])); ?></span>
                        </div>
                    </div>

                    <?php if ($appointment['symptoms']): ?>
                        <div class="section-box">
                            <h6><i class="fas fa-notes-medical"></i> Reason for Visit</h6>
                            <p><?php echo nl2br($appointment['symptoms']); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ($appointment['notes']): ?>
                        <div class="section-box">
                            <h6><i class="fas fa-sticky-note"></i> Doctor's Notes</h6>
                            <p><?php echo nl2br($appointment['notes']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($appointment['status'] == 'pending' || $appointment['status'] == 'confirmed'): ?>
                    <div class="card-footer">
                        <div class="action-buttons">
                            <a href="reschedule-appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-warning">
                                <i class="fas fa-calendar-alt"></i> Reschedule Appointment
                            </a>
                            <a href="cancel-appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-danger" 
                               onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                <i class="fas fa-times"></i> Cancel Appointment
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($appointment['status'] == 'completed'): ?>
                <div class="feedback-prompt">
                    <i class="fas fa-star"></i>
                    <div>
                        <h6>How was your visit?</h6>
                        <p>Share your experience with Dr. <?php echo $appointment['doctor_name']; ?></p>
                    </div>
                    <a href="feedback.php?doctor_id=<?php echo $appointment['doctor_id']; ?>" class="btn btn-primary">
                        Give Feedback <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Doctor Information -->
        <div class="col-lg-4">
            <div class="doctor-card">
                <div class="doctor-header">
                    <div class="doctor-avatar-large">
                        <?php echo strtoupper(substr($appointment['doctor_name'], 0, 1)); ?>
                    </div>
                    <h3>Dr. <?php echo $appointment['doctor_name']; ?></h3>
                    <p class="specialization"><?php echo $appointment['specialization']; ?></p>
                </div>

                <div class="doctor-details">
                    <div class="detail-item">
                        <i class="fas fa-graduation-cap"></i>
                        <div>
                            <label>Qualification</label>
                            <span><?php echo $appointment['qualification'] ?? 'MBBS'; ?></span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-building"></i>
                        <div>
                            <label>Department</label>
                            <span><?php echo $appointment['department_name'] ?? 'General'; ?></span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <label>Email</label>
                            <span><?php echo $appointment['doctor_email']; ?></span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <label>Phone</label>
                            <span><?php echo $appointment['doctor_phone'] ?? 'Not available'; ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($appointment['doctor_about']): ?>
                    <div class="doctor-about">
                        <h6>About</h6>
                        <p><?php echo $appointment['doctor_about']; ?></p>
                    </div>
                <?php endif; ?>

                <div class="doctor-footer">
                    <a href="doctor-details.php?id=<?php echo $appointment['doctor_id']; ?>" class="btn-view-profile">
                        <i class="fas fa-user-md"></i> View Full Profile
                    </a>
                </div>
            </div>

            <!-- Preparation Tips -->
            <div class="tips-card">
                <h6><i class="fas fa-lightbulb"></i> Appointment Tips</h6>
                <ul>
                    <li><i class="fas fa-check-circle"></i> Arrive 15 minutes early</li>
                    <li><i class="fas fa-check-circle"></i> Bring your insurance card</li>
                    <li><i class="fas fa-check-circle"></i> List your current medications</li>
                    <li><i class="fas fa-check-circle"></i> Write down any questions</li>
                </ul>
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

/* Status Banner */
.status-banner {
    background: white;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    border-left: 4px solid;
}

.status-banner.status-pending { border-left-color: #f59e0b; }
.status-banner.status-confirmed { border-left-color: #10b981; }
.status-banner.status-completed { border-left-color: #3b82f6; }
.status-banner.status-cancelled { border-left-color: #ef4444; }

.status-icon {
    width: 60px;
    height: 60px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

.status-pending .status-icon { background: #fff3cd; color: #f59e0b; }
.status-confirmed .status-icon { background: #d1e7dd; color: #10b981; }
.status-completed .status-icon { background: #cfe2ff; color: #3b82f6; }
.status-cancelled .status-icon { background: #f8d7da; color: #ef4444; }

.status-info h3 {
    margin: 0 0 5px 0;
    font-size: 1.2rem;
}

.status-info p {
    margin: 0;
    color: #6c757d;
}

/* Details Card */
.details-card {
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
    color: #1f2937;
}

.card-header h5 i {
    color: #10b981;
    margin-right: 8px;
}

.card-body {
    padding: 25px;
}

.card-footer {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

/* Appointment Datetime */
.appointment-datetime {
    display: flex;
    align-items: center;
    gap: 30px;
    margin-bottom: 25px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
}

.date-box {
    text-align: center;
    background: white;
    padding: 15px 25px;
    border-radius: 12px;
    min-width: 120px;
}

.date-box .day {
    font-size: 2.2rem;
    font-weight: 700;
    color: #10b981;
    display: block;
    line-height: 1;
}

.date-box .month {
    font-size: 1.1rem;
    color: #4b5563;
}

.date-box .year {
    font-size: 0.9rem;
    color: #6c757d;
}

.time-box {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1.3rem;
    color: #1f2937;
}

.time-box i {
    color: #10b981;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
}

.info-row {
    display: flex;
    flex-direction: column;
}

.info-row label {
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.info-row span {
    font-size: 0.9rem;
    color: #1f2937;
    font-weight: 500;
}

/* Section Box */
.section-box {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    margin-top: 20px;
}

.section-box h6 {
    margin: 0 0 10px 0;
    color: #10b981;
    font-size: 0.9rem;
}

.section-box h6 i {
    margin-right: 8px;
}

.section-box p {
    margin: 0;
    color: #4b5563;
    line-height: 1.6;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 15px;
}

.btn-warning, .btn-danger {
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-warning {
    background: #fff3cd;
    color: #856404;
}

.btn-warning:hover {
    background: #ffe69c;
    transform: translateY(-2px);
}

.btn-danger {
    background: #f8d7da;
    color: #842029;
}

.btn-danger:hover {
    background: #f1aeb5;
    transform: translateY(-2px);
}

/* Feedback Prompt */
.feedback-prompt {
    background: linear-gradient(135deg, #ffd70020, #ffa50020);
    border-radius: 12px;
    padding: 20px;
    margin-top: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    border: 1px solid #ffd700;
}

.feedback-prompt i {
    font-size: 2rem;
    color: #ffc107;
}

.feedback-prompt h6 {
    margin: 0 0 5px 0;
    font-size: 1rem;
}

.feedback-prompt p {
    margin: 0;
    color: #6c757d;
    font-size: 0.85rem;
}

.feedback-prompt .btn-primary {
    margin-left: auto;
    padding: 10px 20px;
    background: #ffc107;
    color: #1f2937;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
}

/* Doctor Card */
.doctor-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 20px;
}

.doctor-header {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 25px;
    text-align: center;
}

.doctor-avatar-large {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    margin: 0 auto 15px;
    border: 3px solid white;
}

.doctor-header h3 {
    margin: 0 0 5px 0;
    font-size: 1.2rem;
}

.doctor-header .specialization {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.doctor-details {
    padding: 20px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #e9ecef;
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-item i {
    width: 24px;
    color: #10b981;
    font-size: 1.1rem;
}

.detail-item div {
    flex: 1;
}

.detail-item label {
    display: block;
    font-size: 0.7rem;
    color: #6c757d;
    margin-bottom: 2px;
}

.detail-item span {
    font-size: 0.9rem;
    color: #1f2937;
    font-weight: 500;
}

.doctor-about {
    padding: 0 20px 20px;
}

.doctor-about h6 {
    margin: 0 0 8px 0;
    color: #10b981;
    font-size: 0.9rem;
}

.doctor-about p {
    margin: 0;
    color: #6c757d;
    font-size: 0.85rem;
    line-height: 1.5;
}

.doctor-footer {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    text-align: center;
}

.btn-view-profile {
    display: inline-block;
    padding: 10px 25px;
    background: #f8f9fa;
    color: #10b981;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-view-profile:hover {
    background: #10b981;
    color: white;
}

/* Tips Card */
.tips-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.tips-card h6 {
    margin: 0 0 15px 0;
    color: #1f2937;
    font-size: 0.95rem;
}

.tips-card h6 i {
    color: #10b981;
    margin-right: 8px;
}

.tips-card ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.tips-card li {
    padding: 8px 0;
    color: #4b5563;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
}

.tips-card li i {
    color: #10b981;
}

/* Responsive */
@media (max-width: 768px) {
    .status-banner {
        flex-direction: column;
        text-align: center;
    }
    
    .appointment-datetime {
        flex-direction: column;
        text-align: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .feedback-prompt {
        flex-direction: column;
        text-align: center;
    }
    
    .feedback-prompt .btn-primary {
        margin-left: 0;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>