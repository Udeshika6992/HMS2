<?php
$page_title = 'Book Appointment';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get search parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$specialization = isset($_GET['specialization']) ? sanitize($_GET['specialization']) : '';

// Build doctors query with search
$doctors_sql = "SELECT u.id, u.full_name, u.profile_image,
                       d.specialization, d.qualification, d.experience,
                       d.available_days, d.available_time_start, d.available_time_end
                FROM users u
                JOIN doctors d ON u.id = d.user_id
                WHERE u.role = 'doctor' AND u.is_active = 1";

if ($search) {
    $doctors_sql .= " AND (u.full_name LIKE '%$search%' OR d.specialization LIKE '%$search%')";
}
if ($specialization) {
    $doctors_sql .= " AND d.specialization = '$specialization'";
}

$doctors_sql .= " ORDER BY d.specialization, u.full_name";
$doctors_result = mysqli_query($conn, $doctors_sql);

// Get unique specializations for filter
$spec_sql = "SELECT DISTINCT specialization FROM doctors WHERE specialization IS NOT NULL ORDER BY specialization";
$spec_result = mysqli_query($conn, $spec_sql);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = (int)$_POST['doctor_id'];
    $appointment_date = sanitize($_POST['appointment_date']);
    $appointment_time = sanitize($_POST['appointment_time']);
    $symptoms = sanitize($_POST['symptoms']);
    
    if (empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        $error = 'Please select doctor, date and time';
    } else {
        // Check if doctor is available on this day
        $doctor_check = mysqli_query($conn, "SELECT available_days FROM doctors WHERE user_id = $doctor_id");
        $doctor = mysqli_fetch_assoc($doctor_check);
        $day_of_week = date('D', strtotime($appointment_date)); // Mon, Tue, etc.
        
        $available_days = explode(',', $doctor['available_days']);
        
        if (!in_array($day_of_week, $available_days)) {
            $error = 'Doctor is not available on this day. Please select another date.';
        } else {
            // Check if slot is available
            $check_sql = "SELECT id FROM appointments 
                          WHERE doctor_id = $doctor_id 
                          AND appointment_date = '$appointment_date' 
                          AND appointment_time = '$appointment_time'
                          AND status != 'cancelled'";
            $check_result = mysqli_query($conn, $check_sql);
            
            if (mysqli_num_rows($check_result) > 0) {
                $error = 'This time slot is already booked. Please select another time.';
            } else {
                $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, symptoms, status, created_at) 
                        VALUES ($patient_id, $doctor_id, '$appointment_date', '$appointment_time', '$symptoms', 'pending', NOW())";
                
                if (mysqli_query($conn, $sql)) {
                    $appointment_id = mysqli_insert_id($conn);
                    
                    // Create notification for doctor
                    $title = "New Appointment Request";
                    $message = "A new appointment has been requested for " . date('d M Y', strtotime($appointment_date)) . " at " . date('h:i A', strtotime($appointment_time));
                    $notif_sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                                  VALUES ($doctor_id, '$title', '$message', 'appointment', NOW())";
                    mysqli_query($conn, $notif_sql);
                    
                    logActivity($patient_id, "Booked appointment #$appointment_id");
                    
                    $_SESSION['success'] = 'Appointment booked successfully! Waiting for doctor confirmation.';
                    redirect('my-appointments.php');
                } else {
                    $error = 'Failed to book appointment: ' . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<?php include '../includes/patient-header.php'; ?>

<div class="book-appointment-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-calendar-plus"></i>
            Book Appointment
        </h1>
        <div class="header-actions">
            <a href="my-appointments.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Appointments
            </a>
        </div>
    </div>

    <!-- Doctor Search Section -->
    <div class="search-section">
        <form method="GET" action="" class="search-form">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search by doctor name or specialization..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="filter-box">
                <select name="specialization">
                    <option value="">All Specializations</option>
                    <?php 
                    mysqli_data_seek($spec_result, 0);
                    while($spec = mysqli_fetch_assoc($spec_result)): 
                    ?>
                        <option value="<?php echo $spec['specialization']; ?>" 
                                <?php echo $specialization == $spec['specialization'] ? 'selected' : ''; ?>>
                            <?php echo $spec['specialization']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i> Search
                </button>
                <?php if ($search || $specialization): ?>
                    <a href="book-appointment.php" class="btn-clear">
                        <i class="fas fa-times"></i> Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Booking Form -->
            <div class="booking-card">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                <?php endif; ?>

                <form method="POST" action="" id="bookingForm">
                    <!-- Step 1: Select Doctor -->
                    <div class="form-step active" id="step1">
                        <div class="step-header">
                            <span class="step-number">1</span>
                            <h3>Select Doctor</h3>
                            <?php if ($search || $specialization): ?>
                                <span class="search-badge">
                                    <i class="fas fa-filter"></i> Filtered Results
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="step-body">
                            <?php if ($doctors_result && mysqli_num_rows($doctors_result) > 0): ?>
                                <div class="doctors-grid">
                                    <?php while($doctor = mysqli_fetch_assoc($doctors_result)): ?>
                                        <div class="doctor-card" onclick="selectDoctor(<?php echo $doctor['id']; ?>)">
                                            <input type="radio" name="doctor_id" value="<?php echo $doctor['id']; ?>" id="doctor_<?php echo $doctor['id']; ?>" style="display: none;">
                                            <div class="doctor-avatar">
                                                <?php echo strtoupper(substr($doctor['full_name'], 0, 1)); ?>
                                            </div>
                                            <div class="doctor-info">
                                                <h4><?php echo $doctor['full_name']; ?></h4>
                                                <p class="specialization"><?php echo $doctor['specialization']; ?></p>
                                                <p class="experience"><i class="fas fa-briefcase"></i> <?php echo $doctor['experience']; ?> years</p>
                                                <p class="qualification"><?php echo $doctor['qualification']; ?></p>
                                                <div class="availability-info">
                                                    <i class="fas fa-calendar-alt"></i> 
                                                    Available: <?php echo $doctor['available_days']; ?>
                                                    <br>
                                                    <i class="fas fa-clock"></i> 
                                                    <?php echo date('h:i A', strtotime($doctor['available_time_start'])); ?> - 
                                                    <?php echo date('h:i A', strtotime($doctor['available_time_end'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                                <div class="results-count">
                                    Found <strong><?php echo mysqli_num_rows($doctors_result); ?></strong> doctor(s)
                                </div>
                            <?php else: ?>
                                <div class="no-doctors">
                                    <i class="fas fa-user-md"></i>
                                    <h4>No Doctors Found</h4>
                                    <p>Try adjusting your search filters or check back later.</p>
                                    <a href="book-appointment.php" class="btn btn-primary">Clear Filters</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Step 2: Select Date & Time -->
                    <div class="form-step" id="step2">
                        <div class="step-header">
                            <span class="step-number">2</span>
                            <h3>Select Date & Time</h3>
                        </div>
                        <div class="step-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="appointment_date">
                                            <i class="fas fa-calendar-alt"></i> Appointment Date
                                        </label>
                                        <input type="date" class="form-control" id="appointment_date" name="appointment_date" 
                                               min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                                        <small class="text-muted">Select any date (availability checked at booking)</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="appointment_time">
                                            <i class="fas fa-clock"></i> Appointment Time
                                        </label>
                                        <select class="form-control" id="appointment_time" name="appointment_time" required>
                                            <option value="">Select time</option>
                                            <option value="09:00:00">09:00 AM</option>
                                            <option value="09:30:00">09:30 AM</option>
                                            <option value="10:00:00">10:00 AM</option>
                                            <option value="10:30:00">10:30 AM</option>
                                            <option value="11:00:00">11:00 AM</option>
                                            <option value="11:30:00">11:30 AM</option>
                                            <option value="12:00:00">12:00 PM</option>
                                            <option value="12:30:00">12:30 PM</option>
                                            <option value="14:00:00">02:00 PM</option>
                                            <option value="14:30:00">02:30 PM</option>
                                            <option value="15:00:00">03:00 PM</option>
                                            <option value="15:30:00">03:30 PM</option>
                                            <option value="16:00:00">04:00 PM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                Availability will be checked when you submit. If the slot is taken, you'll be asked to choose another.
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Symptoms & Reason -->
                    <div class="form-step" id="step3">
                        <div class="step-header">
                            <span class="step-number">3</span>
                            <h3>Reason for Visit</h3>
                        </div>
                        <div class="step-body">
                            <div class="form-group">
                                <label for="symptoms">
                                    <i class="fas fa-notes-medical"></i> Symptoms / Reason
                                </label>
                                <textarea class="form-control" id="symptoms" name="symptoms" rows="5" 
                                          placeholder="Please describe your symptoms or reason for visit..."></textarea>
                                <small class="text-muted">
                                    This helps the doctor prepare for your visit
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="form-navigation">
                        <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeStep(-1)" style="display: none;">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                            <i class="fas fa-check"></i> Book Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Booking Information Sidebar -->
        <div class="col-lg-4">
            <div class="info-sidebar">
                <h5><i class="fas fa-info-circle"></i> Booking Information</h5>
                <ul class="info-list">
                    <li><i class="fas fa-check-circle text-success"></i> Free consultation</li>
                    <li><i class="fas fa-clock"></i> 30-minute appointment slots</li>
                    <li><i class="fas fa-calendar-alt"></i> Book up to 30 days in advance</li>
                    <li><i class="fas fa-bell"></i> Reminder before appointment</li>
                    <li><i class="fas fa-ban text-danger"></i> Cancel up to 2 hours before</li>
                </ul>

                <div class="selected-doctor-preview" id="selectedDoctorPreview" style="display: none;">
                    <h6>Selected Doctor</h6>
                    <div class="preview-card">
                        <div class="preview-avatar" id="previewAvatar"></div>
                        <div class="preview-info">
                            <span id="previewName"></span>
                            <small id="previewSpecialization"></small>
                        </div>
                    </div>
                </div>

                <div class="emergency-box">
                    <i class="fas fa-ambulance"></i>
                    <h6>Emergency?</h6>
                    <p>For immediate medical attention, please call our emergency line</p>
                    <a href="tel:1990" class="emergency-btn">Call 1990</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.book-appointment-page {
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

/* Search Section */
.search-section {
    background: white;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.search-form {
    display: flex;
    gap: 15px;
    align-items: center;
}

.search-box {
    flex: 2;
    position: relative;
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #10b981;
}

.search-box input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s;
}

.search-box input:focus {
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.filter-box {
    flex: 1;
    display: flex;
    gap: 10px;
}

.filter-box select {
    flex: 1;
    padding: 12px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 0.95rem;
    background: white;
}

.btn-filter {
    padding: 12px 20px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-filter:hover {
    background: #059669;
    transform: translateY(-2px);
}

.btn-clear {
    padding: 12px 20px;
    background: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-clear:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

/* Booking Card */
.booking-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 30px;
}

/* Form Steps */
.form-step {
    display: none;
}

.form-step.active {
    display: block;
}

.step-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

.step-number {
    width: 40px;
    height: 40px;
    background: #10b981;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
}

.step-header h3 {
    margin: 0;
    font-size: 1.2rem;
    color: #1f2937;
}

.search-badge {
    background: #e7f1ff;
    color: #0d6efd;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    margin-left: auto;
}

/* Doctors Grid */
.doctors-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    max-height: 500px;
    overflow-y: auto;
    padding: 5px;
}

.doctor-card {
    background: #f8f9fa;
    border: 2px solid transparent;
    border-radius: 12px;
    padding: 20px;
    cursor: pointer;
    transition: all 0.3s;
}

.doctor-card:hover {
    border-color: #10b981;
    transform: translateY(-2px);
}

.doctor-card.selected {
    background: #ecfdf5;
    border-color: #10b981;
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
    margin-bottom: 15px;
}

.doctor-info h4 {
    margin: 0 0 5px 0;
    font-size: 1rem;
    font-weight: 600;
}

.doctor-info .specialization {
    color: #10b981;
    font-weight: 500;
    margin-bottom: 5px;
    font-size: 0.85rem;
}

.doctor-info .experience {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 5px;
}

.doctor-info .qualification {
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 10px;
}

.availability-info {
    font-size: 0.75rem;
    color: #6c757d;
    background: #f1f3f5;
    padding: 8px;
    border-radius: 6px;
    margin-top: 8px;
}

.availability-info i {
    color: #10b981;
    margin-right: 4px;
}

.results-count {
    text-align: right;
    margin-top: 15px;
    color: #6c757d;
    font-size: 0.85rem;
}

.no-doctors {
    text-align: center;
    padding: 40px;
}

.no-doctors i {
    font-size: 3rem;
    color: #dee2e6;
    margin-bottom: 15px;
}

.no-doctors h4 {
    color: #1f2937;
    margin-bottom: 10px;
}

.no-doctors p {
    color: #6c757d;
    margin-bottom: 20px;
}

/* Form Navigation */
.form-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.btn {
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s;
    cursor: pointer;
    border: none;
}

.btn-primary {
    background: #10b981;
    color: white;
}

.btn-primary:hover {
    background: #059669;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn-success {
    background: #10b981;
    color: white;
}

/* Info Sidebar */
.info-sidebar {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 25px;
}

.info-sidebar h5 {
    margin: 0 0 20px 0;
    color: #1f2937;
    font-size: 1rem;
}

.info-sidebar h5 i {
    color: #10b981;
    margin-right: 8px;
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0 0 25px 0;
}

.info-list li {
    padding: 10px 0;
    color: #4b5563;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #f1f3f5;
}

.info-list li i {
    width: 20px;
}

/* Selected Doctor Preview */
.selected-doctor-preview {
    margin-bottom: 20px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
}

.selected-doctor-preview h6 {
    margin: 0 0 10px 0;
    color: #1f2937;
    font-size: 0.9rem;
}

.preview-card {
    display: flex;
    align-items: center;
    gap: 12px;
}

.preview-avatar {
    width: 45px;
    height: 45px;
    background: #10b981;
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.2rem;
}

.preview-info {
    flex: 1;
}

.preview-info span {
    display: block;
    font-weight: 600;
    color: #1f2937;
    font-size: 0.95rem;
}

.preview-info small {
    display: block;
    color: #6c757d;
    font-size: 0.75rem;
    margin-top: 2px;
}

/* Emergency Box */
.emergency-box {
    background: #fee2e2;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.emergency-box i {
    font-size: 2rem;
    color: #ef4444;
    margin-bottom: 10px;
}

.emergency-box h6 {
    margin: 0 0 10px 0;
    color: #991b1b;
}

.emergency-box p {
    font-size: 0.85rem;
    color: #7f1d1d;
    margin-bottom: 15px;
}

.emergency-btn {
    display: inline-block;
    background: #ef4444;
    color: white;
    padding: 10px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.emergency-btn:hover {
    background: #dc2626;
    transform: translateY(-2px);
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

.form-group label i {
    color: #10b981;
    margin-right: 5px;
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
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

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

.alert-success {
    background: #d1e7dd;
    color: #0f5132;
    border-left: 4px solid #198754;
}

.alert-info {
    background: #d1ecf1;
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

.text-muted {
    color: #6c757d;
    font-size: 0.8rem;
    margin-top: 5px;
    display: block;
}

/* Responsive */
@media (max-width: 992px) {
    .search-form {
        flex-direction: column;
    }
    
    .filter-box {
        width: 100%;
    }
}

@media (max-width: 768px) {
    .doctors-grid {
        grid-template-columns: 1fr;
    }
    
    .form-navigation {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn {
        width: 100%;
    }
}
</style>

<script>
let currentStep = 1;
const totalSteps = 3;

function changeStep(direction) {
    const nextStep = currentStep + direction;
    
    if (nextStep < 1 || nextStep > totalSteps) return;
    
    // Validate current step before moving forward
    if (direction > 0 && !validateStep(currentStep)) {
        return;
    }
    
    // Hide current step
    document.getElementById(`step${currentStep}`).classList.remove('active');
    
    // Show next step
    document.getElementById(`step${nextStep}`).classList.add('active');
    
    // Update buttons
    document.getElementById('prevBtn').style.display = nextStep > 1 ? 'inline-block' : 'none';
    document.getElementById('nextBtn').style.display = nextStep < totalSteps ? 'inline-block' : 'none';
    document.getElementById('submitBtn').style.display = nextStep === totalSteps ? 'inline-block' : 'none';
    
    currentStep = nextStep;
}

function validateStep(step) {
    switch(step) {
        case 1:
            const selectedDoctor = document.querySelector('input[name="doctor_id"]:checked');
            if (!selectedDoctor) {
                alert('Please select a doctor');
                return false;
            }
            
            // Show doctor preview
            const doctorId = selectedDoctor.value;
            const doctorCard = document.querySelector(`.doctor-card:has(input[value="${doctorId}"])`);
            if (doctorCard) {
                const name = doctorCard.querySelector('h4').textContent;
                const specialization = doctorCard.querySelector('.specialization').textContent;
                
                document.getElementById('selectedDoctorPreview').style.display = 'block';
                document.getElementById('previewAvatar').textContent = name.charAt(0);
                document.getElementById('previewName').textContent = name;
                document.getElementById('previewSpecialization').textContent = specialization;
            }
            break;
        case 2:
            const date = document.getElementById('appointment_date').value;
            const time = document.getElementById('appointment_time').value;
            if (!date || !time) {
                alert('Please select date and time');
                return false;
            }
            break;
    }
    return true;
}

function selectDoctor(doctorId) {
    // Remove selected class from all cards
    document.querySelectorAll('.doctor-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selected class to clicked card
    event.currentTarget.classList.add('selected');
    
    // Check the radio button
    document.getElementById(`doctor_${doctorId}`).checked = true;
}
</script>

<?php include '../includes/patient-footer.php'; ?>