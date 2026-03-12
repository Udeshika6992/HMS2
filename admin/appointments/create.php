<?php
$page_title = 'Create Appointment';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$error = '';
$success = '';

// Get patients for dropdown
$patients_sql = "SELECT id, full_name, email, phone FROM users WHERE role = 'patient' AND is_active = 1 ORDER BY full_name";
$patients_result = mysqli_query($conn, $patients_sql);

// Get doctors for dropdown
$doctors_sql = "SELECT u.id, u.full_name, d.specialization 
                FROM users u 
                JOIN doctors d ON u.id = d.user_id 
                WHERE u.role = 'doctor' AND u.is_active = 1 
                ORDER BY u.full_name";
$doctors_result = mysqli_query($conn, $doctors_sql);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $appointment_date = sanitize($_POST['appointment_date']);
    $appointment_time = sanitize($_POST['appointment_time']);
    $status = sanitize($_POST['status']);
    $symptoms = sanitize($_POST['symptoms']);
    $notes = sanitize($_POST['notes']);
    
    // Validation
    if (empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time) || empty($status)) {
        $error = 'Please fill in all required fields';
    } elseif (strtotime($appointment_date) < strtotime(date('Y-m-d'))) {
        $error = 'Appointment date cannot be in the past';
    } else {
        // Check if doctor is available at that time
        $check_sql = "SELECT * FROM appointments 
                      WHERE doctor_id = $doctor_id 
                      AND appointment_date = '$appointment_date' 
                      AND appointment_time = '$appointment_time'
                      AND status IN ('pending', 'confirmed')";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'This time slot is already booked. Please choose another time.';
        } else {
            // Check doctor's availability settings
            $doctor_avail_sql = "SELECT available_days, available_time_start, available_time_end FROM doctors WHERE user_id = $doctor_id";
            $doctor_avail_result = mysqli_query($conn, $doctor_avail_sql);
            $doctor_avail = mysqli_fetch_assoc($doctor_avail_result);
            
            if ($doctor_avail) {
                $day_of_week = date('D', strtotime($appointment_date));
                $available_days = explode(',', $doctor_avail['available_days'] ?? '');
                
                if (!in_array($day_of_week, $available_days)) {
                    $error = 'Doctor is not available on this day.';
                } elseif ($appointment_time < $doctor_avail['available_time_start'] || $appointment_time > $doctor_avail['available_time_end']) {
                    $error = 'Doctor is not available at this time. Available hours: ' . 
                             formatTime($doctor_avail['available_time_start']) . ' - ' . 
                             formatTime($doctor_avail['available_time_end']);
                }
            }
            
            if (empty($error)) {
                // Insert appointment
                $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, symptoms, notes, created_at) 
                        VALUES ($patient_id, $doctor_id, '$appointment_date', '$appointment_time', '$status', 
                        " . ($symptoms ? "'$symptoms'" : "NULL") . ", " . ($notes ? "'$notes'" : "NULL") . ", NOW())";
                
                if (mysqli_query($conn, $sql)) {
                    $appointment_id = mysqli_insert_id($conn);
                    
                    // Create notification for patient
                    $patient_name = getUserDetails($patient_id)['full_name'];
                    $doctor_name = getUserDetails($doctor_id)['full_name'];
                    
                    $notify_sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                                   VALUES ($patient_id, 'Appointment Created', 
                                   'Your appointment with Dr. $doctor_name on " . formatDate($appointment_date) . " at " . formatTime($appointment_time) . " has been scheduled.', 
                                   'appointment', NOW())";
                    mysqli_query($conn, $notify_sql);
                    
                    // Create notification for doctor
                    $notify_sql2 = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                                    VALUES ($doctor_id, 'New Appointment', 
                                    'You have a new appointment with $patient_name on " . formatDate($appointment_date) . " at " . formatTime($appointment_time) . ".', 
                                    'appointment', NOW())";
                    mysqli_query($conn, $notify_sql2);
                    
                    logActivity($_SESSION['user_id'], "Created appointment #$appointment_id for patient ID: $patient_id with doctor ID: $doctor_id");
                    $_SESSION['success'] = 'Appointment created successfully';
                    redirect('index.php');
                } else {
                    $error = 'Failed to create appointment: ' . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<style>
.availability-indicator {
    font-size: 0.85rem;
    margin-top: 5px;
}
.available-slot {
    color: #28a745;
}
.unavailable-slot {
    color: #dc3545;
}
.time-slot-selector {
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px;
}
.time-slot {
    display: inline-block;
    margin: 5px;
    padding: 8px 15px;
    border: 1px solid #ddd;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s;
}
.time-slot:hover {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}
.time-slot.selected {
    background-color: #28a745;
    color: white;
    border-color: #28a745;
}
.time-slot.booked {
    background-color: #f8f9fa;
    color: #999;
    border-color: #ddd;
    cursor: not-allowed;
    text-decoration: line-through;
}
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Create New Appointment</h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Appointments
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" id="appointmentForm">
                        <!-- Patient Selection -->
                        <div class="mb-3">
                            <label class="form-label required-field">Select Patient</label>
                            <select class="form-select" name="patient_id" id="patient_id" required>
                                <option value="">Choose patient...</option>
                                <?php while($patient = mysqli_fetch_assoc($patients_result)): ?>
                                    <option value="<?php echo $patient['id']; ?>" 
                                        <?php echo (isset($_POST['patient_id']) && $_POST['patient_id'] == $patient['id']) ? 'selected' : ''; ?>
                                        data-email="<?php echo $patient['email']; ?>"
                                        data-phone="<?php echo $patient['phone']; ?>">
                                        <?php echo $patient['full_name']; ?> (<?php echo $patient['email']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <!-- Patient Quick Info -->
                        <div class="alert alert-info" id="patientInfo" style="display: none;">
                            <strong>Selected Patient:</strong> <span id="patientName"></span><br>
                            <strong>Email:</strong> <span id="patientEmail"></span><br>
                            <strong>Phone:</strong> <span id="patientPhone"></span>
                        </div>
                        
                        <!-- Doctor Selection -->
                        <div class="mb-3">
                            <label class="form-label required-field">Select Doctor</label>
                            <select class="form-select" name="doctor_id" id="doctor_id" required>
                                <option value="">Choose doctor...</option>
                                <?php while($doctor = mysqli_fetch_assoc($doctors_result)): ?>
                                    <option value="<?php echo $doctor['id']; ?>" 
                                        <?php echo (isset($_POST['doctor_id']) && $_POST['doctor_id'] == $doctor['id']) ? 'selected' : ''; ?>>
                                        <?php echo $doctor['full_name']; ?> (<?php echo $doctor['specialization']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <!-- Doctor Availability Info -->
                        <div class="alert alert-warning" id="doctorAvailability" style="display: none;">
                            <strong>Doctor's Availability:</strong> 
                            <span id="availableDays"></span><br>
                            <strong>Available Hours:</strong> 
                            <span id="availableHours"></span>
                        </div>
                        
                        <!-- Date Selection -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Appointment Date</label>
                                <input type="date" class="form-control" name="appointment_date" id="appointment_date" 
                                       value="<?php echo $_POST['appointment_date'] ?? ''; ?>" 
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Appointment Time</label>
                                <input type="time" class="form-control" name="appointment_time" id="appointment_time" 
                                       value="<?php echo $_POST['appointment_time'] ?? ''; ?>" required>
                                <div id="timeSlotsContainer" class="mt-2"></div>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div class="mb-3">
                            <label class="form-label required-field">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="pending" <?php echo (isset($_POST['status']) && $_POST['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo (isset($_POST['status']) && $_POST['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                            </select>
                        </div>
                        
                        <!-- Symptoms -->
                        <div class="mb-3">
                            <label class="form-label">Symptoms / Reason for Visit</label>
                            <textarea class="form-control" name="symptoms" rows="3"><?php echo $_POST['symptoms'] ?? ''; ?></textarea>
                        </div>
                        
                        <!-- Additional Notes -->
                        <div class="mb-3">
                            <label class="form-label">Additional Notes</label>
                            <textarea class="form-control" name="notes" rows="3"><?php echo $_POST['notes'] ?? ''; ?></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i> Create Appointment
                        </button>
                        
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Patient info display
document.getElementById('patient_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const infoDiv = document.getElementById('patientInfo');
    
    if (this.value) {
        document.getElementById('patientName').textContent = selected.textContent.split(' (')[0];
        document.getElementById('patientEmail').textContent = selected.dataset.email || 'N/A';
        document.getElementById('patientPhone').textContent = selected.dataset.phone || 'N/A';
        infoDiv.style.display = 'block';
    } else {
        infoDiv.style.display = 'none';
    }
});

// Doctor availability check
document.getElementById('doctor_id').addEventListener('change', function() {
    const doctorId = this.value;
    const availabilityDiv = document.getElementById('doctorAvailability');
    
    if (doctorId) {
        // Fetch doctor availability via AJAX
        fetch(`../../api/get-doctor-availability.php?doctor_id=${doctorId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('availableDays').textContent = data.days || 'Not set';
                    document.getElementById('availableHours').textContent = data.hours || 'Not set';
                    availabilityDiv.style.display = 'block';
                } else {
                    availabilityDiv.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                availabilityDiv.style.display = 'none';
            });
    } else {
        availabilityDiv.style.display = 'none';
    }
});

// Check time slots when date changes
document.getElementById('appointment_date').addEventListener('change', function() {
    const doctorId = document.getElementById('doctor_id').value;
    const date = this.value;
    const timeInput = document.getElementById('appointment_time');
    const slotsContainer = document.getElementById('timeSlotsContainer');
    
    if (doctorId && date) {
        // Fetch available time slots
        fetch(`../../api/get-available-slots.php?doctor_id=${doctorId}&date=${date}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.slots.length > 0) {
                    let html = '<div class="time-slot-selector"><small class="text-muted">Click on available time slot:</small><br>';
                    data.slots.forEach(slot => {
                        const slotClass = slot.booked ? 'time-slot booked' : 'time-slot';
                        const disabled = slot.booked ? 'disabled' : '';
                        html += `<span class="${slotClass}" data-time="${slot.time}" ${disabled}>${slot.display}</span>`;
                    });
                    html += '</div>';
                    slotsContainer.innerHTML = html;
                    
                    // Add click handlers to time slots
                    document.querySelectorAll('.time-slot:not(.booked)').forEach(slot => {
                        slot.addEventListener('click', function() {
                            document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                            this.classList.add('selected');
                            timeInput.value = this.dataset.time;
                        });
                    });
                } else {
                    slotsContainer.innerHTML = '<div class="alert alert-warning">No available time slots for this date.</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                slotsContainer.innerHTML = '<div class="alert alert-danger">Error loading time slots.</div>';
            });
    } else {
        slotsContainer.innerHTML = '';
    }
});

// Form validation
document.getElementById('appointmentForm').addEventListener('submit', function(e) {
    const patientId = document.getElementById('patient_id').value;
    const doctorId = document.getElementById('doctor_id').value;
    const date = document.getElementById('appointment_date').value;
    const time = document.getElementById('appointment_time').value;
    
    if (!patientId || !doctorId || !date || !time) {
        e.preventDefault();
        alert('Please fill in all required fields');
    }
});
</script>

<?php include '../../includes/footer.php'; ?>