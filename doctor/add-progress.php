<?php
$page_title = 'Add Progress Reading';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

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
    $recorded_date = sanitize($_POST['recorded_date']);
    $bp_systolic = !empty($_POST['bp_systolic']) ? (int)$_POST['bp_systolic'] : 'NULL';
    $bp_diastolic = !empty($_POST['bp_diastolic']) ? (int)$_POST['bp_diastolic'] : 'NULL';
    $heart_rate = !empty($_POST['heart_rate']) ? (int)$_POST['heart_rate'] : 'NULL';
    $weight = !empty($_POST['weight']) ? (float)$_POST['weight'] : 'NULL';
    $temperature = !empty($_POST['temperature']) ? (float)$_POST['temperature'] : 'NULL';
    $blood_sugar = !empty($_POST['blood_sugar']) ? (int)$_POST['blood_sugar'] : 'NULL';
    $notes = sanitize($_POST['notes']);
    
    if (empty($recorded_date)) {
        $error = 'Please select a date';
    } else {
        $sql = "INSERT INTO patient_progress (patient_id, recorded_date, blood_pressure_systolic, blood_pressure_diastolic, 
                heart_rate, weight, temperature, blood_sugar, notes, recorded_by, created_at) 
                VALUES ($patient_id, '$recorded_date', $bp_systolic, $bp_diastolic, $heart_rate, $weight, 
                $temperature, $blood_sugar, '$notes', $doctor_id, NOW())";
        
        if (mysqli_query($conn, $sql)) {
            logActivity($doctor_id, "Added progress reading for patient: " . $patient['full_name']);
            $_SESSION['success'] = 'Progress reading added successfully';
            redirect('patient-progress.php?patient_id=' . $patient_id);
        } else {
            $error = 'Failed to add reading: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="add-progress-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-plus-circle"></i>
            Add Progress Reading
        </h1>
        <div class="header-actions">
            <a href="patient-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Progress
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

        <form method="POST" action="" class="progress-form">
            <div class="form-group">
                <label for="recorded_date" class="required">Reading Date</label>
                <input type="date" class="form-control" id="recorded_date" name="recorded_date" 
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="section-title">
                <h6>Vital Signs</h6>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="bp_systolic">Blood Pressure (Systolic)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="bp_systolic" name="bp_systolic" 
                                   placeholder="120" min="70" max="250">
                            <span class="input-group-text">mmHg</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="bp_diastolic">Blood Pressure (Diastolic)</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="bp_diastolic" name="bp_diastolic" 
                                   placeholder="80" min="40" max="150">
                            <span class="input-group-text">mmHg</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="heart_rate">Heart Rate</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="heart_rate" name="heart_rate" 
                                   placeholder="72" min="40" max="200">
                            <span class="input-group-text">bpm</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="blood_sugar">Blood Sugar</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="blood_sugar" name="blood_sugar" 
                                   placeholder="100" min="50" max="500">
                            <span class="input-group-text">mg/dL</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="weight">Weight</label>
                        <div class="input-group">
                            <input type="number" step="0.1" class="form-control" id="weight" name="weight" 
                                   placeholder="70.5" min="20" max="300">
                            <span class="input-group-text">kg</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="temperature">Temperature</label>
                        <div class="input-group">
                            <input type="number" step="0.1" class="form-control" id="temperature" name="temperature" 
                                   placeholder="98.6" min="95" max="108">
                            <span class="input-group-text">°F</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-title mt-3">
                <h6>Additional Notes</h6>
            </div>

            <div class="form-group">
                <textarea class="form-control" id="notes" name="notes" rows="3" 
                          placeholder="Any additional observations or notes..."></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Reading
                </button>
                <a href="patient-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.add-progress-page {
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

/* Form Card */
.form-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 30px;
    max-width: 800px;
    margin: 0 auto;
}

.section-title {
    margin: 20px 0 15px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #e9ecef;
}

.section-title h6 {
    margin: 0;
    color: #0d6efd;
    font-weight: 600;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #495057;
    font-size: 0.9rem;
}

.form-group label.required::after {
    content: ' *';
    color: #dc3545;
}

.input-group {
    display: flex;
    align-items: center;
}

.input-group .form-control {
    flex: 1;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.input-group-text {
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-left: none;
    padding: 0 15px;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    color: #6c757d;
    font-size: 0.9rem;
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