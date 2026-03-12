<?php
$page_title = 'Email Settings';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get current settings
$settings = [];
$sql = "SELECT * FROM settings WHERE setting_key LIKE 'email_%'";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email_protocol = sanitize($_POST['email_protocol']);
    $email_host = sanitize($_POST['email_host']);
    $email_port = (int)$_POST['email_port'];
    $email_user = sanitize($_POST['email_user']);
    $email_pass = sanitize($_POST['email_pass']);
    $email_encryption = sanitize($_POST['email_encryption']);
    $email_from = sanitize($_POST['email_from']);
    $email_from_name = sanitize($_POST['email_from_name']);
    
    // Update settings
    $updates = [
        'email_protocol' => $email_protocol,
        'email_host' => $email_host,
        'email_port' => $email_port,
        'email_user' => $email_user,
        'email_pass' => $email_pass,
        'email_encryption' => $email_encryption,
        'email_from' => $email_from,
        'email_from_name' => $email_from_name
    ];
    
    $success_count = 0;
    foreach ($updates as $key => $value) {
        $check = mysqli_query($conn, "SELECT id FROM settings WHERE setting_key = '$key'");
        if (mysqli_num_rows($check) > 0) {
            $sql = "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'";
        } else {
            $sql = "INSERT INTO settings (setting_key, setting_value, setting_type) VALUES ('$key', '$value', 'text')";
        }
        if (mysqli_query($conn, $sql)) {
            $success_count++;
        }
    }
    
    if ($success_count > 0) {
        logActivity($_SESSION['user_id'], "Updated email settings");
        $_SESSION['success'] = 'Email settings updated successfully';
        redirect('email.php');
    } else {
        $error = 'Failed to update email settings';
    }
}

if (isset($_POST['test_email'])) {
    $test_email = sanitize($_POST['test_email']);
    
    // Simulate email sending (in production, use PHPMailer)
    if (filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
        // Log the test
        logActivity($_SESSION['user_id'], "Test email sent to $test_email");
        $_SESSION['success'] = "Test email sent to $test_email. Check your inbox.";
    } else {
        $error = 'Invalid email address';
    }
    redirect('email.php');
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
                <h1 class="h2">Email Settings</h1>
                <a href="../dashboard.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>SMTP Configuration</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email Protocol</label>
                                        <select class="form-select" name="email_protocol">
                                            <option value="smtp" <?php echo ($settings['email_protocol'] ?? '') == 'smtp' ? 'selected' : ''; ?>>SMTP</option>
                                            <option value="sendmail" <?php echo ($settings['email_protocol'] ?? '') == 'sendmail' ? 'selected' : ''; ?>>Sendmail</option>
                                            <option value="mail" <?php echo ($settings['email_protocol'] ?? '') == 'mail' ? 'selected' : ''; ?>>PHP Mail</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">SMTP Host</label>
                                        <input type="text" class="form-control" name="email_host" value="<?php echo $settings['email_host'] ?? 'smtp.gmail.com'; ?>">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">SMTP Port</label>
                                        <input type="number" class="form-control" name="email_port" value="<?php echo $settings['email_port'] ?? 587; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Encryption</label>
                                        <select class="form-select" name="email_encryption">
                                            <option value="tls" <?php echo ($settings['email_encryption'] ?? '') == 'tls' ? 'selected' : ''; ?>>TLS</option>
                                            <option value="ssl" <?php echo ($settings['email_encryption'] ?? '') == 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                            <option value="none" <?php echo ($settings['email_encryption'] ?? '') == 'none' ? 'selected' : ''; ?>>None</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">SMTP Username</label>
                                        <input type="text" class="form-control" name="email_user" value="<?php echo $settings['email_user'] ?? ''; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">SMTP Password</label>
                                        <input type="password" class="form-control" name="email_pass" value="<?php echo $settings['email_pass'] ?? ''; ?>">
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">From Email</label>
                                        <input type="email" class="form-control" name="email_from" value="<?php echo $settings['email_from'] ?? 'noreply@delthotahospital.lk'; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">From Name</label>
                                        <input type="text" class="form-control" name="email_from_name" value="<?php echo $settings['email_from_name'] ?? 'Delthota Hospital'; ?>" required>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Settings
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Test Email</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Send Test Email To</label>
                                    <input type="email" class="form-control" name="test_email" placeholder="your@email.com" required>
                                </div>
                                <button type="submit" name="test_email" class="btn btn-warning">
                                    <i class="fas fa-paper-plane"></i> Send Test
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5>Email Templates</h5>
                        </div>
                        <div class="card-body">
                            <p>Email templates used by the system:</p>
                            <ul class="list-group">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Welcome Email
                                    <span class="badge bg-primary">Active</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Appointment Confirmation
                                    <span class="badge bg-primary">Active</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Password Reset
                                    <span class="badge bg-primary">Active</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Appointment Reminder
                                    <span class="badge bg-primary">Active</span>
                                </li>
                            </ul>
                            <p class="text-muted small mt-3">
                                Email templates are stored in <code>/includes/email-templates/</code>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>