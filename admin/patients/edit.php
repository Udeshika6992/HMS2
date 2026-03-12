<?php
$page_title = 'Edit Patient';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$patient = getPatientDetails($user_id);

if (!$patient) {
    $_SESSION['error'] = 'Patient not found';
    redirect('index.php');
}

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
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($full_name)) {
        $error = 'Full name is required';
    } else {
        // Update users table
        $sql1 = "UPDATE users SET full_name = '$full_name', phone = '$phone', address = '$address', is_active = $is_active WHERE id = $user_id";
        
        // Update patients table
        $sql2 = "UPDATE patients SET date_of_birth = " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ",
                 gender = " . ($gender ? "'$gender'" : "NULL") . ",
                 blood_group = " . ($blood_group ? "'$blood_group'" : "NULL") . ",
                 emergency_name = " . ($emergency_name ? "'$emergency_name'" : "NULL") . ",
                 emergency_contact = " . ($emergency_contact ? "'$emergency_contact'" : "NULL") . ",
                 allergies = " . ($allergies ? "'$allergies'" : "NULL") . ",
                 chronic_diseases = " . ($chronic_diseases ? "'$chronic_diseases'" : "NULL") . ",
                 current_medications = " . ($current_medications ? "'$current_medications'" : "NULL") . "
                 WHERE user_id = $user_id";
        
        if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
            logActivity($_SESSION['user_id'], "Updated patient: $full_name");
            $_SESSION['success'] = 'Patient updated successfully';
            redirect('index.php');
        } else {
            $error = 'Failed to update patient: ' . mysqli_error($conn);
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
                <h1 class="h2">Edit Patient: <?php echo $patient['full_name']; ?></h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Patients
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <h5 class="mb-3">Account Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo $patient['username']; ?>" readonly disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo $patient['email']; ?>" readonly disabled>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Full Name</label>
                                <input type="text" class="form-control" name="full_name" value="<?php echo $patient['full_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" value="<?php echo $patient['phone'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="date_of_birth" value="<?php echo $patient['date_of_birth'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male" <?php echo ($patient['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="female" <?php echo ($patient['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="other" <?php echo ($patient['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Blood Group</label>
                                <select class="form-select" name="blood_group">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+" <?php echo ($patient['blood_group'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                                    <option value="A-" <?php echo ($patient['blood_group'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                                    <option value="B+" <?php echo ($patient['blood_group'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                                    <option value="B-" <?php echo ($patient['blood_group'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                                    <option value="O+" <?php echo ($patient['blood_group'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                                    <option value="O-" <?php echo ($patient['blood_group'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                                    <option value="AB+" <?php echo ($patient['blood_group'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                                    <option value="AB-" <?php echo ($patient['blood_group'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2"><?php echo $patient['address'] ?? ''; ?></textarea>
                            </div>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Emergency Contact</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Name</label>
                                <input type="text" class="form-control" name="emergency_name" value="<?php echo $patient['emergency_name'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Number</label>
                                <input type="text" class="form-control" name="emergency_contact" value="<?php echo $patient['emergency_contact'] ?? ''; ?>">
                            </div>
                        </div>
                        
                        <h5 class="mb-3 mt-4">Medical Information</h5>
                        <div class="mb-3">
                            <label class="form-label">Allergies</label>
                            <textarea class="form-control" name="allergies" rows="2"><?php echo $patient['allergies'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Chronic Diseases</label>
                            <textarea class="form-control" name="chronic_diseases" rows="2"><?php echo $patient['chronic_diseases'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Current Medications</label>
                            <textarea class="form-control" name="current_medications" rows="2"><?php echo $patient['current_medications'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" <?php echo $patient['is_active'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">Active Account</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Patient
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>