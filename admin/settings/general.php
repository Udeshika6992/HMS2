<?php
$page_title = 'General Settings';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get current settings from database
$settings = [];
$sql = "SELECT * FROM settings";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Default settings if not found
$default_settings = [
    'site_name' => 'Delthota Divisional Hospital',
    'site_email' => 'info@delthotahospital.lk',
    'site_phone' => '+94 81 123 4567',
    'site_address' => 'Delthota Road, Delthota, Sri Lanka',
    'emergency_phone' => '1990',
    'working_hours' => 'Mon-Fri: 8:00 AM - 8:00 PM, Sat-Sun: 9:00 AM - 5:00 PM',
    'about_hospital' => 'Delthota Divisional Hospital is committed to providing quality healthcare services to our community with compassion and excellence.',
    'facebook_url' => 'https://facebook.com/delthotahospital',
    'twitter_url' => 'https://twitter.com/delthotahospital',
    'instagram_url' => 'https://instagram.com/delthotahospital',
    'linkedin_url' => 'https://linkedin.com/company/delthotahospital',
    'currency' => 'LKR',
    'timezone' => 'Asia/Colombo',
    'date_format' => 'd/m/Y',
    'time_format' => 'h:i A'
];

// Merge with defaults
foreach ($default_settings as $key => $value) {
    if (!isset($settings[$key])) {
        $settings[$key] = $value;
    }
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['save_settings'])) {
        // General Information
        $site_name = sanitize($_POST['site_name']);
        $site_email = sanitize($_POST['site_email']);
        $site_phone = sanitize($_POST['site_phone']);
        $site_address = sanitize($_POST['site_address']);
        $emergency_phone = sanitize($_POST['emergency_phone']);
        $working_hours = sanitize($_POST['working_hours']);
        $about_hospital = sanitize($_POST['about_hospital']);
        
        // Social Media
        $facebook_url = sanitize($_POST['facebook_url']);
        $twitter_url = sanitize($_POST['twitter_url']);
        $instagram_url = sanitize($_POST['instagram_url']);
        $linkedin_url = sanitize($_POST['linkedin_url']);
        
        // System Settings
        $currency = sanitize($_POST['currency']);
        $timezone = sanitize($_POST['timezone']);
        $date_format = sanitize($_POST['date_format']);
        $time_format = sanitize($_POST['time_format']);
        
        // Validation
        if (empty($site_name) || empty($site_email)) {
            $error = 'Hospital name and email are required fields.';
        } elseif (!filter_var($site_email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            // Update settings in database
            $updates = [
                'site_name' => $site_name,
                'site_email' => $site_email,
                'site_phone' => $site_phone,
                'site_address' => $site_address,
                'emergency_phone' => $emergency_phone,
                'working_hours' => $working_hours,
                'about_hospital' => $about_hospital,
                'facebook_url' => $facebook_url,
                'twitter_url' => $twitter_url,
                'instagram_url' => $instagram_url,
                'linkedin_url' => $linkedin_url,
                'currency' => $currency,
                'timezone' => $timezone,
                'date_format' => $date_format,
                'time_format' => $time_format
            ];
            
            $success_count = 0;
            foreach ($updates as $key => $value) {
                // Check if setting exists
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
                logActivity($_SESSION['user_id'], "Updated general settings");
                $success = 'Settings saved successfully!';
                
                // Refresh settings
                $settings = [];
                $result = mysqli_query($conn, "SELECT * FROM settings");
                while ($row = mysqli_fetch_assoc($result)) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
                foreach ($default_settings as $key => $value) {
                    if (!isset($settings[$key])) {
                        $settings[$key] = $value;
                    }
                }
            } else {
                $error = 'No changes were made.';
            }
        }
    }
    
    if (isset($_POST['upload_logo'])) {
        // Handle logo upload
        if (isset($_FILES['hospital_logo']) && $_FILES['hospital_logo']['error'] == 0) {
            $target_dir = '../../assets/images/';
            $file_extension = strtolower(pathinfo($_FILES['hospital_logo']['name'], PATHINFO_EXTENSION));
            $filename = 'hospital_logo_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $filename;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'svg'];
            if (in_array($file_extension, $allowed_types)) {
                if ($_FILES['hospital_logo']['size'] <= 2000000) { // 2MB max
                    if (move_uploaded_file($_FILES['hospital_logo']['tmp_name'], $target_file)) {
                        // Update logo in settings
                        $check = mysqli_query($conn, "SELECT id FROM settings WHERE setting_key = 'hospital_logo'");
                        if (mysqli_num_rows($check) > 0) {
                            $sql = "UPDATE settings SET setting_value = '$filename' WHERE setting_key = 'hospital_logo'";
                        } else {
                            $sql = "INSERT INTO settings (setting_key, setting_value, setting_type) VALUES ('hospital_logo', '$filename', 'text')";
                        }
                        if (mysqli_query($conn, $sql)) {
                            $success = 'Logo uploaded successfully!';
                        }
                    } else {
                        $error = 'Failed to upload logo.';
                    }
                } else {
                    $error = 'Logo size must be less than 2MB.';
                }
            } else {
                $error = 'Only JPG, JPEG, PNG, GIF & SVG files are allowed.';
            }
        } else {
            $error = 'Please select a logo file.';
        }
    }
}

// Timezone options
$timezones = [
    'Asia/Colombo' => 'Sri Lanka Time',
    'Asia/Kolkata' => 'India Time',
    'Asia/Dubai' => 'UAE Time',
    'Asia/Singapore' => 'Singapore Time',
    'UTC' => 'UTC',
    'America/New_York' => 'US Eastern Time',
    'Europe/London' => 'UK Time'
];

// Date format options
$date_formats = [
    'd/m/Y' => 'DD/MM/YYYY (31/12/2025)',
    'm/d/Y' => 'MM/DD/YYYY (12/31/2025)',
    'Y-m-d' => 'YYYY-MM-DD (2025-12-31)',
    'd M Y' => 'DD Mon YYYY (31 Dec 2025)',
    'M d, Y' => 'Mon DD, YYYY (Dec 31, 2025)'
];

// Time format options
$time_formats = [
    'h:i A' => '12-hour (02:30 PM)',
    'H:i' => '24-hour (14:30)'
];
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<!-- Custom CSS for Settings Page -->
<style>
:root {
    --primary: #4361ee;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --dark: #1e293b;
    --light: #f8fafc;
}

.settings-container {
    background: #f1f5f9;
    min-height: 100vh;
    padding: 20px;
}

.settings-header {
    background: white;
    border-radius: 15px;
    padding: 20px 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.settings-header h1 {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--dark);
}

.settings-header h1 i {
    color: var(--primary);
    margin-right: 10px;
}

.breadcrumb {
    margin: 0;
    background: none;
    padding: 0;
}

.settings-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
}

.settings-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 25px;
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 18px 25px;
    font-weight: 600;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header i {
    font-size: 1.3rem;
}

.card-body {
    padding: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--dark);
    font-size: 0.9rem;
}

.form-group label i {
    color: var(--primary);
    width: 20px;
    margin-right: 5px;
}

.form-control, .form-select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s;
}

.form-control:focus, .form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    outline: none;
}

textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-text {
    font-size: 0.8rem;
    color: #64748b;
    margin-top: 5px;
}

.btn-save {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-save i {
    font-size: 1.1rem;
}

.logo-upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    margin-bottom: 20px;
    transition: all 0.3s;
}

.logo-upload-area:hover {
    border-color: var(--primary);
    background: #f8fafc;
}

.logo-preview {
    max-width: 200px;
    max-height: 100px;
    margin: 15px auto;
    display: block;
}

.current-logo {
    background: #f1f5f9;
    padding: 15px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 20px;
}

.current-logo img {
    max-width: 150px;
    max-height: 60px;
    object-fit: contain;
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.alert i {
    font-size: 1.2rem;
}

.info-box {
    background: #f1f5f9;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
}

.info-box h6 {
    margin: 0 0 10px 0;
    color: var(--dark);
    font-weight: 600;
}

.info-box p {
    margin: 5px 0;
    color: #475569;
    font-size: 0.9rem;
}

.info-box i {
    color: var(--primary);
    width: 20px;
    margin-right: 5px;
}

@media (max-width: 768px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="settings-container">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../../includes/sidebar.php'; ?>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Page Header -->
                <div class="settings-header">
                    <div>
                        <h1>
                            <i class="fas fa-cog"></i>
                            General Settings
                        </h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="index.php">Settings</a></li>
                                <li class="breadcrumb-item active" aria-current="page">General</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="../dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <!-- Settings Grid -->
                <div class="settings-grid">
                    <!-- Left Column - Main Settings -->
                    <div>
                        <!-- General Information -->
                        <div class="settings-card">
                            <div class="card-header">
                                <i class="fas fa-hospital"></i>
                                Hospital Information
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div class="form-group">
                                        <label>
                                            <i class="fas fa-building"></i>
                                            Hospital Name *
                                        </label>
                                        <input type="text" class="form-control" name="site_name" 
                                               value="<?php echo htmlspecialchars($settings['site_name']); ?>" required>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-envelope"></i>
                                                Email Address *
                                            </label>
                                            <input type="email" class="form-control" name="site_email" 
                                                   value="<?php echo htmlspecialchars($settings['site_email']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-phone"></i>
                                                Phone Number
                                            </label>
                                            <input type="text" class="form-control" name="site_phone" 
                                                   value="<?php echo htmlspecialchars($settings['site_phone']); ?>">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-ambulance"></i>
                                                Emergency Phone
                                            </label>
                                            <input type="text" class="form-control" name="emergency_phone" 
                                                   value="<?php echo htmlspecialchars($settings['emergency_phone']); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-clock"></i>
                                                Working Hours
                                            </label>
                                            <input type="text" class="form-control" name="working_hours" 
                                                   value="<?php echo htmlspecialchars($settings['working_hours']); ?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>
                                            <i class="fas fa-map-marker-alt"></i>
                                            Address
                                        </label>
                                        <textarea class="form-control" name="site_address"><?php echo htmlspecialchars($settings['site_address']); ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>
                                            <i class="fas fa-info-circle"></i>
                                            About Hospital
                                        </label>
                                        <textarea class="form-control" name="about_hospital"><?php echo htmlspecialchars($settings['about_hospital']); ?></textarea>
                                        <div class="form-text">This will be displayed on the About Us page.</div>
                                    </div>
                                </div>
                            </div>

                        <!-- Social Media Settings -->
                        <div class="settings-card">
                            <div class="card-header">
                                <i class="fas fa-share-alt"></i>
                                Social Media Links
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>
                                        <i class="fab fa-facebook"></i>
                                        Facebook URL
                                    </label>
                                    <input type="url" class="form-control" name="facebook_url" 
                                           value="<?php echo htmlspecialchars($settings['facebook_url']); ?>">
                                </div>

                                <div class="form-group">
                                    <label>
                                        <i class="fab fa-twitter"></i>
                                        Twitter URL
                                    </label>
                                    <input type="url" class="form-control" name="twitter_url" 
                                           value="<?php echo htmlspecialchars($settings['twitter_url']); ?>">
                                </div>

                                <div class="form-group">
                                    <label>
                                        <i class="fab fa-instagram"></i>
                                        Instagram URL
                                    </label>
                                    <input type="url" class="form-control" name="instagram_url" 
                                           value="<?php echo htmlspecialchars($settings['instagram_url']); ?>">
                                </div>

                                <div class="form-group">
                                    <label>
                                        <i class="fab fa-linkedin"></i>
                                        LinkedIn URL
                                    </label>
                                    <input type="url" class="form-control" name="linkedin_url" 
                                           value="<?php echo htmlspecialchars($settings['linkedin_url']); ?>">
                                </div>
                            </div>
                        </div>

                        <!-- System Settings -->
                        <div class="settings-card">
                            <div class="card-header">
                                <i class="fas fa-sliders-h"></i>
                                System Preferences
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>
                                            <i class="fas fa-money-bill"></i>
                                            Currency
                                        </label>
                                        <select class="form-select" name="currency">
                                            <option value="LKR" <?php echo $settings['currency'] == 'LKR' ? 'selected' : ''; ?>>LKR - Sri Lankan Rupee</option>
                                            <option value="USD" <?php echo $settings['currency'] == 'USD' ? 'selected' : ''; ?>>USD - US Dollar</option>
                                            <option value="EUR" <?php echo $settings['currency'] == 'EUR' ? 'selected' : ''; ?>>EUR - Euro</option>
                                            <option value="GBP" <?php echo $settings['currency'] == 'GBP' ? 'selected' : ''; ?>>GBP - British Pound</option>
                                            <option value="INR" <?php echo $settings['currency'] == 'INR' ? 'selected' : ''; ?>>INR - Indian Rupee</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>
                                            <i class="fas fa-globe"></i>
                                            Timezone
                                        </label>
                                        <select class="form-select" name="timezone">
                                            <?php foreach ($timezones as $value => $label): ?>
                                                <option value="<?php echo $value; ?>" <?php echo $settings['timezone'] == $value ? 'selected' : ''; ?>>
                                                    <?php echo $label; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label>
                                            <i class="fas fa-calendar-alt"></i>
                                            Date Format
                                        </label>
                                        <select class="form-select" name="date_format">
                                            <?php foreach ($date_formats as $value => $label): ?>
                                                <option value="<?php echo $value; ?>" <?php echo $settings['date_format'] == $value ? 'selected' : ''; ?>>
                                                    <?php echo $label; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>
                                            <i class="fas fa-clock"></i>
                                            Time Format
                                        </label>
                                        <select class="form-select" name="time_format">
                                            <?php foreach ($time_formats as $value => $label): ?>
                                                <option value="<?php echo $value; ?>" <?php echo $settings['time_format'] == $value ? 'selected' : ''; ?>>
                                                    <?php echo $label; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="text-end mb-4">
                            <button type="submit" name="save_settings" class="btn-save">
                                <i class="fas fa-save"></i>
                                Save All Changes
                            </button>
                        </div>
                    </div>

                    <!-- Right Column - Logo & Info -->
                    <div>
                        <!-- Hospital Logo -->
                        <div class="settings-card">
                            <div class="card-header">
                                <i class="fas fa-image"></i>
                                Hospital Logo
                            </div>
                            <div class="card-body">
                                <form method="POST" action="" enctype="multipart/form-data">
                                    <div class="current-logo">
                                        <p class="text-muted mb-2">Current Logo:</p>
                                        <?php 
                                        $logo = $settings['hospital_logo'] ?? 'logo.png';
                                        $logo_path = '../../assets/images/' . $logo;
                                        if (file_exists($logo_path)): 
                                        ?>
                                            <img src="<?php echo $logo_path; ?>" alt="Hospital Logo">
                                        <?php else: ?>
                                            <div class="text-muted">
                                                <i class="fas fa-hospital fa-3x mb-2"></i>
                                                <p>No logo uploaded</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="logo-upload-area">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                        <h6>Upload New Logo</h6>
                                        <p class="text-muted small mb-3">Click to browse or drag and drop</p>
                                        <input type="file" class="form-control" name="hospital_logo" accept="image/*">
                                        <div class="form-text">Recommended size: 200x60px. Max size: 2MB</div>
                                    </div>

                                    <button type="submit" name="upload_logo" class="btn btn-primary w-100">
                                        <i class="fas fa-upload me-2"></i>Upload Logo
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- System Information -->
                        <div class="settings-card">
                            <div class="card-header">
                                <i class="fas fa-info-circle"></i>
                                System Information
                            </div>
                            <div class="card-body">
                                <div class="info-box">
                                    <h6><i class="fas fa-database"></i> Database Info</h6>
                                    <p><i class="fas fa-server"></i> MySQL: <?php echo mysqli_get_server_info($conn); ?></p>
                                    <p><i class="fas fa-table"></i> Tables: <?php 
                                        $tables = mysqli_query($conn, "SHOW TABLES");
                                        echo mysqli_num_rows($tables);
                                    ?></p>
                                </div>

                                <div class="info-box">
                                    <h6><i class="fas fa-code"></i> System Details</h6>
                                    <p><i class="fab fa-php"></i> PHP Version: <?php echo phpversion(); ?></p>
                                    <p><i class="fas fa-calendar"></i> Date: <?php echo date($settings['date_format']); ?></p>
                                    <p><i class="fas fa-clock"></i> Time: <?php echo date($settings['time_format']); ?></p>
                                </div>

                                <div class="info-box">
                                    <h6><i class="fas fa-users"></i> Statistics</h6>
                                    <p><i class="fas fa-user-md"></i> Doctors: <?php echo countRecords('users', "role = 'doctor'"); ?></p>
                                    <p><i class="fas fa-wheelchair"></i> Patients: <?php echo countRecords('users', "role = 'patient'"); ?></p>
                                    <p><i class="fas fa-calendar-check"></i> Appointments: <?php echo countRecords('appointments'); ?></p>
                                </div>

                                <div class="info-box">
                                    <h6><i class="fas fa-shield-alt"></i> Security</h6>
                                    <p><i class="fas fa-lock"></i> Last Login: <?php echo $_SESSION['last_login'] ?? 'N/A'; ?></p>
                                    <p><i class="fas fa-history"></i> Session Timeout: 30 minutes</p>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="settings-card">
                            <div class="card-header">
                                <i class="fas fa-bolt"></i>
                                Quick Actions
                            </div>
                            <div class="card-body">
                                <a href="backup.php" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fas fa-database me-2"></i>Backup Database
                                </a>
                                <a href="security.php" class="btn btn-outline-success w-100 mb-2">
                                    <i class="fas fa-shield-alt me-2"></i>Security Settings
                                </a>
                                <a href="logs.php" class="btn btn-outline-info w-100 mb-2">
                                    <i class="fas fa-history me-2"></i>Activity Logs
                                </a>
                                <a href="email.php" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-envelope me-2"></i>Email Settings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form> <!-- Close the main form -->
        </main>
    </div>
</div>
</div>

<?php include '../../includes/footer.php'; ?>