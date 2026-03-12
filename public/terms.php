<?php
// Add these new functions to your existing functions.php

// Get featured doctors
function getFeaturedDoctors($limit = 6) {
    global $conn;
    $sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about 
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            WHERE u.role = 'doctor' AND u.is_active = 1 
            ORDER BY d.experience DESC 
            LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    $doctors = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $doctors[] = $row;
    }
    return $doctors;
}

// Get single doctor details
function getDoctorById($doctor_id) {
    global $conn;
    $sql = "SELECT u.*, d.*, dep.name as department_name, dep.description as department_description
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            LEFT JOIN departments dep ON d.department_id = dep.id
            WHERE u.id = '$doctor_id' AND u.role = 'doctor' AND u.is_active = 1";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Get all services
function getAllServices() {
    global $conn;
    $sql = "SELECT * FROM departments ORDER BY name ASC";
    $result = mysqli_query($conn, $sql);
    $services = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $services[] = $row;
    }
    return $services;
}

// Get service by ID
function getServiceById($service_id) {
    global $conn;
    $sql = "SELECT d.*, u.full_name as head_doctor_name 
            FROM departments d 
            LEFT JOIN users u ON d.head_doctor_id = u.id 
            WHERE d.id = '$service_id'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Get doctors by department
function getDoctorsByDepartment($department_id) {
    global $conn;
    $sql = "SELECT u.*, d.specialization, d.qualification, d.experience 
            FROM users u 
            JOIN doctors d ON u.id = d.user_id 
            WHERE u.role = 'doctor' AND u.is_active = 1 AND d.department_id = '$department_id'";
    $result = mysqli_query($conn, $sql);
    $doctors = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $doctors[] = $row;
    }
    return $doctors;
}

// Get gallery images
function getGalleryImages($limit = 20) {
    global $conn;
    $sql = "SELECT * FROM gallery ORDER BY created_at DESC LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    $images = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $images[] = $row;
    }
    return $images;
}

// Get FAQs
function getFAQs() {
    global $conn;
    $sql = "SELECT * FROM faq ORDER BY display_order ASC, created_at DESC";
    $result = mysqli_query($conn, $sql);
    $faqs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $faqs[] = $row;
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
        $sql .= " LIMIT $limit";
    }
    $result = mysqli_query($conn, $sql);
    $posts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $posts[] = $row;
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
    $sql = "SELECT b.*, u.full_name as author_name 
            FROM blog_posts b 
            JOIN users u ON b.author_id = u.id 
            WHERE b.id = '$post_id' AND b.status = 'published'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Get related blog posts
function getRelatedBlogPosts($post_id, $category, $limit = 3) {
    global $conn;
    $sql = "SELECT * FROM blog_posts 
            WHERE id != '$post_id' AND category = '$category' AND status = 'published' 
            ORDER BY created_at DESC 
            LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    $posts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $posts[] = $row;
    }
    return $posts;
}

// Get testimonials
function getTestimonials($limit = 10) {
    global $conn;
    $sql = "SELECT f.*, u.full_name, u.profile_image 
            FROM feedback f 
            JOIN users u ON f.patient_id = u.id 
            WHERE f.rating >= 4 
            ORDER BY f.created_at DESC 
            LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    $testimonials = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $testimonials[] = $row;
    }
    return $testimonials;
}

// Submit contact form
function submitContactForm($name, $email, $phone, $subject, $message) {
    global $conn;
    $name = sanitize($name);
    $email = sanitize($email);
    $phone = sanitize($phone);
    $subject = sanitize($subject);
    $message = sanitize($message);
    
    $sql = "INSERT INTO contact_messages (name, email, phone, subject, message, created_at) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message', NOW())";
    return mysqli_query($conn, $sql);
}

// Get privacy policy
function getPrivacyPolicy() {
    global $conn;
    $sql = "SELECT * FROM site_content WHERE page = 'privacy-policy' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Get terms and conditions
function getTermsConditions() {
    global $conn;
    $sql = "SELECT * FROM site_content WHERE page = 'terms' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Get doctor availability
function getDoctorAvailability($doctor_id) {
    global $conn;
    $sql = "SELECT * FROM doctors WHERE user_id = '$doctor_id'";
    $result = mysqli_query($conn, $sql);
    $doctor = mysqli_fetch_assoc($result);
    
    $availability = [];
    if ($doctor && $doctor['available_days']) {
        $days = explode(',', $doctor['available_days']);
        foreach ($days as $day) {
            $availability[] = [
                'day' => $day,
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
    
    // Get doctor's availability
    $sql = "SELECT available_time_start, available_time_end FROM doctors WHERE user_id = '$doctor_id'";
    $result = mysqli_query($conn, $sql);
    $doctor = mysqli_fetch_assoc($result);
    
    if (!$doctor) {
        return [];
    }
    
    // Get booked appointments for that date
    $sql = "SELECT appointment_time FROM appointments 
            WHERE doctor_id = '$doctor_id' AND appointment_date = '$date' 
            AND status IN ('pending', 'confirmed')";
    $result = mysqli_query($conn, $sql);
    $booked_slots = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $booked_slots[] = $row['appointment_time'];
    }
    
    // Generate available slots (30-minute intervals)
    $start = strtotime($doctor['available_time_start']);
    $end = strtotime($doctor['available_time_end']);
    $slots = [];
    
    for ($time = $start; $time < $end; $time = strtotime('+30 minutes', $time)) {
        $slot = date('H:i:s', $time);
        if (!in_array($slot, $booked_slots)) {
            $slots[] = $slot;
        }
    }
    
    return $slots;
}