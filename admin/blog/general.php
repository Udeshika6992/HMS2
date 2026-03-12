<?php
$page_title = 'General Settings';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$error = '';
$success = '';

// Get current settings
$settings = [];
$sql = "SELECT * FROM settings";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $site_name = sanitize($_POST['site_name']);
    $site_email = sanitize($_POST['site_email']);
    $site_phone = sanitize($_POST['site_phone']);
    $site_address = sanitize($_POST['site_address']);
    $emergency_phone = sanitize($_POST['emergency_phone']);
    $working_hours = sanitize($_POST['working_hours']);
    
    // Update settings
    $updates = [
        'site_name' => $site_name,
        'site_email' => $site_email,
        'site_phone' => $site_phone,
        'site_address' => $site_address,
        'emergency_phone' => $emergency_phone,
        'working_hours' => $working_hours
    ];
    
    $success_count = 0;
    foreach ($updates as $key => $value) {
        $sql = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'";
        if (mysqli_query($conn, $sql)) {
            $success_count++;
        }
    }
    
    if ($success_count > 0) {
        logActivity($_SESSION['user_id'], "Updated general settings");
        $_SESSION['success'] = 'Settings updated successfully';
        redirect('general.php');
    } else {
        $error = 'Failed to update settings';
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
                <h1 class="h2">General Settings</h1>
                <a href="../dashboard.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Hospital Name</label>
                            <input type="text" class="form-control" name="site_name" value="<?php echo $settings['site_name'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" class="form-control" name="site_email" value="<?php echo $settings['site_email'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" name="site_phone" value="<?php echo $settings['site_phone'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Emergency Phone</label>
                            <input type="text" class="form-control" name="emergency_phone" value="<?php echo $settings['emergency_phone'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="site_address" rows="3"><?php echo $settings['site_address'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Working Hours</label>
                            <input type="text" class="form-control" name="working_hours" value="<?php echo $settings['working_hours'] ?? ''; ?>" placeholder="e.g., Mon-Fri: 8AM-8PM, Sat-Sun: 9AM-5PM">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Settings
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>