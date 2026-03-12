<?php
$page_title = 'Edit Medical Record';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$record_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get record details
$sql = "SELECT mr.*, u.full_name as patient_name
        FROM medical_records mr
        JOIN users u ON mr.patient_id = u.id
        WHERE mr.id = $record_id AND mr.doctor_id = $doctor_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Medical record not found';
    redirect('my-patients.php');
}

$record = mysqli_fetch_assoc($result);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $record_date = sanitize($_POST['record_date']);
    $diagnosis = sanitize($_POST['diagnosis']);
    $treatment = sanitize($_POST['treatment']);
    $follow_up_date = !empty($_POST['follow_up_date']) ? sanitize($_POST['follow_up_date']) : 'NULL';
    $notes = sanitize($_POST['notes']);
    
    if (empty($record_date) || empty($diagnosis)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "UPDATE medical_records SET 
                record_date = '$record_date',
                diagnosis = '$diagnosis',
                treatment = '$treatment',
                follow_up_date = " . ($follow_up_date != 'NULL' ? "'$follow_up_date'" : "NULL") . ",
                notes = '$notes'
                WHERE id = $record_id";
        
        if (mysqli_query($conn, $sql)) {
            logActivity($doctor_id, "Updated medical record #$record_id for patient: " . $record['patient_name']);
            $_SESSION['success'] = 'Medical record updated successfully';
            redirect('view-medical-record.php?id=' . $record_id);
        } else {
            $error = 'Failed to update medical record: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="edit-record-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-edit"></i>
            Edit Medical Record
        </h1>
        <div class="header-actions">
            <a href="view-medical-record.php?id=<?php echo $record_id; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Record
            </a>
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
                       value="<?php echo $record['record_date']; ?>" required>
            </div>

            <div class="form-group">
                <label for="diagnosis" class="required">Diagnosis</label>
                <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" required><?php echo htmlspecialchars($record['diagnosis']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="treatment">Treatment</label>
                <textarea class="form-control" id="treatment" name="treatment" rows="3"><?php echo htmlspecialchars($record['treatment']); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="follow_up_date">Follow-up Date</label>
                        <input type="date" class="form-control" id="follow_up_date" name="follow_up_date" 
                               value="<?php echo $record['follow_up_date']; ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($record['notes']); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Record
                </button>
                <a href="view-medical-record.php?id=<?php echo $record_id; ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.edit-record-page {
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

/* Form Card */
.form-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 30px;
    max-width: 800px;
    margin: 0 auto;
}

.record-form {
    width: 100%;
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