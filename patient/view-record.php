<?php
$page_title = 'View Medical Record';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$record_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get record details
$sql = "SELECT mr.*, 
               u.full_name as doctor_name,
               u.email as doctor_email,
               d.specialization,
               d.qualification,
               pat.full_name as patient_name,
               pat.email as patient_email,
               p.blood_group,
               p.date_of_birth,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as patient_age
        FROM medical_records mr
        JOIN users u ON mr.doctor_id = u.id
        LEFT JOIN doctors d ON u.id = d.user_id
        JOIN users pat ON mr.patient_id = pat.id
        LEFT JOIN patients p ON pat.id = p.user_id
        WHERE mr.id = $record_id AND mr.patient_id = $patient_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Medical record not found';
    redirect('medical-history.php');
}

$record = mysqli_fetch_assoc($result);
?>
<?php include '../includes/patient-header.php'; ?>

<div class="view-record-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-file-medical"></i>
            Medical Record Details
        </h1>
        <div class="header-actions">
            <a href="medical-history.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to History
            </a>
            <a href="download-record.php?id=<?php echo $record_id; ?>" class="btn btn-primary">
                <i class="fas fa-download"></i> Download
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
        <!-- Main Record Content -->
        <div class="col-lg-8">
            <!-- Diagnosis & Treatment -->
            <div class="record-card">
                <div class="card-header">
                    <h5><i class="fas fa-stethoscope"></i> Clinical Details</h5>
                </div>
                <div class="card-body">
                    <?php if ($record['diagnosis']): ?>
                        <div class="section">
                            <h6>Diagnosis</h6>
                            <div class="content-box">
                                <?php echo nl2br($record['diagnosis']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($record['treatment']): ?>
                        <div class="section">
                            <h6>Treatment / Prescription</h6>
                            <div class="content-box">
                                <?php echo nl2br($record['treatment']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($record['notes']): ?>
                        <div class="section">
                            <h6>Additional Notes</h6>
                            <div class="content-box">
                                <?php echo nl2br($record['notes']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($record['follow_up_date']): ?>
                        <div class="follow-up-box">
                            <i class="fas fa-calendar-check"></i>
                            <div>
                                <strong>Follow-up Scheduled:</strong>
                                <span><?php echo date('l, d F Y', strtotime($record['follow_up_date'])); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar Information -->
        <div class="col-lg-4">
            <!-- Doctor Information -->
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-user-md"></i> Attending Doctor</h5>
                </div>
                <div class="card-body">
                    <div class="doctor-profile">
                        <div class="doctor-avatar">
                            <?php echo strtoupper(substr($record['doctor_name'], 0, 1)); ?>
                        </div>
                        <div class="doctor-info">
                            <h6>Dr. <?php echo $record['doctor_name']; ?></h6>
                            <p><?php echo $record['specialization'] ?? 'General Practitioner'; ?></p>
                        </div>
                    </div>

                    <div class="info-list">
                        <div class="info-item">
                            <i class="fas fa-graduation-cap"></i>
                            <span><?php echo $record['qualification'] ?? 'MBBS'; ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $record['doctor_email']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Patient Information -->
            <div class="info-card">
                <div class="card-header">
                    <h5><i class="fas fa-user"></i> Patient Information</h5>
                </div>
                <div class="card-body">
                    <div class="info-list">
                        <div class="info-item">
                            <i class="fas fa-user"></i>
                            <span><?php echo $record['patient_name']; ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $record['patient_email']; ?></span>
                        </div>
                        <?php if ($record['patient_age']): ?>
                        <div class="info-item">
                            <i class="fas fa-birthday-cake"></i>
                            <span>Age: <?php echo $record['patient_age']; ?> years</span>
                        </div>
                        <?php endif; ?>
                        <?php if ($record['blood_group']): ?>
                        <div class="info-item">
                            <i class="fas fa-tint"></i>
                            <span>Blood Group: <?php echo $record['blood_group']; ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Record Actions -->
            <div class="actions-card">
                <h6>Record Actions</h6>
                <div class="action-buttons">
                    <a href="download-record.php?id=<?php echo $record_id; ?>" class="action-btn download">
                        <i class="fas fa-download"></i>
                        Download PDF
                    </a>
                    <a href="#" onclick="window.print()" class="action-btn print">
                        <i class="fas fa-print"></i>
                        Print Record
                    </a>
                    <a href="feedback.php?doctor_id=<?php echo $record['doctor_id']; ?>" class="action-btn feedback">
                        <i class="fas fa-star"></i>
                        Rate Doctor
                    </a>
                </div>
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
    background: linear-gradient(135deg, #10b981, #059669);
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
    color: #1f2937;
}

.record-meta p {
    margin: 0;
    color: #6c757d;
}

/* Record Card */
.record-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 20px;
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

/* Sections */
.section {
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 1px solid #e9ecef;
}

.section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.section h6 {
    margin: 0 0 12px 0;
    color: #10b981;
    font-size: 0.95rem;
    font-weight: 600;
}

.content-box {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    font-size: 0.95rem;
    color: #1f2937;
    line-height: 1.6;
}

/* Follow-up Box */
.follow-up-box {
    display: flex;
    align-items: center;
    gap: 15px;
    background: #ecfdf5;
    border-radius: 10px;
    padding: 15px;
    margin-top: 20px;
    border-left: 4px solid #10b981;
}

.follow-up-box i {
    font-size: 1.5rem;
    color: #10b981;
}

.follow-up-box strong {
    display: block;
    color: #065f46;
    font-size: 0.85rem;
    margin-bottom: 4px;
}

.follow-up-box span {
    color: #1f2937;
    font-weight: 500;
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 20px;
}

.doctor-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
}

.doctor-avatar {
    width: 60px;
    height: 60px;
    background: #10b981;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
}

.doctor-info h6 {
    margin: 0 0 5px 0;
    font-size: 1rem;
    font-weight: 600;
}

.doctor-info p {
    margin: 0;
    color: #6c757d;
    font-size: 0.85rem;
}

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
    color: #10b981;
    font-size: 1rem;
}

.info-item span {
    color: #4b5563;
    font-size: 0.9rem;
}

/* Actions Card */
.actions-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.actions-card h6 {
    margin: 0 0 15px 0;
    color: #1f2937;
    font-size: 0.95rem;
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.action-btn {
    padding: 12px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 10px;
}

.action-btn.download {
    background: #e7f1ff;
    color: #0d6efd;
}

.action-btn.print {
    background: #e2e3e5;
    color: #4b5563;
}

.action-btn.feedback {
    background: #fff3cd;
    color: #856404;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .record-header {
        flex-direction: column;
        text-align: center;
    }
    
    .doctor-profile {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>