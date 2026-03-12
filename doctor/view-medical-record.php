<?php
$page_title = 'View Medical Record';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$record_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get record details
$sql = "SELECT mr.*, 
               u.full_name as patient_name,
               u.email as patient_email,
               u.phone as patient_phone,
               p.blood_group,
               p.date_of_birth,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as patient_age
        FROM medical_records mr
        JOIN users u ON mr.patient_id = u.id
        LEFT JOIN patients p ON u.id = p.user_id
        WHERE mr.id = $record_id AND mr.doctor_id = $doctor_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Medical record not found';
    redirect('my-patients.php');
}

$record = mysqli_fetch_assoc($result);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="view-record-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-notes-medical"></i>
            Medical Record Details
        </h1>
        <div class="header-actions">
            <a href="patient-medical-history.php?patient_id=<?php echo $record['patient_id']; ?>" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Back to History
            </a>
            <a href="edit-medical-record.php?id=<?php echo $record_id; ?>" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="delete-medical-record.php?id=<?php echo $record_id; ?>" class="btn btn-danger" 
               onclick="return confirm('Are you sure you want to delete this record?')">
                <i class="fas fa-trash"></i> Delete
            </a>
        </div>
    </div>

    <!-- Record Header -->
    <div class="record-header">
        <div class="record-date-badge">
            <span class="day"><?php echo date('d', strtotime($record['record_date'])); ?></span>
            <span class="month"><?php echo date('M', strtotime($record['record_date'])); ?></span>
            <span class="year"><?php echo date('Y', strtotime($record['record_date'])); ?></span>
        </div>
        <div class="record-meta">
            <h2>Medical Examination Record</h2>
            <p>Record ID: #<?php echo str_pad($record['id'], 6, '0', STR_PAD_LEFT); ?></p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Patient Information -->
        <div class="col-md-4">
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-user"></i> Patient Information</h5>
                </div>
                <div class="card-body">
                    <div class="patient-profile">
                        <div class="patient-avatar-large">
                            <?php echo strtoupper(substr($record['patient_name'], 0, 1)); ?>
                        </div>
                        <div class="patient-info">
                            <h3><?php echo $record['patient_name']; ?></h3>
                            <p><i class="fas fa-id-card"></i> ID: #<?php echo $record['patient_id']; ?></p>
                        </div>
                    </div>

                    <div class="info-list">
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $record['patient_email']; ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-phone-alt"></i>
                            <span><?php echo $record['patient_phone'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-birthday-cake"></i>
                            <span>Age: <?php echo $record['patient_age']; ?> years</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-tint"></i>
                            <span>Blood Group: <?php echo $record['blood_group'] ?? 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($record['follow_up_date']): ?>
                <div class="follow-up-card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5><i class="fas fa-clock"></i> Follow-up Scheduled</h5>
                    </div>
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check fa-3x text-info mb-3"></i>
                        <h3><?php echo date('d M Y', strtotime($record['follow_up_date'])); ?></h3>
                        <p>A follow-up appointment has been scheduled for this date.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Medical Details -->
        <div class="col-md-8">
            <div class="medical-details-card">
                <div class="card-header">
                    <h5><i class="fas fa-stethoscope"></i> Medical Examination Details</h5>
                </div>
                <div class="card-body">
                    <?php if ($record['diagnosis']): ?>
                        <div class="detail-section">
                            <h6><i class="fas fa-notes-medical"></i> Diagnosis</h6>
                            <div class="content-box">
                                <?php echo nl2br($record['diagnosis']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($record['treatment']): ?>
                        <div class="detail-section">
                            <h6><i class="fas fa-pills"></i> Treatment Plan</h6>
                            <div class="content-box">
                                <?php echo nl2br($record['treatment']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($record['notes']): ?>
                        <div class="detail-section">
                            <h6><i class="fas fa-sticky-note"></i> Additional Notes</h6>
                            <div class="content-box">
                                <?php echo nl2br($record['notes']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="meta-info">
                        <small class="text-muted">
                            <i class="fas fa-clock"></i> Record created on <?php echo date('d M Y H:i', strtotime($record['created_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions mt-4">
                <a href="add-prescription.php?patient_id=<?php echo $record['patient_id']; ?>" class="action-btn">
                    <i class="fas fa-prescription"></i>
                    <span>Write Prescription</span>
                </a>
                <a href="add-progress.php?patient_id=<?php echo $record['patient_id']; ?>" class="action-btn">
                    <i class="fas fa-chart-line"></i>
                    <span>Track Progress</span>
                </a>
                <a href="patient-progress.php?patient_id=<?php echo $record['patient_id']; ?>" class="action-btn">
                    <i class="fas fa-chart-bar"></i>
                    <span>View Progress</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.view-record-page {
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

/* Record Header */
.record-header {
    background: white;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 30px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.record-date-badge {
    text-align: center;
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    color: white;
    padding: 15px 25px;
    border-radius: 12px;
    min-width: 100px;
}

.record-date-badge .day {
    font-size: 2rem;
    font-weight: 700;
    display: block;
    line-height: 1;
}

.record-date-badge .month {
    font-size: 1.1rem;
    display: block;
}

.record-date-badge .year {
    font-size: 0.9rem;
    opacity: 0.9;
}

.record-meta h2 {
    margin: 0 0 5px 0;
    font-size: 1.5rem;
    color: #212529;
}

.record-meta p {
    margin: 0;
    color: #6c757d;
}

/* Info Cards */
.info-card,
.medical-details-card,
.follow-up-card {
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

/* Patient Profile */
.patient-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
}

.patient-avatar-large {
    width: 70px;
    height: 70px;
    background: #e7f1ff;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: #0d6efd;
}

.patient-info h3 {
    margin: 0 0 5px 0;
    font-size: 1.2rem;
}

.patient-info p {
    margin: 0;
    color: #6c757d;
    font-size: 0.85rem;
}

/* Info List */
.info-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.info-item i {
    width: 20px;
    color: #0d6efd;
}

.info-item span {
    font-size: 0.9rem;
    color: #495057;
}

/* Detail Sections */
.detail-section {
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 1px solid #e9ecef;
}

.detail-section:last-child {
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 0;
}

.detail-section h6 {
    margin: 0 0 12px 0;
    color: #0d6efd;
    font-size: 1rem;
    font-weight: 600;
}

.detail-section h6 i {
    margin-right: 8px;
}

.content-box {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    font-size: 0.95rem;
    color: #212529;
    line-height: 1.6;
}

.meta-info {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
}

/* Quick Actions */
.quick-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.action-btn {
    background: white;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    text-decoration: none;
    color: #212529;
    transition: all 0.3s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.action-btn:hover {
    transform: translateY(-5px);
    background: #0d6efd;
    color: white;
}

.action-btn i {
    font-size: 1.8rem;
    color: #0d6efd;
    margin-bottom: 10px;
    display: block;
}

.action-btn:hover i {
    color: white;
}

.action-btn span {
    font-size: 0.9rem;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 768px) {
    .record-header {
        flex-direction: column;
        text-align: center;
    }
    
    .quick-actions {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>