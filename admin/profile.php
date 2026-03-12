<?php
$page_title = 'My Profile';
require_once '../functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to access this page';
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$user = getUserDetails($user_id);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    
    if (empty($full_name)) {
        $error = 'Full name is required';
    } else {
        $sql = "UPDATE users SET full_name = '$full_name', phone = '$phone', address = '$address' WHERE id = $user_id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_name'] = $full_name;
            logActivity($user_id, "Updated profile");
            $_SESSION['success'] = 'Profile updated successfully';
            redirect('profile.php');
        } else {
            $error = 'Failed to update profile';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include '../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">My Profile</h1>
                <?php if (isAdmin()): ?>
                    <a href="dashboard.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                <?php elseif (isDoctor()): ?>
                    <a href="../doctor/dashboard.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                <?php elseif (isPatient()): ?>
                    <a href="../patient/dashboard.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="../assets/images/avatars/<?php echo $user['profile_image'] ?? 'default-avatar.png'; ?>" 
                                 alt="Profile" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                            <h4><?php echo $user['full_name']; ?></h4>
                            <p class="text-muted">@<?php echo $user['username']; ?></p>
                            <p>
                                <?php 
                                $role_class = '';
                                switch($user['role']) {
                                    case 'admin':
                                        $role_class = 'badge bg-danger';
                                        break;
                                    case 'doctor':
                                        $role_class = 'badge bg-success';
                                        break;
                                    case 'patient':
                                        $role_class = 'badge bg-info';
                                        break;
                                }
                                ?>
                                <span class="<?php echo $role_class; ?>"><?php echo ucfirst($user['role']); ?></span>
                            </p>
                            <p class="text-muted">
                                <i class="fas fa-calendar-alt me-2"></i>Joined: <?php echo formatDate($user['created_at'], 'd M Y'); ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Edit Profile</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <?php if (isset($_SESSION['success'])): ?>
                                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" value="<?php echo $user['username']; ?>" readonly disabled>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?php echo $user['email']; ?>" readonly disabled>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label required-field">Full Name</label>
                                    <input type="text" class="form-control" name="full_name" value="<?php echo $user['full_name']; ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" name="phone" value="<?php echo $user['phone'] ?? ''; ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address" rows="3"><?php echo $user['address'] ?? ''; ?></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                                
                                <a href="change-password.php" class="btn btn-warning">
                                    <i class="fas fa-key"></i> Change Password
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>