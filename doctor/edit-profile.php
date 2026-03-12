<?php
$page_title = 'Edit Profile';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get current profile
$sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about
        FROM users u
        JOIN doctors d ON u.id = d.user_id
        WHERE u.id = $doctor_id";

$result = mysqli_query($conn, $sql);
$doctor = mysqli_fetch_assoc($result);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $specialization = sanitize($_POST['specialization']);
    $qualification = sanitize($_POST['qualification']);
    $experience = (int)$_POST['experience'];
    $about = sanitize($_POST['about']);
    
    if (empty($full_name)) {
        $error = 'Full name is required';
    } else {
        // Update users table
        $sql1 = "UPDATE users SET 
                full_name = '$full_name',
                phone = '$phone',
                address = '$address'
                WHERE id = $doctor_id";
        
        // Update doctors table
        $sql2 = "UPDATE doctors SET 
                specialization = '$specialization',
                qualification = '$qualification',
                experience = $experience,
                about = '$about'
                WHERE user_id = $doctor_id";
        
        if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
            // Update session name
            $_SESSION['user_name'] = $full_name;
            
            logActivity($doctor_id, "Updated profile information");
            
            $_SESSION['success'] = 'Profile updated successfully';
            redirect('profile.php');
        } else {
            $error = 'Failed to update profile: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/doctor-header.php'; ?>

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
                               value="<?php echo $doctor['full_name']; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" 
                               value="<?php echo $doctor['email']; ?>" readonly disabled>
                        <small class="text-muted">Email cannot be changed</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               value="<?php echo $doctor['phone']; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address" 
                               value="<?php echo $doctor['address']; ?>">
                    </div>
                </div>
            </div>

            <div class="section-title">
                <h6>Professional Information</h6>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <input type="text" class="form-control" id="specialization" name="specialization" 
                               value="<?php echo $doctor['specialization']; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="qualification">Qualification</label>
                        <input type="text" class="form-control" id="qualification" name="qualification" 
                               value="<?php echo $doctor['qualification']; ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="experience">Years of Experience</label>
                        <input type="number" class="form-control" id="experience" name="experience" 
                               value="<?php echo $doctor['experience']; ?>" min="0" max="70">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="about">About / Biography</label>
                <textarea class="form-control" id="about" name="about" rows="5"><?php echo htmlspecialchars($doctor['about']); ?></textarea>
                <small class="text-muted">Tell patients about yourself, your expertise, and approach to care.</small>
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
    color: #0d6efd;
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

.form-control[readonly],
.form-control[disabled] {
    background: #f8f9fa;
    cursor: not-allowed;
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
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
    box-shadow: 0 5px 15px rgba(13,110,253,0.3);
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
    background: #f8d7da;
    color: #842029;
    border-left: 4px solid #dc3545;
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

<?php include '../includes/doctor-footer.php'; ?>