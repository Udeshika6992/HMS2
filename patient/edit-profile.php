<?php
$page_title = 'Edit Profile';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get current profile
$sql = "SELECT u.*, p.date_of_birth, p.gender, p.blood_group,
               p.emergency_contact, p.emergency_name,
               p.allergies, p.chronic_diseases, p.current_medications
        FROM users u
        JOIN patients p ON u.id = p.user_id
        WHERE u.id = $patient_id";

$result = mysqli_query($conn, $sql);
$patient = mysqli_fetch_assoc($result);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $date_of_birth = sanitize($_POST['date_of_birth']);
    $gender = sanitize($_POST['gender']);
    $blood_group = sanitize($_POST['blood_group']);
    $emergency_name = sanitize($_POST['emergency_name']);
    $emergency_contact = sanitize($_POST['emergency_contact']);
    $allergies = sanitize($_POST['allergies']);
    $chronic_diseases = sanitize($_POST['chronic_diseases']);
    $current_medications = sanitize($_POST['current_medications']);
    
    if (empty($full_name)) {
        $error = 'Full name is required';
    } else {
        // Update users table
        $sql1 = "UPDATE users SET 
                full_name = '$full_name',
                phone = '$phone',
                address = '$address'
                WHERE id = $patient_id";
        
        // Update patients table
        $sql2 = "UPDATE patients SET 
                date_of_birth = " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ",
                gender = " . ($gender ? "'$gender'" : "NULL") . ",
                blood_group = " . ($blood_group ? "'$blood_group'" : "NULL") . ",
                emergency_name = " . ($emergency_name ? "'$emergency_name'" : "NULL") . ",
                emergency_contact = " . ($emergency_contact ? "'$emergency_contact'" : "NULL") . ",
                allergies = " . ($allergies ? "'$allergies'" : "NULL") . ",
                chronic_diseases = " . ($chronic_diseases ? "'$chronic_diseases'" : "NULL") . ",
                current_medications = " . ($current_medications ? "'$current_medications'" : "NULL") . "
                WHERE user_id = $patient_id";
        
        if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
            // Update session name
            $_SESSION['user_name'] = $full_name;
            
            logActivity($patient_id, "Updated profile information");
            
            $_SESSION['success'] = 'Profile updated successfully';
            redirect('profile.php');
        } else {
            $error = 'Failed to update profile: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/patient-header.php'; ?>

<div class="edit-profile-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-edit"></i>
            Edit Profile
        </h1>
        <div class="header-actions">
            <a href="profile.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Profile
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="profile-form">
            <div class="section-title">
                <h6>Personal Information</h6>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="full_name" class="required">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               value="<?php echo $patient['full_name']; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" 
                               value="<?php echo $patient['email']; ?>" readonly disabled>
                        <small class="text-muted">Email cannot be changed</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               value="<?php echo $patient['phone']; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                               value="<?php echo $patient['date_of_birth']; ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select class="form-control" id="gender" name="gender">
                            <option value="">Select Gender</option>
                            <option value="male" <?php echo $patient['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo $patient['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
                            <option value="other" <?php echo $patient['gender'] == 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="blood_group">Blood Group</label>
                        <select class="form-control" id="blood_group" name="blood_group">
                            <option value="">Select Blood Group</option>
                            <option value="A+" <?php echo $patient['blood_group'] == 'A+' ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo $patient['blood_group'] == 'A-' ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo $patient['blood_group'] == 'B+' ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo $patient['blood_group'] == 'B-' ? 'selected' : ''; ?>>B-</option>
                            <option value="O+" <?php echo $patient['blood_group'] == 'O+' ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo $patient['blood_group'] == 'O-' ? 'selected' : ''; ?>>O-</option>
                            <option value="AB+" <?php echo $patient['blood_group'] == 'AB+' ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo $patient['blood_group'] == 'AB-' ? 'selected' : ''; ?>>AB-</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea class="form-control" id="address" name="address" rows="2"><?php echo $patient['address']; ?></textarea>
            </div>

            <div class="section-title">
                <h6>Emergency Contact</h6>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="emergency_name">Emergency Contact Name</label>
                        <input type="text" class="form-control" id="emergency_name" name="emergency_name" 
                               value="<?php echo $patient['emergency_name']; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="emergency_contact">Emergency Contact Number</label>
                        <input type="text" class="form-control" id="emergency_contact" name="emergency_contact" 
                               value="<?php echo $patient['emergency_contact']; ?>">
                    </div>
                </div>
            </div>

            <div class="section-title">
                <h6>Medical Information</h6>
            </div>

            <div class="form-group">
                <label for="allergies">Allergies</label>
                <textarea class="form-control" id="allergies" name="allergies" rows="2"><?php echo $patient['allergies']; ?></textarea>
            </div>

            <div class="form-group">
                <label for="chronic_diseases">Chronic Diseases</label>
                <textarea class="form-control" id="chronic_diseases" name="chronic_diseases" rows="2"><?php echo $patient['chronic_diseases']; ?></textarea>
            </div>

            <div class="form-group">
                <label for="current_medications">Current Medications</label>
                <textarea class="form-control" id="current_medications" name="current_medications" rows="2"><?php echo $patient['current_medications']; ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="profile.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.edit-profile-page {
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

.section-title {
    margin: 25px 0 20px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #e9ecef;
}

.section-title:first-of-type {
    margin-top: 0;
}

.section-title h6 {
    margin: 0;
    color: #10b981;
    font-weight: 600;
    font-size: 1rem;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #4b5563;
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
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-control[readonly],
.form-control[disabled] {
    background: #f8f9fa;
    cursor: not-allowed;
}

textarea.form-control {
    resize: vertical;
}

.text-muted {
    font-size: 0.8rem;
    margin-top: 5px;
    display: block;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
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
}

.btn-primary:hover {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    text-decoration: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
    display: inline-block;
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
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

.alert-success {
    background: #d1e7dd;
    color: #0f5132;
    border-left: 4px solid #198754;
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

<?php include '../includes/patient-footer.php'; ?>