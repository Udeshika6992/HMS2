<?php
$page_title = 'Reschedule Appointment';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get original appointment details
$sql = "SELECT a.*, u.full_name as doctor_name, d.specialization
        FROM appointments a
        JOIN users u ON a.doctor_id = u.id
        LEFT JOIN doctors d ON u.id = d.user_id
        WHERE a.id = $appointment_id AND a.patient_id = $patient_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('my-appointments.php');
}

$appointment = mysqli_fetch_assoc($result);

// Check if appointment can be rescheduled (at least 2 hours before)
$appointment_time = strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time']);
if ($appointment_time - time() < 7200) {
    $_SESSION['error'] = 'Appointments can only be rescheduled at least 2 hours before the scheduled time';
    redirect('my-appointments.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_date = sanitize($_POST['appointment_date']);
    $new_time = sanitize($_POST['appointment_time']);
    
    if (empty($new_date) || empty($new_time)) {
        $error = 'Please select new date and time';
    } else {
        // Check if slot is available
        $check_sql = "SELECT id FROM appointments 
                      WHERE doctor_id = {$appointment['doctor_id']} 
                      AND appointment_date = '$new_date' 
                      AND appointment_time = '$new_time'
                      AND status != 'cancelled'
                      AND id != $appointment_id";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'This time slot is already booked. Please select another time.';
        } else {
            $update_sql = "UPDATE appointments SET 
                          appointment_date = '$new_date',
                          appointment_time = '$new_time',
                          status = 'pending'
                          WHERE id = $appointment_id";
            
            if (mysqli_query($conn, $update_sql)) {
                // Notify doctor
                $title = "Appointment Rescheduled";
                $message = "Appointment has been rescheduled to " . date('d M Y', strtotime($new_date)) . " at " . date('h:i A', strtotime($new_time));
                $notif_sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                              VALUES ({$appointment['doctor_id']}, '$title', '$message', 'appointment', NOW())";
                mysqli_query($conn, $notif_sql);
                
                logActivity($patient_id, "Rescheduled appointment #$appointment_id");
                $_SESSION['success'] = 'Appointment rescheduled successfully';
                redirect('my-appointments.php');
            } else {
                $error = 'Failed to reschedule appointment';
            }
        }
    }
}
?>
<?php include '../includes/patient-header.php'; ?>

<div class="reschedule-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-calendar-alt"></i>
            Reschedule Appointment
        </h1>
        <div class="header-actions">
            <a href="view-appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Appointment
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Current Appointment Info -->
            <div class="current-appointment-card">
                <h5><i class="fas fa-info-circle"></i> Current Appointment Details</h5>
                <div class="current-details">
                    <div class="detail">
                        <span class="label">Doctor:</span>
                        <span class="value">Dr. <?php echo $appointment['doctor_name']; ?> (<?php echo $appointment['specialization']; ?>)</span>
                    </div>
                    <div class="detail">
                        <span class="label">Current Date:</span>
                        <span class="value"><?php echo date('l, d F Y', strtotime($appointment['appointment_date'])); ?></span>
                    </div>
                    <div class="detail">
                        <span class="label">Current Time:</span>
                        <span class="value"><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Reschedule Form -->
            <div class="reschedule-card">
                <h5><i class="fas fa-calendar-plus"></i> Select New Date & Time</h5>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="appointment_date">New Date</label>
                                <input type="date" class="form-control" id="appointment_date" name="appointment_date" 
                                       min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="appointment_time">New Time</label>
                                <select class="form-control" id="appointment_time" name="appointment_time" required disabled>
                                    <option value="">Select date first</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i> Confirm Reschedule
                        </button>
                        <a href="view-appointment.php?id=<?php echo $appointment_id; ?>" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="info-sidebar">
                <h5><i class="fas fa-clock"></i> Available Slots</h5>
                <p class="text-muted">Select a date to see available time slots</p>
                
                <div class="reschedule-policy">
                    <h6>Reschedule Policy</h6>
                    <ul>
                        <li><i class="fas fa-check-circle text-success"></i> Free reschedule</li>
                        <li><i class="fas fa-clock"></i> 30-minute slots available</li>
                        <li><i class="fas fa-calendar-alt"></i> Book up to 30 days in advance</li>
                        <li><i class="fas fa-ban text-danger"></i> Cannot reschedule within 2 hours</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.reschedule-page {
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

/* Current Appointment Card */
.current-appointment-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    border-left: 4px solid #10b981;
}

.current-appointment-card h5 {
    margin: 0 0 20px 0;
    font-size: 1rem;
    color: #1f2937;
}

.current-appointment-card h5 i {
    color: #10b981;
    margin-right: 8px;
}

.current-details {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
}

.detail {
    display: flex;
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e9ecef;
}

.detail:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.detail .label {
    width: 120px;
    color: #6c757d;
    font-size: 0.9rem;
}

.detail .value {
    flex: 1;
    color: #1f2937;
    font-weight: 500;
}

/* Reschedule Card */
.reschedule-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.reschedule-card h5 {
    margin: 0 0 20px 0;
    font-size: 1rem;
    color: #1f2937;
}

.reschedule-card h5 i {
    color: #10b981;
    margin-right: 8px;
}

/* Form Elements */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #4b5563;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

.btn-primary {
    background: #10b981;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
}

.btn-primary:hover {
    background: #059669;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

/* Info Sidebar */
.info-sidebar {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.info-sidebar h5 {
    margin: 0 0 15px 0;
    font-size: 1rem;
    color: #1f2937;
}

.info-sidebar h5 i {
    color: #10b981;
    margin-right: 8px;
}

.reschedule-policy {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.reschedule-policy h6 {
    margin: 0 0 12px 0;
    color: #1f2937;
    font-size: 0.9rem;
}

.reschedule-policy ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.reschedule-policy li {
    padding: 8px 0;
    color: #4b5563;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    border-bottom: 1px dashed #e9ecef;
}

.reschedule-policy li:last-child {
    border-bottom: none;
}

/* Alert */
.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

/* Responsive */
@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
    }
    
    .btn-primary, .btn-secondary {
        width: 100%;
        text-align: center;
    }
}
</style>

<script>
// Load available time slots when date changes
document.getElementById('appointment_date').addEventListener('change', function() {
    const date = this.value;
    const timeSelect = document.getElementById('appointment_time');
    
    timeSelect.innerHTML = '<option value="">Loading...</option>';
    timeSelect.disabled = true;
    
    // Simulate loading - replace with actual AJAX call to get available slots
    setTimeout(() => {
        timeSelect.innerHTML = `
            <option value="">Select time</option>
            <option value="09:00:00">09:00 AM</option>
            <option value="09:30:00">09:30 AM</option>
            <option value="10:00:00">10:00 AM</option>
            <option value="10:30:00">10:30 AM</option>
            <option value="11:00:00">11:00 AM</option>
            <option value="11:30:00">11:30 AM</option>
            <option value="14:00:00">02:00 PM</option>
            <option value="14:30:00">02:30 PM</option>
            <option value="15:00:00">03:00 PM</option>
            <option value="15:30:00">03:30 PM</option>
        `;
        timeSelect.disabled = false;
    }, 500);
});
</script>

<?php include '../includes/patient-footer.php'; ?>