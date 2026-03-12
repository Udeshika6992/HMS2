<?php
$page_title = 'Patient Details';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get patient details and verify doctor has treated this patient
$sql = "SELECT u.*, 
               p.date_of_birth, p.gender, p.blood_group, p.emergency_contact, p.emergency_name,
               p.allergies, p.chronic_diseases, p.current_medications,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age
        FROM users u
        JOIN patients p ON u.id = p.user_id
        WHERE u.id = $patient_id AND u.role = 'patient'
        AND EXISTS (SELECT 1 FROM appointments WHERE patient_id = u.id AND doctor_id = $doctor_id)";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Patient not found or you have not treated this patient';
    redirect('my-patients.php');
}

$patient = mysqli_fetch_assoc($result);

// Get appointment history
$appointments_sql = "SELECT a.*, 
                            CASE 
                                WHEN a.appointment_date < CURDATE() THEN 'past'
                                WHEN a.appointment_date = CURDATE() THEN 'today'
                                ELSE 'upcoming'
                            END as period
                     FROM appointments a
                     WHERE a.patient_id = $patient_id AND a.doctor_id = $doctor_id
                     ORDER BY a.appointment_date DESC, a.appointment_time DESC
                     LIMIT 10";
$appointments_result = mysqli_query($conn, $appointments_sql);

// Get medical records
$records_sql = "SELECT mr.* 
                FROM medical_records mr
                WHERE mr.patient_id = $patient_id AND mr.doctor_id = $doctor_id
                ORDER BY mr.record_date DESC
                LIMIT 5";
$records_result = mysqli_query($conn, $records_sql);

// Get prescriptions
$prescriptions_sql = "SELECT p.* 
                      FROM prescriptions p
                      WHERE p.patient_id = $patient_id AND p.doctor_id = $doctor_id
                      ORDER BY p.prescribed_date DESC
                      LIMIT 5";
$prescriptions_result = mysqli_query($conn, $prescriptions_sql);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="patient-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-user"></i>
            Patient Details
        </h1>
        <div class="header-actions">
            <a href="my-patients.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Patients
            </a>
        </div>
    </div>

    <!-- Patient Profile -->
    <div class="patient-profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($patient['full_name'], 0, 1)); ?>
            </div>
            <div class="profile-title">
                <h2><?php echo $patient['full_name']; ?></h2>
                <p><i class="fas fa-id-card"></i> Patient ID: #<?php echo $patient['id']; ?></p>
            </div>
            <div class="profile-status">
                <span class="badge bg-success">
                    <i class="fas fa-circle"></i> Active Patient
                </span>
            </div>
        </div>

        <div class="profile-body">
            <div class="info-grid">
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <label>Email</label>
                        <span><?php echo $patient['email']; ?></span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <label>Phone</label>
                        <span><?php echo $patient['phone'] ?? 'N/A'; ?></span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-birthday-cake"></i>
                    <div>
                        <label>Age / DOB</label>
                        <span><?php echo $patient['age']; ?> years (<?php echo date('d M Y', strtotime($patient['date_of_birth'])); ?>)</span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-venus-mars"></i>
                    <div>
                        <label>Gender</label>
                        <span><?php echo ucfirst($patient['gender'] ?? 'N/A'); ?></span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-tint"></i>
                    <div>
                        <label>Blood Group</label>
                        <span><?php echo $patient['blood_group'] ?? 'N/A'; ?></span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <label>Address</label>
                        <span><?php echo $patient['address'] ?? 'N/A'; ?></span>
                    </div>
                </div>
            </div>

            <?php if ($patient['emergency_name']): ?>
                <div class="emergency-info">
                    <h6><i class="fas fa-exclamation-triangle text-danger"></i> Emergency Contact</h6>
                    <p><strong><?php echo $patient['emergency_name']; ?></strong> - <?php echo $patient['emergency_contact']; ?></p>
                </div>
            <?php endif; ?>

            <?php if ($patient['allergies'] || $patient['chronic_diseases'] || $patient['current_medications']): ?>
                <div class="medical-info">
                    <h6><i class="fas fa-notes-medical"></i> Medical Information</h6>
                    
                    <?php if ($patient['allergies']): ?>
                        <div class="info-row">
                            <label>Allergies:</label>
                            <span><?php echo nl2br($patient['allergies']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($patient['chronic_diseases']): ?>
                        <div class="info-row">
                            <label>Chronic Diseases:</label>
                            <span><?php echo nl2br($patient['chronic_diseases']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($patient['current_medications']): ?>
                        <div class="info-row">
                            <label>Current Medications:</label>
                            <span><?php echo nl2br($patient['current_medications']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="profile-footer">
            <a href="add-medical-record.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Add Medical Record
            </a>
            <a href="add-prescription.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                <i class="fas fa-prescription"></i> Write Prescription
            </a>
            <a href="add-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                <i class="fas fa-chart-line"></i> Track Progress
            </a>
        </div>
    </div>

    <!-- Tabs -->
    <div class="tabs-section">
        <ul class="nav nav-tabs" id="patientTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="appointments-tab" data-bs-toggle="tab" data-bs-target="#appointments" type="button" role="tab">
                    <i class="fas fa-calendar-check"></i> Appointments
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="records-tab" data-bs-toggle="tab" data-bs-target="#records" type="button" role="tab">
                    <i class="fas fa-notes-medical"></i> Medical Records
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="prescriptions-tab" data-bs-toggle="tab" data-bs-target="#prescriptions" type="button" role="tab">
                    <i class="fas fa-prescription"></i> Prescriptions
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="progress-tab" data-bs-toggle="tab" data-bs-target="#progress" type="button" role="tab">
                    <i class="fas fa-chart-line"></i> Progress
                </button>
            </li>
        </ul>

        <div class="tab-content" id="patientTabsContent">
            <!-- Appointments Tab -->
            <div class="tab-pane fade show active" id="appointments" role="tabpanel">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Symptoms</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($appointments_result && mysqli_num_rows($appointments_result) > 0): ?>
                                <?php while($apt = mysqli_fetch_assoc($appointments_result)): ?>
                                    <tr class="<?php echo $apt['period']; ?>">
                                        <td><?php echo date('d M Y', strtotime($apt['appointment_date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($apt['appointment_time'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $apt['status'] == 'completed' ? 'success' : 
                                                    ($apt['status'] == 'confirmed' ? 'info' : 
                                                    ($apt['status'] == 'pending' ? 'warning' : 'danger')); 
                                            ?>">
                                                <?php echo ucfirst($apt['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo substr($apt['symptoms'] ?? '', 0, 50); ?></td>
                                        <td>
                                            <a href="view-appointment.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No appointments found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Medical Records Tab -->
            <div class="tab-pane fade" id="records" role="tabpanel">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Diagnosis</th>
                                <th>Treatment</th>
                                <th>Follow Up</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($records_result && mysqli_num_rows($records_result) > 0): ?>
                                <?php while($record = mysqli_fetch_assoc($records_result)): ?>
                                    <tr>
                                        <td><?php echo date('d M Y', strtotime($record['record_date'])); ?></td>
                                        <td><?php echo substr($record['diagnosis'] ?? '', 0, 30); ?></td>
                                        <td><?php echo substr($record['treatment'] ?? '', 0, 30); ?></td>
                                        <td><?php echo $record['follow_up_date'] ? date('d M Y', strtotime($record['follow_up_date'])) : '-'; ?></td>
                                        <td>
                                            <a href="view-medical-record.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No medical records found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <a href="patient-medical-history.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                        <i class="fas fa-notes-medical"></i> View Full History
                    </a>
                </div>
            </div>

            <!-- Prescriptions Tab -->
            <div class="tab-pane fade" id="prescriptions" role="tabpanel">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Diagnosis</th>
                                <th>Valid Until</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($prescriptions_result && mysqli_num_rows($prescriptions_result) > 0): ?>
                                <?php while($presc = mysqli_fetch_assoc($prescriptions_result)): ?>
                                    <tr>
                                        <td><?php echo date('d M Y', strtotime($presc['prescribed_date'])); ?></td>
                                        <td><?php echo substr($presc['diagnosis'] ?? '', 0, 30); ?></td>
                                        <td><?php echo $presc['valid_until'] ? date('d M Y', strtotime($presc['valid_until'])) : '-'; ?></td>
                                        <td>
                                            <a href="view-prescription.php?id=<?php echo $presc['id']; ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No prescriptions found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Progress Tab -->
            <div class="tab-pane fade" id="progress" role="tabpanel">
                <div class="text-center p-4">
                    <a href="patient-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-chart-line"></i> View Patient Progress Charts
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.patient-details-page {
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

/* Patient Profile Card */
.patient-profile-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 25px;
}

.profile-header {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    color: white;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 25px;
}

.profile-avatar {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: bold;
}

.profile-title {
    flex: 1;
}

.profile-title h2 {
    margin: 0 0 5px 0;
    font-size: 1.8rem;
    font-weight: 600;
}

.profile-title p {
    margin: 0;
    opacity: 0.9;
}

.profile-title p i {
    margin-right: 8px;
}

.profile-body {
    padding: 30px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.info-item i {
    width: 24px;
    color: #0d6efd;
    font-size: 1.2rem;
}

.info-item div {
    flex: 1;
}

.info-item label {
    display: block;
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.info-item span {
    font-size: 0.95rem;
    color: #212529;
    font-weight: 500;
}

.emergency-info,
.medical-info {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    margin-top: 20px;
}

.emergency-info h6,
.medical-info h6 {
    margin: 0 0 15px 0;
    color: #495057;
    font-size: 1rem;
}

.profile-footer {
    padding: 20px 30px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 15px;
}

/* Tabs Section */
.tabs-section {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    padding: 20px;
}

.nav-tabs {
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 20px;
}

.nav-tabs .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 500;
    padding: 12px 20px;
}

.nav-tabs .nav-link i {
    margin-right: 8px;
}

.nav-tabs .nav-link.active {
    color: #0d6efd;
    background: none;
    border-bottom: 2px solid #0d6efd;
}

.table {
    width: 100%;
}

.table th {
    background: #f8f9fa;
    padding: 12px 15px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #495057;
}

.table td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
}

/* Row highlighting */
tr.today { background-color: #fff3cd; }
tr.upcoming { background-color: #d1e7dd; }
tr.past { background-color: #f8f9fa; }

/* Responsive */
@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .profile-footer {
        flex-direction: column;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>