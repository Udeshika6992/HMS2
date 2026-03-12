<?php
// Database Configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'hospital_db';

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Set timezone
date_default_timezone_set('Asia/Colombo');

// Site Configuration
define('SITE_URL', 'http://localhost/HMS2/');
define('SITE_NAME', 'Delthota Divisional Hospital');
define('SITE_VERSION', '2.0.0');

// Path Configuration
define('BASE_PATH', '/HMS2/');
define('ADMIN_URL', SITE_URL . 'admin/');
define('DOCTOR_URL', SITE_URL . 'doctor/');
define('PATIENT_URL', SITE_URL . 'patient/');
define('ASSETS_URL', SITE_URL . 'assets/');

// File Upload Configuration
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/HMS2/assets/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

// Pagination Configuration
define('RECORDS_PER_PAGE', 20);

// Date & Time Format Configuration
define('DATE_FORMAT', 'd M Y');
define('DATETIME_FORMAT', 'd M Y h:i A');
define('TIME_FORMAT', 'h:i A');

// Security Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('PASSWORD_MIN_LENGTH', 6);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes in seconds

// Debug Mode (set to false in production)
define('DEBUG_MODE', true);

// Error Reporting (based on debug mode)
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// HELPER FUNCTIONS
// ============================================

// Helper function to get base URL
if (!function_exists('base_url')) {
    function base_url($path = '') {
        return SITE_URL . ltrim($path, '/');
    }
}

// Helper function to get admin URL
if (!function_exists('admin_url')) {
    function admin_url($path = '') {
        return ADMIN_URL . ltrim($path, '/');
    }
}

// Helper function to get doctor URL
if (!function_exists('doctor_url')) {
    function doctor_url($path = '') {
        return DOCTOR_URL . ltrim($path, '/');
    }
}

// Helper function to get patient URL
if (!function_exists('patient_url')) {
    function patient_url($path = '') {
        return PATIENT_URL . ltrim($path, '/');
    }
}

// Helper function to get assets URL
if (!function_exists('assets_url')) {
    function assets_url($path = '') {
        return ASSETS_URL . ltrim($path, '/');
    }
}

// Helper function to redirect
if (!function_exists('redirect')) {
    function redirect($url) {
        header("Location: " . SITE_URL . ltrim($url, '/'));
        exit();
    }
}

// Helper function to check if user is logged in
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}

// Helper function to check user role
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin');
    }
}

if (!function_exists('isDoctor')) {
    function isDoctor() {
        return (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'doctor');
    }
}

if (!function_exists('isPatient')) {
    function isPatient() {
        return (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'patient');
    }
}

// Helper function to get current user ID
if (!function_exists('getCurrentUserId')) {
    function getCurrentUserId() {
        return $_SESSION['user_id'] ?? 0;
    }
}

// Helper function to get current user name
if (!function_exists('getCurrentUserName')) {
    function getCurrentUserName() {
        return $_SESSION['user_name'] ?? 'Guest';
    }
}

// Helper function to sanitize input
if (!function_exists('sanitize')) {
    function sanitize($data) {
        global $conn;
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
    }
}

// Helper function to format date
if (!function_exists('formatDate')) {
    function formatDate($date, $format = DATE_FORMAT) {
        if (empty($date) || $date == '0000-00-00') {
            return 'N/A';
        }
        return date($format, strtotime($date));
    }
}

// Helper function to format datetime
if (!function_exists('formatDateTime')) {
    function formatDateTime($datetime, $format = DATETIME_FORMAT) {
        if (empty($datetime)) {
            return 'N/A';
        }
        return date($format, strtotime($datetime));
    }
}

// Helper function to format time
if (!function_exists('formatTime')) {
    function formatTime($time, $format = TIME_FORMAT) {
        if (empty($time)) {
            return 'N/A';
        }
        return date($format, strtotime($time));
    }
}

// Helper function to get time ago
if (!function_exists('timeAgo')) {
    function timeAgo($datetime) {
        $time = strtotime($datetime);
        $now = time();
        $diff = $now - $time;
        
        if ($diff < 60) {
            return $diff . ' seconds ago';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return formatDate($time);
        }
    }
}

// Helper function to generate CSRF token
if (!function_exists('generateCSRFToken')) {
    function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

// Helper function to verify CSRF token
if (!function_exists('verifyCSRFToken')) {
    function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

// Helper function to display flash messages
if (!function_exists('displayMessage')) {
    function displayMessage() {
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    ' . $_SESSION['success'] . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    ' . $_SESSION['error'] . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
            unset($_SESSION['error']);
        }
    }
}

// Helper function to count records
if (!function_exists('countRecords')) {
    function countRecords($table, $condition = '') {
        global $conn;
        $table = mysqli_real_escape_string($conn, $table);
        $sql = "SELECT COUNT(*) as total FROM $table";
        if (!empty($condition)) {
            $sql .= " WHERE $condition";
        }
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            return $row['total'];
        }
        return 0;
    }
}

// Helper function to upload file
if (!function_exists('uploadFile')) {
    function uploadFile($file, $target_dir, $allowed_types = null) {
        if ($allowed_types === null) {
            $allowed_types = ALLOWED_EXTENSIONS;
        }
        
        $target_file = $target_dir . basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Generate unique filename
        $filename = time() . '_' . uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $filename;
        
        // Check file size
        if ($file["size"] > MAX_FILE_SIZE) {
            return ['success' => false, 'message' => 'File too large. Maximum size is ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB'];
        }
        
        // Check file type
        if (!in_array($imageFileType, $allowed_types)) {
            return ['success' => false, 'message' => 'File type not allowed. Allowed types: ' . implode(', ', $allowed_types)];
        }
        
        // Upload file
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return ['success' => true, 'filename' => $filename];
        } else {
            return ['success' => false, 'message' => 'Error uploading file'];
        }
    }
}

// Helper function to create notification
if (!function_exists('createNotification')) {
    function createNotification($user_id, $title, $message, $type = 'system') {
        global $conn;
        $user_id = (int)$user_id;
        $title = mysqli_real_escape_string($conn, $title);
        $message = mysqli_real_escape_string($conn, $message);
        $type = mysqli_real_escape_string($conn, $type);
        
        $sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                VALUES ($user_id, '$title', '$message', '$type', NOW())";
        return mysqli_query($conn, $sql);
    }
}

// Helper function to log activity
if (!function_exists('logActivity')) {
    function logActivity($user_id, $action) {
        global $conn;
        $user_id = (int)$user_id;
        $action = mysqli_real_escape_string($conn, $action);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $sql = "INSERT INTO activity_logs (user_id, action, ip_address, user_agent, created_at) 
                VALUES ($user_id, '$action', '$ip', '$user_agent', NOW())";
        return mysqli_query($conn, $sql);
    }
}

// Helper function to get user details
if (!function_exists('getUserDetails')) {
    function getUserDetails($user_id) {
        global $conn;
        $user_id = (int)$user_id;
        $sql = "SELECT * FROM users WHERE id = $user_id";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
}

// ... continue with other functions using the same pattern
?>