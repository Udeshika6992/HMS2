<?php
$page_title = 'Give Feedback';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;

// Get doctor details if specified
$doctor = null;
if ($doctor_id) {
    $doc_sql = "SELECT id, full_name, specialization FROM users 
                WHERE id = $doctor_id AND role = 'doctor'";
    $doc_result = mysqli_query($conn, $doc_sql);
    if ($doc_result && mysqli_num_rows($doc_result) > 0) {
        $doctor = mysqli_fetch_assoc($doc_result);
    }
}

// Get patient's completed appointments for dropdown
$appointments_sql = "SELECT a.id, a.appointment_date, u.id as doctor_id, u.full_name as doctor_name
                     FROM appointments a
                     JOIN users u ON a.doctor_id = u.id
                     WHERE a.patient_id = $patient_id 
                     AND a.status = 'completed'
                     ORDER BY a.appointment_date DESC";
$appointments_result = mysqli_query($conn, $appointments_sql);

// Check if feedback table has appointment_id column
$appointment_id_exists = false;
$column_check = mysqli_query($conn, "SHOW COLUMNS FROM feedback LIKE 'appointment_id'");
if ($column_check && mysqli_num_rows($column_check) > 0) {
    $appointment_id_exists = true;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_doctor_id = (int)$_POST['doctor_id'];
    $rating = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment']);
    $appointment_id = !empty($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : null;
    
    if (empty($selected_doctor_id)) {
        $error = 'Please select a doctor';
    } elseif ($rating < 1 || $rating > 5) {
        $error = 'Please provide a rating';
    } else {
        // Check if already reviewed this doctor
        $check_sql = "SELECT id FROM feedback 
                      WHERE patient_id = $patient_id AND doctor_id = $selected_doctor_id";
        
        // Only add appointment_id condition if column exists
        if ($appointment_id_exists && $appointment_id) {
            $check_sql .= " AND appointment_id = $appointment_id";
        }
        
        $check_result = mysqli_query($conn, $check_sql);
        
        if (!$check_result) {
            // If query fails, assume no duplicate (for new installations)
            $duplicate = false;
        } else {
            $duplicate = (mysqli_num_rows($check_result) > 0);
        }
        
        if ($duplicate) {
            $error = 'You have already submitted feedback for this doctor';
        } else {
            // Build INSERT query based on available columns
            if ($appointment_id_exists) {
                // If appointment_id column exists, include it
                if ($appointment_id) {
                    $sql = "INSERT INTO feedback (patient_id, doctor_id, appointment_id, rating, comment, created_at) 
                            VALUES ($patient_id, $selected_doctor_id, $appointment_id, $rating, '$comment', NOW())";
                } else {
                    $sql = "INSERT INTO feedback (patient_id, doctor_id, rating, comment, created_at) 
                            VALUES ($patient_id, $selected_doctor_id, $rating, '$comment', NOW())";
                }
            } else {
                // If appointment_id column doesn't exist, don't include it
                $sql = "INSERT INTO feedback (patient_id, doctor_id, rating, comment, created_at) 
                        VALUES ($patient_id, $selected_doctor_id, $rating, '$comment', NOW())";
            }
            
            if (mysqli_query($conn, $sql)) {
                logActivity($patient_id, "Submitted feedback for doctor ID: $selected_doctor_id");
                $_SESSION['success'] = 'Thank you for your feedback!';
                redirect('feedback.php');
            } else {
                $error = 'Failed to submit feedback: ' . mysqli_error($conn);
            }
        }
    }
}

// Helper function to format doctor name
function formatDoctorName($name) {
    if (strpos($name, 'Dr.') === 0) {
        return $name;
    }
    return 'Dr. ' . $name;
}
?>
<?php include '../includes/patient-header.php'; ?>

<div class="feedback-wrapper">
    <div class="feedback-container">
        <!-- Page Header -->
        <div class="feedback-header">
            <h1 class="feedback-title">
                <i class="fas fa-star"></i>
                Give Feedback
            </h1>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
            </div>
        <?php endif; ?>

        <div class="feedback-grid">
            <!-- Main Form Column -->
            <div class="feedback-main">
                <div class="feedback-card">
                    <div class="card-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h2 class="card-title">Share Your Experience</h2>
                    <p class="card-description">Your feedback helps us improve our services and helps other patients make informed decisions.</p>

                    <form method="POST" action="" class="feedback-form" id="feedbackForm">
                        <?php if ($doctor): ?>
                            <input type="hidden" name="doctor_id" value="<?php echo $doctor_id; ?>">
                        <?php endif; ?>

                        <!-- Doctor Selection -->
                        <div class="form-group">
                            <label for="doctor_id" class="required-field">Select Doctor</label>
                            <?php if ($doctor): ?>
                                <div class="doctor-selected-card">
                                    <div class="selected-doctor-avatar">
                                        <?php echo strtoupper(substr($doctor['full_name'], 0, 1)); ?>
                                    </div>
                                    <div class="selected-doctor-info">
                                        <h3><?php echo formatDoctorName($doctor['full_name']); ?></h3>
                                        <p><?php echo $doctor['specialization']; ?></p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="select-wrapper">
                                    <select class="form-select" id="doctor_id" name="doctor_id" required>
                                        <option value="" disabled selected>Choose a doctor</option>
                                        <?php 
                                        mysqli_data_seek($appointments_result, 0);
                                        $seen_doctors = [];
                                        while($apt = mysqli_fetch_assoc($appointments_result)): 
                                            $doctor_id_val = $apt['doctor_id'];
                                            $doctor_name = $apt['doctor_name'];
                                            
                                            if (!in_array($doctor_id_val, $seen_doctors)):
                                                $seen_doctors[] = $doctor_id_val;
                                        ?>
                                            <option value="<?php echo $doctor_id_val; ?>">
                                                <?php echo formatDoctorName($doctor_name); ?>
                                            </option>
                                        <?php 
                                            endif;
                                        endwhile; 
                                        ?>
                                    </select>
                                    <i class="fas fa-chevron-down select-arrow"></i>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Appointment Selection (Optional) -->
                        <?php if ($appointment_id_exists): ?>
                        <div class="form-group">
                            <label for="appointment_id">Related Appointment (Optional)</label>
                            <div class="select-wrapper">
                                <select class="form-select" id="appointment_id" name="appointment_id">
                                    <option value="">Select an appointment</option>
                                    <?php 
                                    mysqli_data_seek($appointments_result, 0);
                                    while($apt = mysqli_fetch_assoc($appointments_result)): 
                                    ?>
                                        <option value="<?php echo $apt['id']; ?>">
                                            <?php echo formatDoctorName($apt['doctor_name']); ?> - 
                                            <?php echo date('d M Y', strtotime($apt['appointment_date'])); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <i class="fas fa-chevron-down select-arrow"></i>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Rating -->
                        <div class="form-group">
                            <label class="required-field">Your Rating</label>
                            <div class="rating-container">
                                <div class="rating-stars">
                                    <input type="radio" name="rating" value="5" id="star5" class="rating-input" required>
                                    <label for="star5" class="star-label"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" name="rating" value="4" id="star4" class="rating-input">
                                    <label for="star4" class="star-label"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" name="rating" value="3" id="star3" class="rating-input">
                                    <label for="star3" class="star-label"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" name="rating" value="2" id="star2" class="rating-input">
                                    <label for="star2" class="star-label"><i class="fas fa-star"></i></label>
                                    
                                    <input type="radio" name="rating" value="1" id="star1" class="rating-input">
                                    <label for="star1" class="star-label"><i class="fas fa-star"></i></label>
                                </div>
                                <div class="rating-text" id="ratingText">Select a rating</div>
                            </div>
                        </div>

                        <!-- Comments -->
                        <div class="form-group">
                            <label for="comment">Your Comments</label>
                            <textarea class="form-textarea" id="comment" name="comment" rows="5" 
                                      placeholder="Share your experience with the doctor..."></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <i class="fas fa-paper-plane"></i>
                            <span>Submit Feedback</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Guidelines Sidebar -->
            <div class="feedback-sidebar">
                <div class="guidelines-card">
                    <h3 class="guidelines-title">
                        <i class="fas fa-info-circle"></i>
                        Feedback Guidelines
                    </h3>
                    
                    <ul class="guidelines-list">
                        <li class="guideline-item">
                            <div class="guideline-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="guideline-content">
                                <strong>Be honest</strong>
                                <p>Share your genuine experience</p>
                            </div>
                        </li>
                        
                        <li class="guideline-item">
                            <div class="guideline-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="guideline-content">
                                <strong>Be specific</strong>
                                <p>Include details about your visit</p>
                            </div>
                        </li>
                        
                        <li class="guideline-item">
                            <div class="guideline-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="guideline-content">
                                <strong>Be respectful</strong>
                                <p>Maintain professional language</p>
                            </div>
                        </li>
                        
                        <li class="guideline-item">
                            <div class="guideline-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="guideline-content">
                                <strong>Focus on care</strong>
                                <p>Comment on medical care received</p>
                            </div>
                        </li>
                    </ul>

                    <div class="why-feedback">
                        <h4>Why your feedback matters?</h4>
                        <p>Your feedback helps doctors improve their practice and helps other patients choose the right healthcare provider.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== FEEDBACK PAGE STYLES ===== */
.feedback-wrapper {
    padding: 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: calc(100vh - 70px);
}

.feedback-container {
    max-width: 1200px;
    margin: 0 auto;
}

/* Header */
.feedback-header {
    background: white;
    border-radius: 20px;
    padding: 1.5rem 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    border-left: 4px solid #10b981;
}

.feedback-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.feedback-title i {
    color: #10b981;
    background: rgba(16, 185, 129, 0.1);
    padding: 1rem;
    border-radius: 14px;
    font-size: 1.5rem;
}

/* Alert Messages */
.alert {
    position: relative;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-success {
    background: #ecfdf5;
    border-left: 4px solid #10b981;
    color: #065f46;
}

.alert-danger {
    background: #fef2f2;
    border-left: 4px solid #ef4444;
    color: #991b1b;
}

.alert i {
    font-size: 1.2rem;
}

.alert span {
    flex: 1;
    font-size: 0.95rem;
}

.alert-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: inherit;
    opacity: 0.5;
    transition: opacity 0.3s;
    padding: 0 0.5rem;
}

.alert-close:hover {
    opacity: 1;
}

/* Grid Layout */
.feedback-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
}

/* Main Card */
.feedback-main {
    position: relative;
}

.feedback-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    padding: 2.5rem;
    transition: transform 0.3s, box-shadow 0.3s;
}

.feedback-card:hover {
    box-shadow: 0 20px 30px rgba(16, 185, 129, 0.1);
}

.card-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
}

.card-icon i {
    font-size: 1.8rem;
    color: white;
}

.card-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.card-description {
    color: #64748b;
    margin-bottom: 2rem;
    line-height: 1.6;
}

/* Form Groups */
.form-group {
    margin-bottom: 1.8rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #334155;
    font-size: 0.95rem;
}

.required-field::after {
    content: ' *';
    color: #ef4444;
}

/* Select Input */
.select-wrapper {
    position: relative;
}

.form-select {
    width: 100%;
    padding: 0.9rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.95rem;
    color: #1e293b;
    background: white;
    appearance: none;
    transition: all 0.3s;
    cursor: pointer;
}

.form-select:focus {
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-select:hover {
    border-color: #94a3b8;
}

.select-arrow {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    pointer-events: none;
    transition: transform 0.3s;
}

.form-select:focus + .select-arrow {
    transform: translateY(-50%) rotate(180deg);
    color: #10b981;
}

/* Selected Doctor Card */
.doctor-selected-card {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding: 1.2rem;
    background: #f8fafc;
    border-radius: 16px;
    border: 2px solid #e2e8f0;
}

.selected-doctor-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    color: white;
}

.selected-doctor-info h3 {
    margin: 0 0 0.3rem 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e293b;
}

.selected-doctor-info p {
    margin: 0;
    color: #64748b;
    font-size: 0.9rem;
}

/* Rating Stars */
.rating-container {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
}

.rating-stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 0.3rem;
}

.rating-input {
    display: none;
}

.star-label {
    cursor: pointer;
    font-size: 2.2rem;
    color: #cbd5e1;
    transition: all 0.2s;
}

.star-label:hover,
.star-label:hover ~ .star-label,
.rating-input:checked ~ .star-label {
    color: #fbbf24;
    transform: scale(1.1);
}

.rating-text {
    color: #64748b;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Textarea */
.form-textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.95rem;
    color: #1e293b;
    resize: vertical;
    transition: all 0.3s;
    font-family: inherit;
}

.form-textarea:focus {
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-textarea::placeholder {
    color: #94a3b8;
}

/* Submit Button */
.submit-btn {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.8rem;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transform: translateX(-100%);
    transition: transform 0.5s;
}

.submit-btn:hover::before {
    transform: translateX(100%);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
}

.submit-btn i {
    font-size: 1.1rem;
    transition: transform 0.3s;
}

.submit-btn:hover i {
    transform: translateX(5px);
}

/* Sidebar */
.feedback-sidebar {
    position: relative;
}

.guidelines-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    padding: 2rem;
    position: sticky;
    top: 90px;
}

.guidelines-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f1f5f9;
}

.guidelines-title i {
    color: #10b981;
}

.guidelines-list {
    list-style: none;
    padding: 0;
    margin: 0 0 2rem 0;
}

.guideline-item {
    display: flex;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid #f1f5f9;
}

.guideline-item:last-child {
    border-bottom: none;
}

.guideline-icon {
    flex-shrink: 0;
}

.guideline-icon i {
    font-size: 1.2rem;
    color: #10b981;
}

.guideline-content {
    flex: 1;
}

.guideline-content strong {
    display: block;
    margin-bottom: 0.3rem;
    color: #1e293b;
    font-size: 0.95rem;
}

.guideline-content p {
    margin: 0;
    color: #64748b;
    font-size: 0.85rem;
    line-height: 1.5;
}

.why-feedback {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    border-radius: 16px;
    padding: 1.5rem;
    margin-top: 1.5rem;
}

.why-feedback h4 {
    margin: 0 0 0.8rem 0;
    color: #166534;
    font-size: 1rem;
    font-weight: 600;
}

.why-feedback p {
    margin: 0;
    color: #166534;
    font-size: 0.9rem;
    line-height: 1.6;
    opacity: 0.9;
}

/* Responsive Design */
@media (max-width: 992px) {
    .feedback-grid {
        grid-template-columns: 1fr;
    }
    
    .feedback-sidebar {
        order: -1;
    }
    
    .guidelines-card {
        position: static;
    }
    
    .feedback-wrapper {
        padding: 1rem;
    }
}

@media (max-width: 768px) {
    .feedback-header {
        padding: 1.2rem;
    }
    
    .feedback-title {
        font-size: 1.4rem;
    }
    
    .feedback-card {
        padding: 1.5rem;
    }
    
    .star-label {
        font-size: 1.8rem;
    }
    
    .doctor-selected-card {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .star-label {
        font-size: 1.5rem;
    }
    
    .selected-doctor-avatar {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
}

/* Loading State */
.submit-btn.loading {
    pointer-events: none;
    opacity: 0.7;
}

.submit-btn.loading span {
    visibility: hidden;
}

.submit-btn.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid white;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Focus Visible for Accessibility */
.form-select:focus-visible,
.form-textarea:focus-visible,
.submit-btn:focus-visible {
    outline: 2px solid #10b981;
    outline-offset: 2px;
}
</style>

<script>
// Rating text update
document.querySelectorAll('.rating-input').forEach(input => {
    input.addEventListener('change', function() {
        const ratingText = document.getElementById('ratingText');
        const ratings = {
            5: 'Excellent! Thank you',
            4: 'Good experience',
            3: 'Average experience',
            2: 'Could be better',
            1: 'Poor experience'
        };
        ratingText.textContent = ratings[this.value] || 'Select a rating';
        ratingText.style.color = '#10b981';
    });
});

// Form submission animation
document.getElementById('feedbackForm')?.addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.classList.add('loading');
    
    // Remove loading class after 2 seconds (in case of redirect)
    setTimeout(() => {
        submitBtn.classList.remove('loading');
    }, 2000);
});

// Select styling
document.querySelectorAll('.form-select').forEach(select => {
    select.addEventListener('change', function() {
        if (this.value) {
            this.style.color = '#1e293b';
        }
    });
});
</script>

<?php include '../includes/patient-footer.php'; ?>