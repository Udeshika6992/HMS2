<?php
$page_title = 'Add Medical Record';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
$appointment_id = isset($_GET['appointment_id']) ? (int)$_GET['appointment_id'] : 0;

// Verify patient
$patient_sql = "SELECT u.* FROM users u 
                WHERE u.id = $patient_id AND u.role = 'patient'";
$patient_result = mysqli_query($conn, $patient_sql);

if (!$patient_result || mysqli_num_rows($patient_result) == 0) {
    $_SESSION['error'] = 'Patient not found';
    redirect('my-patients.php');
}

$patient = mysqli_fetch_assoc($patient_result);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $record_date = sanitize($_POST['record_date']);
    $diagnosis = sanitize($_POST['diagnosis']);
    $treatment = sanitize($_POST['treatment']);
    $follow_up_date = !empty($_POST['follow_up_date']) ? sanitize($_POST['follow_up_date']) : 'NULL';
    $notes = sanitize($_POST['notes']);
    
    if (empty($record_date) || empty($diagnosis)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "INSERT INTO medical_records (patient_id, doctor_id, record_date, diagnosis, treatment, follow_up_date, notes, created_at) 
                VALUES ($patient_id, $doctor_id, '$record_date', '$diagnosis', '$treatment', " . 
                ($follow_up_date != 'NULL' ? "'$follow_up_date'" : "NULL") . ", '$notes', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $record_id = mysqli_insert_id($conn);
            
            // Update appointment if provided
            if ($appointment_id) {
                $update_sql = "UPDATE appointments SET status = 'completed' WHERE id = $appointment_id";
                mysqli_query($conn, $update_sql);
            }
            
            // Create notification for patient
            $title = "New Medical Record";
            $message = "Dr. " . $_SESSION['user_name'] . " has added a new medical record for you.";
            $notif_sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                          VALUES ($patient_id, '$title', '$message', 'medical', NOW())";
            mysqli_query($conn, $notif_sql);
            
            logActivity($doctor_id, "Added medical record for patient: " . $patient['full_name']);
            
            $_SESSION['success'] = 'Medical record added successfully';
            redirect('view-medical-record.php?id=' . $record_id);
        } else {
            $error = 'Failed to add medical record: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="add-record-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-notes-medical"></i>
            Add Medical Record
        </h1>
        <div class="header-actions">
            <a href="patient-medical-history.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to History
            </a>
        </div>
    </div>

    <!-- Patient Info Bar -->
    <div class="patient-info-bar">
        <div class="patient-avatar">
            <?php echo strtoupper(substr($patient['full_name'], 0, 1)); ?>
        </div>
        <div class="patient-details">
            <h3><?php echo $patient['full_name']; ?></h3>
            <p><i class="fas fa-envelope"></i> <?php echo $patient['email']; ?></p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="record-form">
            <div class="form-group">
                <label for="record_date" class="required">Record Date</label>
                <input type="date" class="form-control" id="record_date" name="record_date" 
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label for="diagnosis" class="required">Diagnosis</label>
                <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" required></textarea>
                <small class="text-muted">Enter the diagnosis or medical condition</small>
            </div>

            <div class="form-group">
                <label for="treatment">Treatment</label>
                <textarea class="form-control" id="treatment" name="treatment" rows="3"></textarea>
                <small class="text-muted">Describe the treatment plan or procedures</small>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="follow_up_date">Follow-up Date</label>
                        <input type="date" class="form-control" id="follow_up_date" name="follow_up_date">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Record
                </button>
                <a href="patient-medical-history.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.add-record-page {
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

/* Patient Info Bar */
.patient-info-bar {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    color: white;
}

.patient-avatar {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    font-weight: bold;
}

.patient-details h3 {
    margin: 0 0 5px 0;
    font-size: 1.2rem;
}

.patient-details p {
    margin: 0;
    opacity: 0.9;
}

.patient-details p i {
    margin-right: 8px;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 30px;
}

.record-form {
    max-width: 800px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #495057;
}

.form-group label.required::after {
    content: ' *';
    color: #dc3545;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s;
    font-size: 0.95rem;
}

.form-control:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 0 3px rgba(13,110,253,0.1);
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.btn-primary {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    text-decoration: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger {
    background: #f8d7da;
    color: #842029;
    border-left: 4px solid #dc3545;
}

/* Responsive */
@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
    }
    
    .btn-primary,
    .btn-secondary {
        width: 100%;
        text-align: center;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>