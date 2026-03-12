<?php
$page_title = 'Set Availability';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get current availability
$sql = "SELECT * FROM doctors WHERE user_id = $doctor_id";
$result = mysqli_query($conn, $sql);
$doctor = mysqli_fetch_assoc($result);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $available_days = isset($_POST['available_days']) ? implode(',', $_POST['available_days']) : '';
    $available_time_start = sanitize($_POST['available_time_start']);
    $available_time_end = sanitize($_POST['available_time_end']);
    
    if (empty($available_days)) {
        $error = 'Please select at least one day';
    } elseif (empty($available_time_start) || empty($available_time_end)) {
        $error = 'Please set your available time range';
    } elseif ($available_time_start >= $available_time_end) {
        $error = 'End time must be after start time';
    } else {
        $update_sql = "UPDATE doctors SET 
                       available_days = '$available_days',
                       available_time_start = '$available_time_start',
                       available_time_end = '$available_time_end'
                       WHERE user_id = $doctor_id";
        
        if (mysqli_query($conn, $update_sql)) {
            logActivity($doctor_id, "Updated availability schedule");
            $_SESSION['success'] = 'Availability updated successfully';
            redirect('schedule.php');
        } else {
            $error = 'Failed to update availability: ' . mysqli_error($conn);
        }
    }
}

// Days of week
$days_of_week = [
    'Mon' => 'Monday',
    'Tue' => 'Tuesday',
    'Wed' => 'Wednesday',
    'Thu' => 'Thursday',
    'Fri' => 'Friday',
    'Sat' => 'Saturday',
    'Sun' => 'Sunday'
];

$current_days = $doctor['available_days'] ? explode(',', $doctor['available_days']) : [];
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="set-availability-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-clock"></i>
            Set Your Availability
        </h1>
        <div class="header-actions">
            <a href="schedule.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Schedule
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="availability-form">
            <div class="form-group">
                <label class="required">Available Days</label>
                <div class="days-grid">
                    <?php foreach ($days_of_week as $code => $name): ?>
                        <div class="day-checkbox">
                            <input type="checkbox" name="available_days[]" 
                                   id="day_<?php echo $code; ?>" 
                                   value="<?php echo $code; ?>"
                                   <?php echo in_array($code, $current_days) ? 'checked' : ''; ?>>
                            <label for="day_<?php echo $code; ?>">
                                <span class="day-code"><?php echo $code; ?></span>
                                <span class="day-name"><?php echo $name; ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="available_time_start" class="required">Start Time</label>
                        <input type="time" class="form-control" id="available_time_start" 
                               name="available_time_start" 
                               value="<?php echo $doctor['available_time_start'] ?? '09:00'; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="available_time_end" class="required">End Time</label>
                        <input type="time" class="form-control" id="available_time_end" 
                               name="available_time_end" 
                               value="<?php echo $doctor['available_time_end'] ?? '17:00'; ?>" required>
                    </div>
                </div>
            </div>

            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>Note:</strong> Your availability helps patients book appointments. 
                    Appointments will be scheduled in 30-minute slots during your available hours.
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Availability
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.set-availability-page {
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
    max-width: 700px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 12px;
    font-weight: 600;
    color: #495057;
}

.form-group label.required::after {
    content: ' *';
    color: #dc3545;
}

/* Days Grid */
.days-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.day-checkbox {
    position: relative;
}

.day-checkbox input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.day-checkbox label {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
    margin: 0;
}

.day-checkbox input[type="checkbox"]:checked + label {
    background: #0d6efd;
    border-color: #0d6efd;
    color: white;
}

.day-checkbox input[type="checkbox"]:checked + label .day-code,
.day-checkbox input[type="checkbox"]:checked + label .day-name {
    color: white;
}

.day-code {
    font-size: 1.2rem;
    font-weight: 700;
    color: #0d6efd;
    margin-bottom: 5px;
}

.day-name {
    font-size: 0.8rem;
    color: #6c757d;
}

/* Form Controls */
.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s;
    font-size: 1rem;
}

.form-control:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 0 3px rgba(13,110,253,0.1);
}

/* Info Box */
.info-box {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    background: #e7f1ff;
    border-radius: 12px;
    padding: 20px;
    margin: 25px 0;
}

.info-box i {
    color: #0d6efd;
    font-size: 1.5rem;
}

.info-box strong {
    color: #0d6efd;
}

.info-box div {
    color: #495057;
    line-height: 1.5;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.btn-primary {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 12px 40px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13,110,253,0.3);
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
    .days-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .form-actions {
        justify-content: center;
    }
    
    .btn-primary {
        width: 100%;
    }
}
</style>

<?php include '../includes/doctor-footer.php'; ?>