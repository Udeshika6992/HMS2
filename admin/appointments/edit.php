<?php
$page_title = 'Edit Appointment';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get appointment details
$sql = "SELECT a.*, 
               doc.full_name as doctor_name,
               pat.full_name as patient_name
        FROM appointments a 
        JOIN users doc ON a.doctor_id = doc.id 
        JOIN users pat ON a.patient_id = pat.id 
        WHERE a.id = $appointment_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('index.php');
}

$appointment = mysqli_fetch_assoc($result);

// Get doctors for dropdown
$doctors_sql = "SELECT u.id, u.full_name, d.specialization 
                FROM users u 
                JOIN doctors d ON u.id = d.user_id 
                WHERE u.role = 'doctor' AND u.is_active = 1 
                ORDER BY u.full_name";
$doctors_result = mysqli_query($conn, $doctors_sql);

// Get patients for dropdown
$patients_sql = "SELECT id, full_name FROM users WHERE role = 'patient' AND is_active = 1 ORDER BY full_name";
$patients_result = mysqli_query($conn, $patients_sql);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $appointment_date = sanitize($_POST['appointment_date']);
    $appointment_time = sanitize($_POST['appointment_time']);
    $status = sanitize($_POST['status']);
    $symptoms = sanitize($_POST['symptoms']);
    $notes = sanitize($_POST['notes']);
    
    if (empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "UPDATE appointments SET 
                patient_id = $patient_id,
                doctor_id = $doctor_id,
                appointment_date = '$appointment_date',
                appointment_time = '$appointment_time',
                status = '$status',
                symptoms = " . ($symptoms ? "'$symptoms'" : "NULL") . ",
                notes = " . ($notes ? "'$notes'" : "NULL") . "
                WHERE id = $appointment_id";
        
        if (mysqli_query($conn, $sql)) {
            logActivity($_SESSION['user_id'], "Updated appointment #$appointment_id");
            $_SESSION['success'] = 'Appointment updated successfully';
            redirect('view.php?id=' . $appointment_id);
        } else {
            $error = 'Failed to update appointment: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit Appointment #<?php echo $appointment_id; ?></h1>
                <a href="view.php?id=<?php echo $appointment_id; ?>" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Patient</label>
                                <select class="form-select" name="patient_id" required>
                                    <option value="">Select Patient</option>
                                    <?php while($pat = mysqli_fetch_assoc($patients_result)): ?>
                                        <option value="<?php echo $pat['id']; ?>" <?php echo $appointment['patient_id'] == $pat['id'] ? 'selected' : ''; ?>>
                                            <?php echo $pat['full_name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Doctor</label>
                                <select class="form-select" name="doctor_id" required>
                                    <option value="">Select Doctor</option>
                                    <?php while($doc = mysqli_fetch_assoc($doctors_result)): ?>
                                        <option value="<?php echo $doc['id']; ?>" <?php echo $appointment['doctor_id'] == $doc['id'] ? 'selected' : ''; ?>>
                                            <?php echo $doc['full_name']; ?> (<?php echo $doc['specialization']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Appointment Date</label>
                                <input type="date" class="form-control" name="appointment_date" value="<?php echo $appointment['appointment_date']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Appointment Time</label>
                                <input type="time" class="form-control" name="appointment_time" value="<?php echo $appointment['appointment_time']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label required-field">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="pending" <?php echo $appointment['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $appointment['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $appointment['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $appointment['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Symptoms / Reason for Visit</label>
                            <textarea class="form-control" name="symptoms" rows="3"><?php echo $appointment['symptoms'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Additional Notes</label>
                            <textarea class="form-control" name="notes" rows="3"><?php echo $appointment['notes'] ?? ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Appointment
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>