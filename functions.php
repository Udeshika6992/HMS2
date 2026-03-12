<?php
// Include config
require_once 'config.php';

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Display success/error messages
function displayMessage() {
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                ' . htmlspecialchars($_SESSION['success']) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                ' . htmlspecialchars($_SESSION['error']) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['info'])) {
        echo '<div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                ' . htmlspecialchars($_SESSION['info']) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['info']);
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user role
function isAdmin() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin');
}

function isDoctor() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'doctor');
}

function isPatient() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'patient');
}

// Get user details
function getUserDetails($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get all doctors
function getAllDoctors() {
    global $conn;
    $sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about 
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            WHERE u.role = 'doctor' AND u.is_active = 1 
            ORDER BY u.full_name ASC";
    $result = mysqli_query($conn, $sql);
    $doctors = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $doctors[] = $row;
        }
    }
    return $doctors;
}

// Get featured doctors
function getFeaturedDoctors($limit = 6) {
    global $conn;
    $limit = (int)$limit;
    $sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about 
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            WHERE u.role = 'doctor' AND u.is_active = 1 
            ORDER BY d.experience DESC 
            LIMIT ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $doctors = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $doctors[] = $row;
        }
    }
    return $doctors;
}

// Get single doctor details
function getDoctorById($doctor_id) {
    global $conn;
    $doctor_id = (int)$doctor_id;
    $sql = "SELECT u.*, d.*, dep.name as department_name, dep.description as department_description
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            LEFT JOIN departments dep ON d.department_id = dep.id
            WHERE u.id = ? AND u.role = 'doctor' AND u.is_active = 1";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "i", $doctor_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get patient details
function getPatientDetails($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    $sql = "SELECT u.*, p.blood_group, p.emergency_contact, p.date_of_birth, p.gender, 
                   TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age
            FROM users u 
            JOIN patients p ON u.id = p.user_id 
            WHERE u.id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get doctor details
function getDoctorDetails($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    $sql = "SELECT u.*, d.*, dep.name as department_name 
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            LEFT JOIN departments dep ON d.department_id = dep.id
            WHERE u.id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get all services/departments
function getAllServices() {
    global $conn;
    $sql = "SELECT * FROM departments ORDER BY name ASC";
    $result = mysqli_query($conn, $sql);
    $services = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $services[] = $row;
        }
    }
    return $services;
}

// Get service by ID
function getServiceById($service_id) {
    global $conn;
    $service_id = (int)$service_id;
    $sql = "SELECT d.*, u.full_name as head_doctor_name 
            FROM departments d 
            LEFT JOIN users u ON d.head_doctor_id = u.id 
            WHERE d.id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "i", $service_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get doctors by department
function getDoctorsByDepartment($department_id) {
    global $conn;
    $department_id = (int)$department_id;
    $sql = "SELECT u.*, d.specialization, d.qualification, d.experience 
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            WHERE u.role = 'doctor' AND u.is_active = 1 AND d.department_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $department_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $doctors = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $doctors[] = $row;
        }
    }
    return $doctors;
}

// Get gallery images
function getGalleryImages($limit = 20) {
    global $conn;
    $limit = (int)$limit;
    $sql = "SELECT * FROM gallery ORDER BY created_at DESC LIMIT ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $images = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $images[] = $row;
        }
    }
    return $images;
}

// Get FAQs
function getFAQs() {
    global $conn;
    $sql = "SELECT * FROM faq ORDER BY display_order ASC, created_at DESC";
    $result = mysqli_query($conn, $sql);
    $faqs = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $faqs[] = $row;
        }
    }
    return $faqs;
}

// Get all blog posts
function getAllBlogPosts($limit = null) {
    global $conn;
    $sql = "SELECT b.*, u.full_name as author_name 
            FROM blog_posts b 
            JOIN users u ON b.author_id = u.id 
            WHERE b.status = 'published' 
            ORDER BY b.created_at DESC";
    if ($limit) {
        $limit = (int)$limit;
        $sql .= " LIMIT $limit";
    }
    $result = mysqli_query($conn, $sql);
    $posts = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $posts[] = $row;
        }
    }
    return $posts;
}

// Get latest blog posts
function getLatestBlogPosts($limit = 3) {
    return getAllBlogPosts($limit);
}

// Get single blog post
function getBlogPostById($post_id) {
    global $conn;
    $post_id = (int)$post_id;
    $sql = "SELECT b.*, u.full_name as author_name 
            FROM blog_posts b 
            JOIN users u ON b.author_id = u.id 
            WHERE b.id = ? AND b.status = 'published'";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "i", $post_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get related blog posts
function getRelatedBlogPosts($post_id, $category, $limit = 3) {
    global $conn;
    $post_id = (int)$post_id;
    $limit = (int)$limit;
    $category = mysqli_real_escape_string($conn, $category);
    
    $sql = "SELECT * FROM blog_posts 
            WHERE id != ? AND category = ? AND status = 'published' 
            ORDER BY created_at DESC 
            LIMIT ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "isi", $post_id, $category, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $posts = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $posts[] = $row;
        }
    }
    return $posts;
}

// Get testimonials
function getTestimonials($limit = 10) {
    global $conn;
    $limit = (int)$limit;
    $sql = "SELECT f.*, u.full_name, u.profile_image 
            FROM feedback f 
            JOIN users u ON f.patient_id = u.id 
            WHERE f.rating >= 4 
            ORDER BY f.created_at DESC 
            LIMIT ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $testimonials = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $testimonials[] = $row;
        }
    }
    return $testimonials;
}

// Submit contact form
function submitContactForm($name, $email, $phone, $subject, $message) {
    global $conn;
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $phone = mysqli_real_escape_string($conn, $phone);
    $subject = mysqli_real_escape_string($conn, $subject);
    $message = mysqli_real_escape_string($conn, $message);
    
    $sql = "INSERT INTO contact_messages (name, email, phone, subject, message, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $subject, $message);
    return mysqli_stmt_execute($stmt);
}

// Get privacy policy
function getPrivacyPolicy() {
    global $conn;
    $sql = "SELECT * FROM site_content WHERE page = 'privacy-policy' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get terms and conditions
function getTermsConditions() {
    global $conn;
    $sql = "SELECT * FROM site_content WHERE page = 'terms' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get doctor availability
function getDoctorAvailability($doctor_id) {
    global $conn;
    $doctor_id = (int)$doctor_id;
    $sql = "SELECT * FROM doctors WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $doctor_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $doctor = mysqli_fetch_assoc($result);
    
    $availability = [];
    if ($doctor && isset($doctor['available_days']) && $doctor['available_days']) {
        $days = explode(',', $doctor['available_days']);
        foreach ($days as $day) {
            $availability[] = [
                'day' => trim($day),
                'start' => $doctor['available_time_start'],
                'end' => $doctor['available_time_end']
            ];
        }
    }
    return $availability;
}

// Get available time slots for a specific date
function getAvailableTimeSlots($doctor_id, $date) {
    global $conn;
    $doctor_id = (int)$doctor_id;
    $date = mysqli_real_escape_string($conn, $date);
    
    // Get doctor's availability
    $sql = "SELECT available_time_start, available_time_end FROM doctors WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $doctor_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $doctor = mysqli_fetch_assoc($result);
    
    if (!$doctor) {
        return [];
    }
    
    // Get booked appointments for that date
    $sql = "SELECT appointment_time FROM appointments 
            WHERE doctor_id = ? AND appointment_date = ? 
            AND status IN ('pending', 'confirmed')";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "is", $doctor_id, $date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $booked_slots = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $booked_slots[] = $row['appointment_time'];
        }
    }
    
    // Generate available slots (30-minute intervals)
    $start = strtotime($doctor['available_time_start']);
    $end = strtotime($doctor['available_time_end']);
    $slots = [];
    
    for ($time = $start; $time < $end; $time = strtotime('+30 minutes', $time)) {
        $slot = date('H:i:s', $time);
        if (!in_array($slot, $booked_slots)) {
            $slots[] = date('h:i A', $time);
        }
    }
    
    return $slots;
}

// Get appointments
function getAppointments($user_id, $role) {
    global $conn;
    $user_id = (int)$user_id;
    $appointments = [];
    
    if ($role == 'patient') {
        $sql = "SELECT a.*, u.full_name as doctor_name, u.id as doctor_id 
                FROM appointments a 
                JOIN users u ON a.doctor_id = u.id 
                WHERE a.patient_id = ? 
                ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return [];
        mysqli_stmt_bind_param($stmt, "i", $user_id);
    } elseif ($role == 'doctor') {
        $sql = "SELECT a.*, u.full_name as patient_name 
                FROM appointments a 
                JOIN users u ON a.patient_id = u.id 
                WHERE a.doctor_id = ? 
                ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return [];
        mysqli_stmt_bind_param($stmt, "i", $user_id);
    } else {
        $sql = "SELECT a.*, 
                       doc.full_name as doctor_name, 
                       pat.full_name as patient_name 
                FROM appointments a 
                JOIN users doc ON a.doctor_id = doc.id 
                JOIN users pat ON a.patient_id = pat.id 
                ORDER BY a.appointment_date DESC";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return [];
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $appointments[] = $row;
        }
    }
    return $appointments;
}

// Get today's appointments for doctor
function getTodayAppointments($doctor_id) {
    global $conn;
    $doctor_id = (int)$doctor_id;
    $today = date('Y-m-d');
    
    $sql = "SELECT a.*, u.full_name as patient_name 
            FROM appointments a 
            JOIN users u ON a.patient_id = u.id 
            WHERE a.doctor_id = ? AND a.appointment_date = ?
            ORDER BY a.appointment_time ASC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "is", $doctor_id, $today);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $appointments = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $appointments[] = $row;
        }
    }
    return $appointments;
}

// Get patient medical records
function getMedicalRecords($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT mr.*, u.full_name as doctor_name 
            FROM medical_records mr 
            JOIN users u ON mr.doctor_id = u.id 
            WHERE mr.patient_id = ? 
            ORDER BY mr.record_date DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $records = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $records[] = $row;
        }
    }
    return $records;
}

// Get patient progress data
function getPatientProgress($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT * FROM patient_progress 
            WHERE patient_id = ? 
            ORDER BY recorded_date ASC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $progress = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $progress[] = $row;
        }
    }
    return $progress;
}

// Get patient prescriptions
function getPrescriptions($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT p.*, u.full_name as doctor_name 
            FROM prescriptions p 
            JOIN users u ON p.doctor_id = u.id 
            WHERE p.patient_id = ? 
            ORDER BY p.prescribed_date DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $prescriptions = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $prescriptions[] = $row;
        }
    }
    return $prescriptions;
}

// Count total records
function countRecords($table, $condition = '') {
    global $conn;
    $table = mysqli_real_escape_string($conn, $table);
    $sql = "SELECT COUNT(*) as total FROM $table";
    if ($condition != '') {
        $sql .= " WHERE $condition";
    }
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}

// Sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Format date
function formatDate($date, $format = 'd M Y') {
    if ($date && $date != '0000-00-00' && $date != '') {
        return date($format, strtotime($date));
    }
    return '';
}

// Format time
function formatTime($time, $format = 'h:i A') {
    if ($time && $time != '') {
        return date($format, strtotime($time));
    }
    return '';
}

// Get age from date of birth
function getAge($dob) {
    if ($dob && $dob != '0000-00-00' && $dob != '') {
        $birthDate = new DateTime($dob);
        $today = new DateTime('today');
        $age = $birthDate->diff($today)->y;
        return $age;
    }
    return 0;
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Check if table exists
function tableExists($table_name) {
    global $conn;
    $table_name = mysqli_real_escape_string($conn, $table_name);
    $sql = "SHOW TABLES LIKE '$table_name'";
    $result = mysqli_query($conn, $sql);
    return mysqli_num_rows($result) > 0;
}

// Get user by email
function getUserByEmail($email) {
    global $conn;
    $email = mysqli_real_escape_string($conn, $email);
    $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get user by username
function getUserByUsername($username) {
    global $conn;
    $username = mysqli_real_escape_string($conn, $username);
    $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Update last login
function updateLastLogin($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    return mysqli_stmt_execute($stmt);
}

// Log activity
function logActivity($user_id, $action) {
    global $conn;
    $user_id = (int)$user_id;
    $action = mysqli_real_escape_string($conn, $action);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $sql = "INSERT INTO activity_logs (user_id, action, ip_address, user_agent, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "isss", $user_id, $action, $ip, $user_agent);
    return mysqli_stmt_execute($stmt);
}

// Get unread notifications count
function getUnreadNotificationsCount($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return 0;
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return (int)($row['count'] ?? 0);
    }
    return 0;
}

// Get notifications
function getNotifications($user_id, $limit = 10) {
    global $conn;
    $user_id = (int)$user_id;
    $limit = (int)$limit;
    
    $sql = "SELECT * FROM notifications 
            WHERE user_id = ? 
            ORDER BY created_at DESC 
            LIMIT ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $notifications = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $notifications[] = $row;
        }
    }
    return $notifications;
}

// Create notification
function createNotification($user_id, $title, $message, $type = 'system') {
    global $conn;
    $user_id = (int)$user_id;
    $title = mysqli_real_escape_string($conn, $title);
    $message = mysqli_real_escape_string($conn, $message);
    $type = mysqli_real_escape_string($conn, $type);
    
    $sql = "INSERT INTO notifications (user_id, title, message, type, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "isss", $user_id, $title, $message, $type);
    return mysqli_stmt_execute($stmt);
}

// Mark notification as read
function markNotificationAsRead($notification_id, $user_id) {
    global $conn;
    $notification_id = (int)$notification_id;
    $user_id = (int)$user_id;
    
    $sql = "UPDATE notifications SET is_read = 1 
            WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "ii", $notification_id, $user_id);
    return mysqli_stmt_execute($stmt);
}

// Mark all notifications as read
function markAllNotificationsAsRead($user_id) {
    global $conn;
    $user_id = (int)$user_id;
    
    $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    return mysqli_stmt_execute($stmt);
}

// Upload file
function uploadFile($file, $target_dir, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf']) {
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $filename = time() . '_' . basename($file["name"]);
    $target_file = $target_dir . $filename;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check file size (5MB max)
    if ($file["size"] > 5000000) {
        return ['success' => false, 'message' => 'File too large (max 5MB)'];
    }
    
    // Allow certain file formats
    if (!in_array($imageFileType, $allowed_types)) {
        return ['success' => false, 'message' => 'File type not allowed. Allowed: ' . implode(', ', $allowed_types)];
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ['success' => true, 'filename' => $filename];
    } else {
        return ['success' => false, 'message' => 'Error uploading file'];
    }
}

// Generate random password
function generateRandomPassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

// Send email (placeholder - implement with PHPMailer or mail())
function sendEmail($to, $subject, $message) {
    // Implement your email sending logic here
    // For now, just log it
    error_log("Email to: $to, Subject: $subject");
    return true;
}

// Get month name
function getMonthName($month) {
    $months = [
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December'
    ];
    return $months[(int)$month] ?? '';
}

// Get day name
function getDayName($day) {
    $days = [
        'Mon' => 'Monday',
        'Tue' => 'Tuesday',
        'Wed' => 'Wednesday',
        'Thu' => 'Thursday',
        'Fri' => 'Friday',
        'Sat' => 'Saturday',
        'Sun' => 'Sunday'
    ];
    return $days[$day] ?? $day;
}

// Format currency
function formatCurrency($amount) {
    return 'LKR ' . number_format((float)$amount, 2);
}

// Truncate text
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

// Get time ago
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
        return date('d M Y', $time);
    }
}

// Check if string is JSON
function isJson($string) {
    json_decode($string);
    return (json_last_error() == JSON_ERROR_NONE);
}

// Get file extension
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

// Create directory if not exists
function createDirectory($path) {
    if (!file_exists($path)) {
        return mkdir($path, 0777, true);
    }
    return true;
}

// Delete file
function deleteFile($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

// Get file size in readable format
function getFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}

// Validate date
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Get current financial year
function getFinancialYear() {
    $currentMonth = date('m');
    $currentYear = date('Y');
    
    if ($currentMonth >= 4) {
        return $currentYear . '-' . ($currentYear + 1);
    } else {
        return ($currentYear - 1) . '-' . $currentYear;
    }
}

// Generate unique filename
function generateUniqueFilename($original_name) {
    $ext = pathinfo($original_name, PATHINFO_EXTENSION);
    return time() . '_' . uniqid() . '.' . $ext;
}

// Check if request is AJAX
function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

// Get client IP address
function getClientIP() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

// Get browser language
function getBrowserLanguage() {
    if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
        $langs = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
        return substr($langs[0], 0, 2);
    }
    return 'en';
}

// Convert to slug
function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Generate random string
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// ========== PROGRESS TRACKING FUNCTIONS ==========

/**
 * Get patient progress data for charts
 */
function getPatientProgressData($patient_id, $metric, $days = 30) {
    global $conn;
    
    $patient_id = (int)$patient_id;
    $days = (int)$days;
    $metric = preg_replace('/[^a-zA-Z0-9_]/', '', $metric); // Sanitize metric name
    $start_date = date('Y-m-d', strtotime("-$days days"));
    
    $sql = "SELECT recorded_date, $metric as value 
            FROM patient_progress 
            WHERE patient_id = ? 
            AND recorded_date >= ?
            AND $metric IS NOT NULL
            ORDER BY recorded_date ASC";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return ['labels' => [], 'values' => []];
    mysqli_stmt_bind_param($stmt, "is", $patient_id, $start_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $data = [
        'labels' => [],
        'values' => []
    ];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $data['labels'][] = date('d M', strtotime($row['recorded_date']));
        $data['values'][] = (float)$row['value'];
    }
    
    return $data;
}

/**
 * Calculate health score based on various metrics
 */
function calculateHealthScore($patient_id) {
    global $conn;
    
    $patient_id = (int)$patient_id;
    $score = 100;
    $factors = [];
    
    // Get latest readings
    $sql = "SELECT * FROM patient_progress 
            WHERE patient_id = ? 
            ORDER BY recorded_date DESC LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return ['score' => 0, 'factors' => [], 'status' => 'Unknown', 'color' => '#6c757d'];
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $latest = mysqli_fetch_assoc($result);
    
    if ($latest) {
        // Check blood pressure
        if (!empty($latest['blood_pressure_systolic'])) {
            if ($latest['blood_pressure_systolic'] > 140) {
                $score -= 15;
                $factors[] = 'High blood pressure';
            } elseif ($latest['blood_pressure_systolic'] > 130) {
                $score -= 10;
                $factors[] = 'Elevated blood pressure';
            }
        }
        
        // Check heart rate
        if (!empty($latest['heart_rate']) && $latest['heart_rate'] > 0) {
            if ($latest['heart_rate'] > 100 || $latest['heart_rate'] < 60) {
                $score -= 10;
                $factors[] = 'Abnormal heart rate';
            }
        }
        
        // Check blood sugar
        if (!empty($latest['blood_sugar'])) {
            if ($latest['blood_sugar'] > 180) {
                $score -= 15;
                $factors[] = 'High blood sugar';
            } elseif ($latest['blood_sugar'] > 140) {
                $score -= 10;
                $factors[] = 'Elevated blood sugar';
            }
        }
        
        // Check oxygen saturation
        if (!empty($latest['oxygen_saturation']) && $latest['oxygen_saturation'] > 0) {
            if ($latest['oxygen_saturation'] < 95) {
                $score -= 10;
                $factors[] = 'Low oxygen saturation';
            }
        }
    }
    
    // Check medication adherence (last 7 days)
    $med_sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN taken = 1 THEN 1 ELSE 0 END) as taken
                FROM medication_tracker
                WHERE patient_id = ? 
                AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
    $med_stmt = mysqli_prepare($conn, $med_sql);
    if ($med_stmt) {
        mysqli_stmt_bind_param($med_stmt, "i", $patient_id);
        mysqli_stmt_execute($med_stmt);
        $med_result = mysqli_stmt_get_result($med_stmt);
        $med = mysqli_fetch_assoc($med_result);
        
        if ($med && $med['total'] > 0) {
            $adherence = ($med['taken'] / $med['total']) * 100;
            if ($adherence < 80) {
                $score -= 15;
                $factors[] = 'Low medication adherence (' . round($adherence) . '%)';
            } elseif ($adherence < 95) {
                $score -= 5;
                $factors[] = 'Moderate medication adherence';
            }
        }
    }
    
    // Check symptom severity (last 7 days)
    $sym_sql = "SELECT COUNT(*) as severe_count FROM symptom_tracker 
                WHERE patient_id = ? 
                AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                AND severity = 'severe'";
    $sym_stmt = mysqli_prepare($conn, $sym_sql);
    if ($sym_stmt) {
        mysqli_stmt_bind_param($sym_stmt, "i", $patient_id);
        mysqli_stmt_execute($sym_stmt);
        $sym_result = mysqli_stmt_get_result($sym_stmt);
        $sym = mysqli_fetch_assoc($sym_result);
        
        if ($sym && $sym['severe_count'] > 0) {
            $score -= ($sym['severe_count'] * 5);
            $factors[] = $sym['severe_count'] . ' severe symptom(s) reported';
        }
    }
    
    // Check exercise consistency
    $ex_sql = "SELECT COUNT(*) as exercise_days FROM patient_progress 
               WHERE patient_id = ? 
               AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
               AND exercise_minutes > 0";
    $ex_stmt = mysqli_prepare($conn, $ex_sql);
    if ($ex_stmt) {
        mysqli_stmt_bind_param($ex_stmt, "i", $patient_id);
        mysqli_stmt_execute($ex_stmt);
        $ex_result = mysqli_stmt_get_result($ex_stmt);
        $ex = mysqli_fetch_assoc($ex_result);
        
        if ($ex && $ex['exercise_days'] < 3) {
            $score -= 10;
            $factors[] = 'Low exercise frequency';
        } else {
            $score += 5;
        }
    }
    
    // Check sleep
    $sleep_sql = "SELECT AVG(sleep_hours) as avg_sleep FROM patient_progress 
                  WHERE patient_id = ? 
                  AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                  AND sleep_hours > 0";
    $sleep_stmt = mysqli_prepare($conn, $sleep_sql);
    if ($sleep_stmt) {
        mysqli_stmt_bind_param($sleep_stmt, "i", $patient_id);
        mysqli_stmt_execute($sleep_stmt);
        $sleep_result = mysqli_stmt_get_result($sleep_stmt);
        $sleep = mysqli_fetch_assoc($sleep_result);
        
        if ($sleep && $sleep['avg_sleep'] < 7) {
            $score -= 10;
            $factors[] = 'Insufficient sleep (avg ' . round($sleep['avg_sleep'], 1) . ' hrs)';
        } elseif ($sleep && $sleep['avg_sleep'] > 9) {
            $score -= 5;
            $factors[] = 'Excessive sleep';
        }
    }
    
    return [
        'score' => max(0, min(100, $score)),
        'factors' => $factors,
        'status' => $score >= 80 ? 'Good' : ($score >= 60 ? 'Fair' : 'Needs Attention'),
        'color' => $score >= 80 ? '#10b981' : ($score >= 60 ? '#f59e0b' : '#ef4444')
    ];
}

/**
 * Get unread health alerts count
 */
function getUnreadAlertsCount($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT COUNT(*) as count FROM health_alerts 
            WHERE patient_id = ? 
            AND is_read = 0 
            AND is_dismissed = 0";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return 0;
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    
    return (int)($row['count'] ?? 0);
}

/**
 * Get active health goals
 */
function getActiveGoals($patient_id, $limit = null) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT * FROM health_goals 
            WHERE patient_id = ? 
            AND status = 'active'
            ORDER BY target_date ASC";
    
    if ($limit) {
        $limit = (int)$limit;
        $sql .= " LIMIT ?";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return [];
        mysqli_stmt_bind_param($stmt, "ii", $patient_id, $limit);
    } else {
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return [];
        mysqli_stmt_bind_param($stmt, "i", $patient_id);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $goals = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $goals[] = $row;
    }
    
    return $goals;
}

/**
 * Get all health goals
 */
function getAllGoals($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT * FROM health_goals 
            WHERE patient_id = ? 
            ORDER BY 
                CASE status 
                    WHEN 'active' THEN 1 
                    WHEN 'achieved' THEN 2 
                    ELSE 3 
                END,
                target_date ASC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $goals = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $goals[] = $row;
    }
    
    return $goals;
}

/**
 * Get goal progress percentage
 */
function getGoalProgress($goal) {
    if (!isset($goal['target_value']) || $goal['target_value'] <= 0) return 0;
    if (!isset($goal['current_value'])) return 0;
    
    $progress = ($goal['current_value'] / $goal['target_value']) * 100;
    
    // For weight loss goals, inverse the logic
    if ($goal['goal_type'] == 'weight' && $goal['current_value'] < $goal['target_value']) {
        $progress = 100;
    }
    
    return min(100, max(0, round($progress)));
}

/**
 * Check and award achievement badges
 */
function checkAndAwardBadges($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $badges_awarded = [];
    
    // Check for first reading badge
    $reading_sql = "SELECT COUNT(*) as count FROM patient_progress WHERE patient_id = ?";
    $reading_stmt = mysqli_prepare($conn, $reading_sql);
    if ($reading_stmt) {
        mysqli_stmt_bind_param($reading_stmt, "i", $patient_id);
        mysqli_stmt_execute($reading_stmt);
        $reading_result = mysqli_stmt_get_result($reading_stmt);
        $reading_count = mysqli_fetch_assoc($reading_result)['count'] ?? 0;
        
        if ($reading_count >= 1 && !hasBadge($patient_id, 'First Steps')) {
            awardBadge($patient_id, 'First Steps', 'fa-footstep', '#10b981', 'Logged your first health reading');
            $badges_awarded[] = 'First Steps';
        }
    }
    
    // Check for 7-day streak
    $streak_sql = "SELECT COUNT(DISTINCT recorded_date) as days 
                   FROM patient_progress 
                   WHERE patient_id = ? 
                   AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
    $streak_stmt = mysqli_prepare($conn, $streak_sql);
    if ($streak_stmt) {
        mysqli_stmt_bind_param($streak_stmt, "i", $patient_id);
        mysqli_stmt_execute($streak_stmt);
        $streak_result = mysqli_stmt_get_result($streak_stmt);
        $streak_days = mysqli_fetch_assoc($streak_result)['days'] ?? 0;
        
        if ($streak_days >= 7 && !hasBadge($patient_id, 'Weekly Warrior')) {
            awardBadge($patient_id, 'Weekly Warrior', 'fa-calendar-week', '#3b82f6', 'Logged health data for 7 consecutive days');
            $badges_awarded[] = 'Weekly Warrior';
        }
    }
    
    // Check for 30-day streak
    $month_streak_sql = "SELECT COUNT(DISTINCT recorded_date) as days 
                         FROM patient_progress 
                         WHERE patient_id = ? 
                         AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    $month_streak_stmt = mysqli_prepare($conn, $month_streak_sql);
    if ($month_streak_stmt) {
        mysqli_stmt_bind_param($month_streak_stmt, "i", $patient_id);
        mysqli_stmt_execute($month_streak_stmt);
        $month_streak_result = mysqli_stmt_get_result($month_streak_stmt);
        $month_streak_days = mysqli_fetch_assoc($month_streak_result)['days'] ?? 0;
        
        if ($month_streak_days >= 30 && !hasBadge($patient_id, 'Monthly Master')) {
            awardBadge($patient_id, 'Monthly Master', 'fa-calendar-alt', '#8b5cf6', 'Logged health data for 30 consecutive days');
            $badges_awarded[] = 'Monthly Master';
        }
    }
    
    // Check for symptom tracker badge
    $sym_sql = "SELECT COUNT(*) as count FROM symptom_tracker WHERE patient_id = ?";
    $sym_stmt = mysqli_prepare($conn, $sym_sql);
    if ($sym_stmt) {
        mysqli_stmt_bind_param($sym_stmt, "i", $patient_id);
        mysqli_stmt_execute($sym_stmt);
        $sym_result = mysqli_stmt_get_result($sym_stmt);
        $sym_count = mysqli_fetch_assoc($sym_result)['count'] ?? 0;
        
        if ($sym_count >= 10 && !hasBadge($patient_id, 'Symptom Spotter')) {
            awardBadge($patient_id, 'Symptom Spotter', 'fa-notes-medical', '#06b6d4', 'Logged 10 or more symptoms');
            $badges_awarded[] = 'Symptom Spotter';
        }
    }
    
    // Check for medication adherence badge
    $med_sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN taken = 1 THEN 1 ELSE 0 END) as taken
                FROM medication_tracker
                WHERE patient_id = ?";
    $med_stmt = mysqli_prepare($conn, $med_sql);
    if ($med_stmt) {
        mysqli_stmt_bind_param($med_stmt, "i", $patient_id);
        mysqli_stmt_execute($med_stmt);
        $med_result = mysqli_stmt_get_result($med_stmt);
        $med = mysqli_fetch_assoc($med_result);
        
        if ($med && $med['total'] > 0) {
            $adherence = ($med['taken'] / $med['total']) * 100;
            if ($adherence >= 90 && !hasBadge($patient_id, 'Medication Master')) {
                awardBadge($patient_id, 'Medication Master', 'fa-pills', '#8b5cf6', '90% medication adherence');
                $badges_awarded[] = 'Medication Master';
            }
        }
    }
    
    return $badges_awarded;
}

/**
 * Check if user already has a specific badge
 */
function hasBadge($patient_id, $badge_name) {
    global $conn;
    $patient_id = (int)$patient_id;
    $badge_name = mysqli_real_escape_string($conn, $badge_name);
    
    $sql = "SELECT id FROM achievement_badges 
            WHERE patient_id = ? AND badge_name = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "is", $patient_id, $badge_name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    return mysqli_num_rows($result) > 0;
}

/**
 * Award a badge to patient
 */
function awardBadge($patient_id, $name, $icon, $color, $description) {
    global $conn;
    $patient_id = (int)$patient_id;
    $name = mysqli_real_escape_string($conn, $name);
    $icon = mysqli_real_escape_string($conn, $icon);
    $color = mysqli_real_escape_string($conn, $color);
    $description = mysqli_real_escape_string($conn, $description);
    
    $sql = "INSERT INTO achievement_badges (patient_id, badge_name, badge_icon, badge_color, description, achieved_date) 
            VALUES (?, ?, ?, ?, ?, CURDATE())";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "issss", $patient_id, $name, $icon, $color, $description);
    
    return mysqli_stmt_execute($stmt);
}

/**
 * Get all badges for a patient
 */
function getPatientBadges($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT * FROM achievement_badges 
            WHERE patient_id = ? 
            ORDER BY achieved_date DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $badges = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $badges[] = $row;
    }
    
    return $badges;
}

/**
 * Create health alert
 */
function createHealthAlert($patient_id, $type, $message, $severity = 'info') {
    global $conn;
    
    $patient_id = (int)$patient_id;
    $type = mysqli_real_escape_string($conn, $type);
    $message = mysqli_real_escape_string($conn, $message);
    $severity = mysqli_real_escape_string($conn, $severity);
    
    // Check if similar alert exists in last 24 hours
    $check_sql = "SELECT id FROM health_alerts 
                  WHERE patient_id = ? 
                  AND alert_type = ? 
                  AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    if (!$check_stmt) return false;
    mysqli_stmt_bind_param($check_stmt, "is", $patient_id, $type);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    
    if ($check_result && mysqli_num_rows($check_result) == 0) {
        $sql = "INSERT INTO health_alerts (patient_id, alert_type, alert_message, alert_severity) 
                VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) return false;
        mysqli_stmt_bind_param($stmt, "isss", $patient_id, $type, $message, $severity);
        return mysqli_stmt_execute($stmt);
    }
    
    return false;
}

/**
 * Get recent health alerts
 */
function getRecentAlerts($patient_id, $limit = 10) {
    global $conn;
    $patient_id = (int)$patient_id;
    $limit = (int)$limit;
    
    $sql = "SELECT * FROM health_alerts 
            WHERE patient_id = ? 
            AND is_dismissed = 0
            ORDER BY created_at DESC 
            LIMIT ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "ii", $patient_id, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $alerts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $alerts[] = $row;
    }
    
    return $alerts;
}

/**
 * Dismiss health alert
 */
function dismissAlert($alert_id, $patient_id) {
    global $conn;
    $alert_id = (int)$alert_id;
    $patient_id = (int)$patient_id;
    
    $sql = "UPDATE health_alerts 
            SET is_dismissed = 1, is_read = 1 
            WHERE id = ? AND patient_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "ii", $alert_id, $patient_id);
    return mysqli_stmt_execute($stmt);
}

/**
 * Get today's medication schedule
 */
function getTodaysMedications($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    $today = date('Y-m-d');
    
    $sql = "SELECT mt.*, p.diagnosis, p.id as prescription_id
            FROM medication_tracker mt
            LEFT JOIN prescriptions p ON mt.prescription_id = p.id
            WHERE mt.patient_id = ? 
            AND mt.recorded_date = ?
            ORDER BY mt.scheduled_time ASC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "is", $patient_id, $today);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $medications = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $medications[] = $row;
        }
    }
    
    return $medications;
}

/**
 * Log medication taken
 */
function logMedicationTaken($med_id, $patient_id) {
    global $conn;
    $med_id = (int)$med_id;
    $patient_id = (int)$patient_id;
    $taken_time = date('H:i:s');
    
    $sql = "UPDATE medication_tracker 
            SET taken = 1, taken_time = ? 
            WHERE id = ? AND patient_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return false;
    mysqli_stmt_bind_param($stmt, "sii", $taken_time, $med_id, $patient_id);
    return mysqli_stmt_execute($stmt);
}

/**
 * Get symptom statistics
 */
function getSymptomStats($patient_id, $days = 30) {
    global $conn;
    $patient_id = (int)$patient_id;
    $days = (int)$days;
    $start_date = date('Y-m-d', strtotime("-$days days"));
    
    $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN severity = 'mild' THEN 1 ELSE 0 END) as mild,
                SUM(CASE WHEN severity = 'moderate' THEN 1 ELSE 0 END) as moderate,
                SUM(CASE WHEN severity = 'severe' THEN 1 ELSE 0 END) as severe,
                COUNT(DISTINCT symptom_name) as unique_symptoms
            FROM symptom_tracker
            WHERE patient_id = ? 
            AND recorded_date >= ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return ['total' => 0, 'mild' => 0, 'moderate' => 0, 'severe' => 0, 'unique_symptoms' => 0];
    mysqli_stmt_bind_param($stmt, "is", $patient_id, $start_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($result) {
        return mysqli_fetch_assoc($result);
    }
    
    return ['total' => 0, 'mild' => 0, 'moderate' => 0, 'severe' => 0, 'unique_symptoms' => 0];
}

/**
 * Compare two time periods
 */
function comparePeriods($patient_id, $period1_start, $period1_end, $period2_start, $period2_end) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $period1 = getPeriodStats($patient_id, $period1_start, $period1_end);
    $period2 = getPeriodStats($patient_id, $period2_start, $period2_end);
    
    $comparison = [];
    foreach ($period1 as $metric => $value) {
        $change = $period2[$metric] - $value;
        $percent_change = $value != 0 ? round(($change / $value) * 100, 1) : 0;
        
        $comparison[$metric] = [
            'period1' => round($value, 1),
            'period2' => round($period2[$metric], 1),
            'change' => round($change, 1),
            'percent_change' => $percent_change,
            'trend' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'stable')
        ];
    }
    
    return $comparison;
}

/**
 * Get statistics for a specific period
 */
function getPeriodStats($patient_id, $start_date, $end_date) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $sql = "SELECT 
                COUNT(*) as total_readings,
                AVG(weight) as avg_weight,
                MIN(weight) as min_weight,
                MAX(weight) as max_weight,
                AVG(blood_pressure_systolic) as avg_bp_systolic,
                AVG(blood_pressure_diastolic) as avg_bp_diastolic,
                AVG(heart_rate) as avg_heart_rate,
                AVG(blood_sugar) as avg_blood_sugar,
                AVG(oxygen_saturation) as avg_oxygen,
                AVG(exercise_minutes) as avg_exercise,
                AVG(sleep_hours) as avg_sleep,
                AVG(water_intake) as avg_water,
                AVG(steps) as avg_steps
            FROM patient_progress 
            WHERE patient_id = ? 
            AND recorded_date BETWEEN ? AND ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, "iss", $patient_id, $start_date, $end_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $stats = mysqli_fetch_assoc($result);
    
    // Add default values for nulls
    if ($stats) {
        foreach ($stats as $key => $value) {
            if ($value === null) {
                $stats[$key] = 0;
            }
        }
    } else {
        $stats = [];
    }
    
    return $stats;
}

/**
 * Check for health alerts based on latest readings
 */
function checkHealthAlerts($patient_id) {
    global $conn;
    $patient_id = (int)$patient_id;
    
    $alerts_created = [];
    
    // Get latest readings
    $sql = "SELECT * FROM patient_progress 
            WHERE patient_id = ? 
            ORDER BY recorded_date DESC LIMIT 3";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return $alerts_created;
    mysqli_stmt_bind_param($stmt, "i", $patient_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $readings = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $readings[] = $row;
    }
    
    if (empty($readings)) return $alerts_created;
    
    $latest = $readings[0];
    
    // Check for high blood pressure
    if (!empty($latest['blood_pressure_systolic']) && $latest['blood_pressure_systolic'] > 140) {
        $msg = "Your blood pressure is high ({$latest['blood_pressure_systolic']}/{$latest['blood_pressure_diastolic']}). Please monitor.";
        if (createHealthAlert($patient_id, 'bp_high', $msg, 'warning')) {
            $alerts_created[] = 'bp_high';
        }
    }
    
    // Check for low blood pressure
    if (!empty($latest['blood_pressure_systolic']) && $latest['blood_pressure_systolic'] < 90 && $latest['blood_pressure_systolic'] > 0) {
        $msg = "Your blood pressure is low ({$latest['blood_pressure_systolic']}/{$latest['blood_pressure_diastolic']}). Please monitor.";
        if (createHealthAlert($patient_id, 'bp_low', $msg, 'warning')) {
            $alerts_created[] = 'bp_low';
        }
    }
    
    // Check for high heart rate
    if (!empty($latest['heart_rate']) && $latest['heart_rate'] > 120) {
        $msg = "Your heart rate is high ({$latest['heart_rate']} bpm). Please rest.";
        if (createHealthAlert($patient_id, 'hr_high', $msg, 'warning')) {
            $alerts_created[] = 'hr_high';
        }
    }
    
    // Check for low heart rate
    if (!empty($latest['heart_rate']) && $latest['heart_rate'] < 50 && $latest['heart_rate'] > 0) {
        $msg = "Your heart rate is low ({$latest['heart_rate']} bpm). Please consult doctor.";
        if (createHealthAlert($patient_id, 'hr_low', $msg, 'warning')) {
            $alerts_created[] = 'hr_low';
        }
    }
    
    // Check for high blood sugar
    if (!empty($latest['blood_sugar']) && $latest['blood_sugar'] > 180) {
        $msg = "Your blood sugar is high ({$latest['blood_sugar']} mg/dL). Please monitor.";
        if (createHealthAlert($patient_id, 'blood_sugar_high', $msg, 'warning')) {
            $alerts_created[] = 'blood_sugar_high';
        }
    }
    
    // Check for low oxygen
    if (!empty($latest['oxygen_saturation']) && $latest['oxygen_saturation'] < 95 && $latest['oxygen_saturation'] > 0) {
        $msg = "Your oxygen saturation is low ({$latest['oxygen_saturation']}%). Please monitor.";
        if (createHealthAlert($patient_id, 'oxygen_low', $msg, 'warning')) {
            $alerts_created[] = 'oxygen_low';
        }
    }
    
    // Check for rapid weight change
    if (count($readings) >= 2 && !empty($readings[0]['weight']) && !empty($readings[1]['weight'])) {
        $weight_change = $readings[0]['weight'] - $readings[1]['weight'];
        if (abs($weight_change) > 2) {
            $direction = $weight_change > 0 ? 'gained' : 'lost';
            $msg = "You've " . $direction . " " . abs($weight_change) . " kg since last reading.";
            $type = $weight_change > 0 ? 'weight_gain' : 'weight_loss';
            if (createHealthAlert($patient_id, $type, $msg, 'info')) {
                $alerts_created[] = $type;
            }
        }
    }
    
    return $alerts_created;
}

// ========== ADVANCED ANALYTICS FUNCTIONS ==========

// Note: Using function_exists checks to prevent duplicate function declarations
// This allows these functions to be defined in either functions.php or advanced-analytics.php

if (!function_exists('calculateAdvancedStats')) {
    /**
     * Calculate advanced statistics with trends and volatility
     */
    function calculateAdvancedStats($readings) {
        if (empty($readings)) return null;
        
        $stats = [
            'bp' => ['values' => [], 'trend' => 0, 'volatility' => 0],
            'weight' => ['values' => [], 'trend' => 0, 'volatility' => 0],
            'heart_rate' => ['values' => [], 'trend' => 0, 'volatility' => 0],
            'blood_sugar' => ['values' => [], 'trend' => 0, 'volatility' => 0]
        ];
        
        foreach ($readings as $r) {
            if (!empty($r['blood_pressure_systolic'])) 
                $stats['bp']['values'][] = (float)$r['blood_pressure_systolic'];
            if (!empty($r['weight'])) 
                $stats['weight']['values'][] = (float)$r['weight'];
            if (!empty($r['heart_rate'])) 
                $stats['heart_rate']['values'][] = (float)$r['heart_rate'];
            if (!empty($r['blood_sugar'])) 
                $stats['blood_sugar']['values'][] = (float)$r['blood_sugar'];
        }
        
        foreach ($stats as $key => &$data) {
            if (count($data['values']) >= 2) {
                // Calculate trend (linear regression)
                $n = count($data['values']);
                $x = range(1, $n);
                $y = $data['values'];
                
                $sum_x = array_sum($x);
                $sum_y = array_sum($y);
                $sum_xy = 0;
                $sum_xx = 0;
                
                for ($i = 0; $i < $n; $i++) {
                    $sum_xy += $x[$i] * $y[$i];
                    $sum_xx += $x[$i] * $x[$i];
                }
                
                $slope = ($n * $sum_xy - $sum_x * $sum_y) / ($n * $sum_xx - $sum_x * $sum_x);
                $data['trend'] = round($slope, 2);
                
                // Calculate volatility (standard deviation)
                $mean = array_sum($y) / $n;
                $variance = 0;
                foreach ($y as $value) {
                    $variance += pow($value - $mean, 2);
                }
                $data['volatility'] = round(sqrt($variance / $n), 2);
                
                // Calculate percentiles
                sort($y);
                $data['percentile_25'] = $y[floor($n * 0.25)] ?? 0;
                $data['percentile_50'] = $y[floor($n * 0.5)] ?? 0;
                $data['percentile_75'] = $y[floor($n * 0.75)] ?? 0;
            }
        }
        
        return $stats;
    }
}

if (!function_exists('predictFutureRisk')) {
    /**
     * Predict future health risks based on trends
     */
    function predictFutureRisk($readings, $patient) {
        $risks = [];
        $predictions = [];
        
        if (count($readings) < 5) {
            return ['error' => 'Need at least 5 readings for predictions'];
        }
        
        // Blood Pressure Prediction
        $bp_values = array_column(array_filter($readings, function($r) {
            return !empty($r['blood_pressure_systolic']);
        }), 'blood_pressure_systolic');
        
        if (count($bp_values) >= 5) {
            $last_5 = array_slice($bp_values, -5);
            $avg_trend = (count($last_5) >= 2) ? ($last_5[4] - $last_5[0]) / 4 : 0;
            $predicted_bp = round(end($bp_values) + $avg_trend * 30); // 30 days prediction
            
            $risks['bp'] = [
                'current' => end($bp_values),
                'predicted' => $predicted_bp,
                'risk_level' => $predicted_bp > 140 ? 'high' : ($predicted_bp > 130 ? 'medium' : 'low'),
                'message' => getBPRiskMessage($predicted_bp, $avg_trend)
            ];
            
            // Hypertension risk
            if ($predicted_bp > 140) {
                $predictions[] = [
                    'type' => 'hypertension',
                    'probability' => min(95, 50 + ($predicted_bp - 140) * 2),
                    'timeframe' => '3-6 months',
                    'action' => 'Consider lifestyle changes and medication review'
                ];
            }
        }
        
        // Weight Prediction
        $weight_values = array_column(array_filter($readings, function($r) {
            return !empty($r['weight']);
        }), 'weight');
        
        if (count($weight_values) >= 5) {
            $last_5 = array_slice($weight_values, -5);
            $avg_trend = (count($last_5) >= 2) ? ($last_5[4] - $last_5[0]) / 4 : 0;
            $predicted_weight = round(end($weight_values) + $avg_trend * 90, 1); // 90 days prediction
            
            $height = isset($patient['height']) && $patient['height'] > 0 ? $patient['height'] : 1.7;
            $bmi = $predicted_weight / pow($height, 2);
            
            $risks['weight'] = [
                'current' => end($weight_values),
                'predicted' => $predicted_weight,
                'bmi' => round($bmi, 1),
                'risk_level' => $bmi > 30 ? 'high' : ($bmi > 25 ? 'medium' : 'low'),
                'message' => getWeightRiskMessage($bmi, $avg_trend)
            ];
            
            // Obesity risk
            if ($bmi > 30) {
                $predictions[] = [
                    'type' => 'obesity',
                    'probability' => min(95, 60 + ($bmi - 30) * 5),
                    'timeframe' => 'Current',
                    'action' => 'Weight management program recommended'
                ];
            }
        }
        
        // Blood Sugar Prediction
        $sugar_values = array_column(array_filter($readings, function($r) {
            return !empty($r['blood_sugar']);
        }), 'blood_sugar');
        
        if (count($sugar_values) >= 5) {
            $last_5 = array_slice($sugar_values, -5);
            $avg_trend = (count($last_5) >= 2) ? ($last_5[4] - $last_5[0]) / 4 : 0;
            $predicted_sugar = round(end($sugar_values) + $avg_trend * 30);
            
            $risks['sugar'] = [
                'current' => end($sugar_values),
                'predicted' => $predicted_sugar,
                'risk_level' => $predicted_sugar > 140 ? 'high' : ($predicted_sugar > 110 ? 'medium' : 'low'),
                'message' => getSugarRiskMessage($predicted_sugar, $avg_trend)
            ];
            
            // Diabetes risk
            if ($predicted_sugar > 140) {
                $predictions[] = [
                    'type' => 'pre-diabetes',
                    'probability' => min(90, 40 + ($predicted_sugar - 140) * 1.5),
                    'timeframe' => '1-2 years',
                    'action' => 'HbA1c test recommended, dietary changes'
                ];
            }
        }
        
        // Heart Disease Risk (Composite)
        $heart_risk = calculateHeartRisk($risks, $patient);
        if ($heart_risk > 30) {
            $predictions[] = [
                'type' => 'cardiovascular',
                'probability' => $heart_risk,
                'timeframe' => '5 years',
                'action' => 'Regular cardiac checkups, lifestyle modifications'
            ];
        }
        
        return ['risks' => $risks, 'predictions' => $predictions];
    }
}

if (!function_exists('calculateHeartRisk')) {
    /**
     * Calculate heart disease risk
     */
    function calculateHeartRisk($risks, $patient) {
        $risk = 10; // Base risk
        
        if (isset($risks['bp']['risk_level'])) {
            if ($risks['bp']['risk_level'] == 'high') $risk += 25;
            elseif ($risks['bp']['risk_level'] == 'medium') $risk += 15;
        }
        
        if (isset($risks['weight']['risk_level'])) {
            if ($risks['weight']['risk_level'] == 'high') $risk += 20;
            elseif ($risks['weight']['risk_level'] == 'medium') $risk += 10;
        }
        
        if (isset($risks['sugar']['risk_level'])) {
            if ($risks['sugar']['risk_level'] == 'high') $risk += 20;
            elseif ($risks['sugar']['risk_level'] == 'medium') $risk += 10;
        }
        
        // Age factor
        if (isset($patient['age'])) {
            if ($patient['age'] > 60) $risk += 15;
            elseif ($patient['age'] > 50) $risk += 10;
            elseif ($patient['age'] > 40) $risk += 5;
        }
        
        return min(95, $risk);
    }
}

if (!function_exists('getBPRiskMessage')) {
    /**
     * Get blood pressure risk message
     */
    function getBPRiskMessage($bp, $trend) {
        if ($bp > 140) return "Critical: Blood pressure trending upward. Immediate attention needed.";
        if ($bp > 130) return "Warning: Elevated blood pressure. Monitor closely.";
        if ($trend > 1) return "Notice: BP increasing slowly. Consider lifestyle changes.";
        return "Good: BP is well controlled.";
    }
}

if (!function_exists('getWeightRiskMessage')) {
    /**
     * Get weight risk message
     */
    function getWeightRiskMessage($bmi, $trend) {
        if ($bmi > 30) return "Critical: Obese range. Weight loss program strongly recommended.";
        if ($bmi > 25) return "Warning: Overweight. Diet and exercise advised.";
        if ($trend > 0.5) return "Notice: Gaining weight. Monitor food intake.";
        return "Good: Weight is healthy.";
    }
}

if (!function_exists('getSugarRiskMessage')) {
    /**
     * Get blood sugar risk message
     */
    function getSugarRiskMessage($sugar, $trend) {
        if ($sugar > 140) return "Critical: High blood sugar. Diabetes risk.";
        if ($sugar > 110) return "Warning: Elevated blood sugar. Reduce sugar intake.";
        if ($trend > 2) return "Notice: Blood sugar rising. Monitor diet.";
        return "Good: Blood sugar normal.";
    }
}

if (!function_exists('findCorrelations')) {
    /**
     * Find correlations between different health metrics
     */
    function findCorrelations($readings) {
        $correlations = [];
        
        // BP vs Weight correlation
        $bp_weight = array_filter($readings, function($r) {
            return !empty($r['blood_pressure_systolic']) && !empty($r['weight']);
        });
        
        if (count($bp_weight) > 5) {
            $bp_vals = [];
            $weight_vals = [];
            foreach ($bp_weight as $r) {
                $bp_vals[] = (float)$r['blood_pressure_systolic'];
                $weight_vals[] = (float)$r['weight'];
            }
            
            $correlation = calculateCorrelation($bp_vals, $weight_vals);
            if (abs($correlation) > 0.5) {
                $correlations[] = [
                    'factor1' => 'Blood Pressure',
                    'factor2' => 'Weight',
                    'strength' => abs($correlation),
                    'direction' => $correlation > 0 ? 'positive' : 'negative',
                    'insight' => $correlation > 0 
                        ? 'Weight gain may increase blood pressure' 
                        : 'Weight loss may help lower blood pressure'
                ];
            }
        }
        
        // Heart Rate vs Exercise correlation
        $hr_exercise = array_filter($readings, function($r) {
            return !empty($r['heart_rate']) && !empty($r['exercise_minutes']);
        });
        
        if (count($hr_exercise) > 5) {
            $hr_vals = [];
            $ex_vals = [];
            foreach ($hr_exercise as $r) {
                $hr_vals[] = (float)$r['heart_rate'];
                $ex_vals[] = (float)$r['exercise_minutes'];
            }
            
            $correlation = calculateCorrelation($hr_vals, $ex_vals);
            if (abs($correlation) > 0.4) {
                $correlations[] = [
                    'factor1' => 'Heart Rate',
                    'factor2' => 'Exercise',
                    'strength' => abs($correlation),
                    'direction' => $correlation < 0 ? 'negative' : 'positive',
                    'insight' => $correlation < 0 
                        ? 'More exercise is associated with lower heart rate' 
                        : 'Exercise may be increasing heart rate temporarily'
                ];
            }
        }
        
        return $correlations;
    }
}

if (!function_exists('calculateCorrelation')) {
    /**
     * Calculate Pearson correlation coefficient
     */
    function calculateCorrelation($x, $y) {
        $n = count($x);
        if ($n < 2) return 0;
        
        $sum_x = array_sum($x);
        $sum_y = array_sum($y);
        $sum_xy = 0;
        $sum_x2 = 0;
        $sum_y2 = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $sum_xy += $x[$i] * $y[$i];
            $sum_x2 += $x[$i] * $x[$i];
            $sum_y2 += $y[$i] * $y[$i];
        }
        
        $numerator = $n * $sum_xy - $sum_x * $sum_y;
        $denominator = sqrt(($n * $sum_x2 - $sum_x * $sum_x) * ($n * $sum_y2 - $sum_y * $sum_y));
        
        return $denominator == 0 ? 0 : $numerator / $denominator;
    }
}

if (!function_exists('findSeasonalPatterns')) {
    /**
     * Find seasonal patterns in health data
     */
    function findSeasonalPatterns($readings) {
        $patterns = [];
        
        $monthly_avg = [];
        foreach ($readings as $r) {
            if (isset($r['recorded_date'])) {
                $month = date('n', strtotime($r['recorded_date']));
                if (!isset($monthly_avg[$month])) {
                    $monthly_avg[$month] = ['bp' => [], 'weight' => []];
                }
                if (!empty($r['blood_pressure_systolic'])) {
                    $monthly_avg[$month]['bp'][] = (float)$r['blood_pressure_systolic'];
                }
                if (!empty($r['weight'])) {
                    $monthly_avg[$month]['weight'][] = (float)$r['weight'];
                }
            }
        }
        
        $bp_by_month = [];
        foreach ($monthly_avg as $month => $data) {
            if (!empty($data['bp'])) {
                $bp_by_month[$month] = round(array_sum($data['bp']) / count($data['bp']));
            }
        }
        
        if (count($bp_by_month) >= 4) {
            $winter_months = [12, 1, 2];
            $summer_months = [6, 7, 8];
            
            $winter_bp = 0;
            $winter_count = 0;
            $summer_bp = 0;
            $summer_count = 0;
            
            foreach ($bp_by_month as $month => $bp) {
                if (in_array($month, $winter_months)) {
                    $winter_bp += $bp;
                    $winter_count++;
                }
                if (in_array($month, $summer_months)) {
                    $summer_bp += $bp;
                    $summer_count++;
                }
            }
            
            if ($winter_count > 0 && $summer_count > 0) {
                $winter_avg = $winter_bp / $winter_count;
                $summer_avg = $summer_bp / $summer_count;
                $difference = $winter_avg - $summer_avg;
                
                if (abs($difference) > 5) {
                    $patterns[] = [
                        'pattern' => 'Seasonal BP Variation',
                        'description' => $difference > 0 
                            ? "Blood pressure tends to be higher in winter (avg " . round($winter_avg) . ") than summer (avg " . round($summer_avg) . ")"
                            : "Blood pressure tends to be lower in winter than summer",
                        'recommendation' => 'Monitor more closely during season changes'
                    ];
                }
            }
        }
        
        return $patterns;
    }
}

if (!function_exists('calculateComplianceScore')) {
    /**
     * Calculate compliance score based on medication and tracking
     */
    function calculateComplianceScore($medications, $readings) {
        $score = 100;
        
        // Medication adherence
        if (!empty($medications)) {
            $taken = 0;
            $total = 0;
            foreach ($medications as $m) {
                $total++;
                if (isset($m['taken']) && $m['taken']) $taken++;
            }
            if ($total > 0) {
                $adherence = ($taken / $total) * 100;
                $score -= (100 - $adherence) * 0.5;
            }
        }
        
        // Tracking consistency (expected ~1 reading per day)
        $expected_readings = 90; // 3 months
        $actual_readings = count($readings);
        $tracking_rate = min(100, ($actual_readings / $expected_readings) * 100);
        if ($tracking_rate < 50) {
            $score -= 20;
        } elseif ($tracking_rate < 70) {
            $score -= 10;
        }
        
        return max(0, min(100, round($score)));
    }
}

if (!function_exists('generateHealthInsights')) {
    /**
     * Generate personalized health insights
     */
    function generateHealthInsights($patient_id, $readings, $stats, $predictive_data) {
        global $conn;
        
        $insights = [];
        
        // Add predictive insights
        if (isset($predictive_data['predictions']) && is_array($predictive_data['predictions'])) {
            foreach ($predictive_data['predictions'] as $pred) {
                $insights[] = [
                    'type' => 'warning',
                    'icon' => 'fa-exclamation-triangle',
                    'title' => "{$pred['probability']}% risk of {$pred['type']}",
                    'description' => "Predicted within {$pred['timeframe']}. {$pred['action']}."
                ];
            }
        }
        
        // Check for concerning trends
        if ($stats && isset($stats['bp']['trend']) && $stats['bp']['trend'] > 1) {
            $insights[] = [
                'type' => 'warning',
                'icon' => 'fa-arrow-up',
                'title' => 'Blood pressure rising',
                'description' => 'Your BP is increasing by ' . $stats['bp']['trend'] . ' mmHg per reading. Consider lifestyle changes.'
            ];
        }
        
        if ($stats && isset($stats['weight']['trend']) && $stats['weight']['trend'] > 0.5) {
            $insights[] = [
                'type' => 'warning',
                'icon' => 'fa-weight-scale',
                'title' => 'Weight gain detected',
                'description' => 'You\'re gaining ' . $stats['weight']['trend'] . ' kg per reading. Review your diet.'
            ];
        }
        
        if ($stats && isset($stats['weight']['trend']) && $stats['weight']['trend'] < -0.5) {
            $insights[] = [
                'type' => 'success',
                'icon' => 'fa-check-circle',
                'title' => 'Weight loss progress',
                'description' => 'Great job! You\'re losing ' . abs($stats['weight']['trend']) . ' kg per reading.'
            ];
        }
        
        // Check volatility
        if ($stats && isset($stats['bp']['volatility']) && $stats['bp']['volatility'] > 10) {
            $insights[] = [
                'type' => 'info',
                'icon' => 'fa-chart-line',
                'title' => 'High BP variability',
                'description' => 'Your blood pressure fluctuates a lot. Try to measure at the same time daily.'
            ];
        }
        
        return $insights;
    }
}
?>