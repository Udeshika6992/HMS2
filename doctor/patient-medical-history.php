<?php
$page_title = 'Patient Medical History';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

// Verify patient exists and doctor has treated them
$check_sql = "SELECT u.*, p.blood_group, p.date_of_birth,
                     TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age
              FROM users u
              JOIN patients p ON u.id = p.user_id
              WHERE u.id = $patient_id AND u.role = 'patient'
              AND EXISTS (SELECT 1 FROM appointments WHERE patient_id = u.id AND doctor_id = $doctor_id)";

$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = 'Patient not found';
    redirect('my-patients.php');
}

$patient = mysqli_fetch_assoc($check_result);

// Get all medical records
$records_sql = "SELECT mr.*, 
                       DATE_FORMAT(mr.record_date, '%d %b %Y') as formatted_date
                FROM medical_records mr
                WHERE mr.patient_id = $patient_id AND mr.doctor_id = $doctor_id
                ORDER BY mr.record_date DESC";
$records_result = mysqli_query($conn, $records_sql);

// Get records count
$total_records = mysqli_num_rows($records_result);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="medical-history-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1 class="page-title">
                <i class="fas fa-notes-medical"></i>
                Medical History
            </h1>
            <div class="patient-info-badge">
                <span class="patient-name"><?php echo $patient['full_name']; ?></span>
                <span class="patient-details">
                    <i class="fas fa-birthday-cake"></i> <?php echo $patient['age']; ?> yrs
                    <i class="fas fa-tint ms-2"></i> <?php echo $patient['blood_group'] ?? 'N/A'; ?>
                </span>
            </div>
        </div>
        <div class="header-actions">
            <a href="patient-details.php?id=<?php echo $patient_id; ?>" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Back to Patient
            </a>
            <a href="add-medical-record.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Add New Record
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="card-icon bg-primary">
                <i class="fas fa-notes-medical"></i>
            </div>
            <div class="card-info">
                <h3>Total Records</h3>
                <span class="number"><?php echo $total_records; ?></span>
            </div>
        </div>

        <div class="summary-card">
            <div class="card-icon bg-success">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="card-info">
                <h3>Last Visit</h3>
                <span class="number"><?php 
                    if ($total_records > 0) {
                        $last = mysqli_fetch_assoc($records_result);
                        mysqli_data_seek($records_result, 0);
                        echo date('d M Y', strtotime($last['record_date']));
                    } else {
                        echo 'N/A';
                    }
                ?></span>
            </div>
        </div>

        <div class="summary-card">
            <div class="card-icon bg-info">
                <i class="fas fa-clock"></i>
            </div>
            <div class="card-info">
                <h3>First Record</h3>
                <span class="number"><?php 
                    if ($total_records > 0) {
                        mysqli_data_seek($records_result, $total_records - 1);
                        $first = mysqli_fetch_assoc($records_result);
                        mysqli_data_seek($records_result, 0);
                        echo date('d M Y', strtotime($first['record_date']));
                    } else {
                        echo 'N/A';
                    }
                ?></span>
            </div>
        </div>
    </div>

    <!-- Timeline View -->
    <div class="timeline-container">
        <?php if ($records_result && $total_records > 0): ?>
            <div class="timeline">
                <?php 
                $current_year = '';
                while($record = mysqli_fetch_assoc($records_result)): 
                    $year = date('Y', strtotime($record['record_date']));
                ?>
                    <?php if ($year != $current_year): ?>
                        <?php if ($current_year != '') echo '</div>'; ?>
                        <div class="timeline-year">
                            <div class="year-badge"><?php echo $year; ?></div>
                        </div>
                        <div class="year-records">
                        <?php $current_year = $year; ?>
                    <?php endif; ?>

                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <span class="record-date">
                                    <i class="fas fa-calendar-alt"></i> 
                                    <?php echo date('d M', strtotime($record['record_date'])); ?>
                                </span>
                                <div class="record-actions">
                                    <a href="view-medical-record.php?id=<?php echo $record['id']; ?>" class="btn-sm" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit-medical-record.php?id=<?php echo $record['id']; ?>" class="btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <?php if ($record['diagnosis']): ?>
                                <div class="diagnosis-box">
                                    <strong>Diagnosis:</strong>
                                    <p><?php echo nl2br($record['diagnosis']); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($record['treatment']): ?>
                                <div class="treatment-box">
                                    <strong>Treatment:</strong>
                                    <p><?php echo nl2br($record['treatment']); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($record['follow_up_date']): ?>
                                <div class="follow-up">
                                    <i class="fas fa-clock"></i>
                                    Follow-up: <?php echo date('d M Y', strtotime($record['follow_up_date'])); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($record['notes']): ?>
                                <div class="notes">
                                    <small><?php echo nl2br($record['notes']); ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-notes-medical"></i>
                <h3>No Medical Records Found</h3>
                <p>Start by adding the first medical record for this patient.</p>
                <a href="add-medical-record.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Add First Record
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.medical-history-page {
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

.header-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.patient-info-badge {
    background: #e7f1ff;
    padding: 8px 16px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.patient-name {
    font-weight: 600;
    color: #0d6efd;
}

.patient-details {
    color: #495057;
    font-size: 0.85rem;
}

/* Summary Cards */
.summary-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.summary-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
}

.card-icon.bg-primary { background: #0d6efd; }
.card-icon.bg-success { background: #198754; }
.card-icon.bg-info { background: #0dcaf0; }

.card-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.9rem;
    color: #6c757d;
}

.card-info .number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #212529;
}

/* Timeline */
.timeline-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 30px;
    overflow: hidden;
}

.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-year {
    position: relative;
    margin: 30px 0 20px 0;
}

.year-badge {
    display: inline-block;
    background: #0d6efd;
    color: white;
    padding: 5px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
    position: relative;
    left: 20px;
}

.year-records {
    margin-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    padding-left: 45px;
}

.timeline-dot {
    position: absolute;
    left: 23px;
    top: 5px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #0d6efd;
    border: 3px solid white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    z-index: 1;
}

.timeline-content {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    position: relative;
    transition: all 0.3s;
}

.timeline-content:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.record-date {
    font-weight: 600;
    color: #0d6efd;
    background: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
}

.record-actions {
    display: flex;
    gap: 5px;
}

.record-actions .btn-sm {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #495057;
    text-decoration: none;
    transition: all 0.3s;
}

.record-actions .btn-sm:hover {
    background: #0d6efd;
    color: white;
}

.diagnosis-box,
.treatment-box {
    background: white;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 10px;
}

.diagnosis-box strong,
.treatment-box strong {
    display: block;
    margin-bottom: 5px;
    color: #495057;
    font-size: 0.85rem;
}

.diagnosis-box p,
.treatment-box p {
    margin: 0;
    color: #212529;
    font-size: 0.9rem;
}

.follow-up {
    background: #e7f1ff;
    color: #0d6efd;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    margin-top: 10px;
}

.notes {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px dashed #dee2e6;
    color: #6c757d;
    font-size: 0.85rem;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 16px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #212529;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .header-left {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .summary-cards {
        grid-template-columns: 1fr;
    }
    
    .timeline::before {
        left: 20px;
    }
    
    .timeline-item {
        padding-left: 35px;
    }
    
    .timeline-dot {
        left: 13px;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>