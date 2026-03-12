<?php
$page_title = 'Delthota Divisional Hospital - Digital Healthcare System';
require_once '../functions.php';

// Get statistics
$total_doctors = countRecords('users', "role = 'doctor' AND is_active = 1");
$total_patients = countRecords('users', "role = 'patient' AND is_active = 1");
$total_appointments = countRecords('appointments');
$total_departments = countRecords('departments');
$total_years = date('Y') - 1985; // Hospital established in 1985

// Get featured services
$services_sql = "SELECT * FROM departments LIMIT 6";
$services_result = mysqli_query($conn, $services_sql);

// Get testimonials
$testimonials_sql = "SELECT f.*, u.full_name, u.profile_image 
                     FROM feedback f 
                     JOIN users u ON f.patient_id = u.id 
                     WHERE f.rating >= 4 
                     ORDER BY f.created_at DESC 
                     LIMIT 3";
$testimonials_result = mysqli_query($conn, $testimonials_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delthota Divisional Hospital - Digital Healthcare System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #1b3761;
            --primary-dark: #133f82;
            --primary-light: #1e4175;
            --secondary: #6c757d;
            --success: #198754;
            --info: #0dcaf0;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #212529;
            --white: #ffffff;
            --gradient-primary: linear-gradient(135deg, #0d6efd, #0b5ed7);
            --gradient-success: linear-gradient(135deg, #198754, #157347);
            --gradient-warning: linear-gradient(135deg, #ffc107, #ffca2c);
            --gradient-info: linear-gradient(135deg, #0dcaf0, #0dcaf0);
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 6px 12px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 15px 30px rgba(0, 0, 0, 0.15);
            --shadow-hover: 0 20px 40px rgba(13, 110, 253, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--dark);
            overflow-x: hidden;
            background: var(--white);
        }

        

        /* Preloader */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--white);
            z-index: 10000;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .preloader.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 80px;
            height: 80px;
            border: 5px solid var(--light);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.98);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--dark);
        }

        .navbar-brand i {
            color: var(--primary);
            margin-right: 10px;
            animation: pulse 2s infinite;
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark);
            margin: 0 10px;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .btn-login {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
            color: white;
        }

        .btn-register {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            padding: 8px 23px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            padding: 100px 0;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%230d6efd" fill-opacity="0.05" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-repeat: no-repeat;
            background-position: bottom;
            background-size: cover;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            animation: slideInLeft 1s ease;
        }

        .hero-title span {
            color: var(--primary);
            position: relative;
            display: inline-block;
        }

        .hero-title span::after {
            content: '';
            position: absolute;
            bottom: 10px;
            left: 0;
            width: 100%;
            height: 8px;
            background: rgba(13, 110, 253, 0.2);
            z-index: -1;
            border-radius: 4px;
        }

        .hero-description {
            font-size: 1.2rem;
            color: var(--secondary);
            margin-bottom: 30px;
            max-width: 600px;
            animation: slideInLeft 1s ease 0.2s both;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            animation: fadeInUp 1s ease 0.4s both;
        }

        .hero-image {
            position: relative;
            animation: float 6s ease-in-out infinite;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 30px;
            box-shadow: var(--shadow-lg);
        }

        .floating-card {
            position: absolute;
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 15px;
            animation: float-slow 5s ease-in-out infinite;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }

        .floating-card-1 {
            top: 20%;
            left: -30px;
            animation-delay: 0s;
        }

        .floating-card-2 {
            bottom: 20%;
            right: -30px;
            animation-delay: 1s;
        }

        .floating-card i {
            font-size: 2rem;
            color: var(--primary);
        }

        .floating-card .card-text h4 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0;
            color: var(--dark);
        }

        .floating-card .card-text p {
            margin: 0;
            color: var(--secondary);
            font-size: 0.9rem;
        }

        /* Stats Section */
        .stats-section {
            padding: 80px 0;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            top: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: white;
            transform: skewY(-2deg);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-primary);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card:hover::before {
            transform: translateX(0);
        }

        .stat-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 2rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(360deg);
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--secondary);
            font-size: 1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* About Section */
        .about-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .about-image {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .about-image img {
            width: 100%;
            transition: transform 0.5s ease;
        }

        .about-image:hover img {
            transform: scale(1.1);
        }

        .experience-badge {
            position: absolute;
            bottom: 30px;
            right: 30px;
            background: var(--gradient-primary);
            color: white;
            padding: 25px;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            animation: pulse 2s infinite;
        }

        .experience-badge .years {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
        }

        .experience-badge .text {
            font-size: 0.8rem;
            font-weight: 500;
        }

        .about-content {
            padding-left: 50px;
        }

        .about-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .about-title span {
            color: var(--primary);
        }

        .about-text {
            color: var(--secondary);
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .features-list li:hover {
            transform: translateX(10px);
            box-shadow: var(--shadow-md);
        }

        .features-list li i {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .features-list li span {
            font-weight: 600;
        }

        /* Services Section */
        .services-section {
            padding: 100px 0;
            background: white;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-subtitle {
            display: inline-block;
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary);
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .section-title span {
            color: var(--primary);
        }

        .section-description {
            color: var(--secondary);
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .service-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            color: white;
            font-size: 2rem;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .service-card:hover .service-icon {
            background: white;
            color: var(--primary);
            transform: scale(1.1) rotate(360deg);
        }

        .service-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            transition: color 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .service-description {
            color: var(--secondary);
            line-height: 1.6;
            transition: color 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .service-card:hover .service-title,
        .service-card:hover .service-description {
            color: white;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 20px;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .service-card:hover .service-link {
            color: white;
        }

        .service-link i {
            transition: transform 0.3s ease;
        }

        .service-link:hover i {
            transform: translateX(5px);
        }

        /* Digital Transformation Section */
        .digital-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .digital-section::before {
            content: '';
            position: absolute;
            top: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: white;
            transform: skewY(-2deg);
        }

        .digital-section::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: white;
            transform: skewY(2deg);
        }

        .digital-content {
            position: relative;
            z-index: 2;
        }

        .digital-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }

        .digital-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .digital-text {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            transform: translateX(10px);
            background: rgba(255, 255, 255, 0.2);
        }

        .feature-item i {
            font-size: 2rem;
        }

        .feature-item h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .feature-item p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .digital-image {
            position: relative;
            animation: float 6s ease-in-out infinite;
        }

        .digital-image img {
            max-width: 100%;
            border-radius: 30px;
            box-shadow: var(--shadow-lg);
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 100px 0;
            background: white;
            overflow: hidden;
        }

        .testimonials-slider {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }

        .testimonial-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: var(--shadow-lg);
            text-align: center;
            position: relative;
            margin: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .testimonial-quote {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 6rem;
            color: var(--primary);
            opacity: 0.1;
            font-family: serif;
        }

        .testimonial-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            border: 5px solid var(--primary-light);
            box-shadow: var(--shadow-md);
        }

        .testimonial-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .testimonial-rating {
            color: var(--warning);
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .testimonial-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--dark);
            margin-bottom: 20px;
            font-style: italic;
        }

        .testimonial-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .testimonial-role {
            color: var(--secondary);
            font-size: 0.9rem;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 1;
        }

        .carousel-control-prev {
            left: -70px;
        }

        .carousel-control-next {
            right: -70px;
        }

        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-repeat: no-repeat;
            background-position: bottom;
            background-size: cover;
            opacity: 0.3;
        }

        .cta-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .cta-description {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 2;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .btn-cta-primary {
            background: white;
            color: var(--primary);
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-cta-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
            color: var(--primary);
        }

        .btn-cta-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-cta-outline:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-5px);
        }

        /* Contact Section with Map */
        .contact-section {
            padding: 100px 0;
            background: white;
        }

        .contact-info {
            background: white;
            border-radius: 30px;
            padding: 40px;
            box-shadow: var(--shadow-lg);
            height: 100%;
        }

        .contact-info h3 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .contact-item:hover {
            transform: translateX(10px);
            background: var(--gradient-primary);
            color: white;
        }

        .contact-item:hover i {
            color: white;
        }

        .contact-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .contact-text h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .contact-text p {
            margin: 0;
            color: var(--secondary);
            line-height: 1.6;
        }

        .contact-item:hover .contact-text p {
            color: white;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .social-link {
            width: 50px;
            height: 50px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-5px);
        }

        .map-container {
            border-radius: 30px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            height: 500px;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Footer */
        .footer {
            background: #1a1e2b;
            color: white;
            padding: 80px 0 20px;
        }

        .footer-widget {
            margin-bottom: 40px;
        }

        .footer-logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            display: inline-block;
        }

        .footer-logo i {
            color: var(--primary);
            margin-right: 10px;
        }

        .footer-text {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--primary);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact li {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.7);
        }

        .footer-contact li i {
            color: var(--primary);
            width: 20px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.5);
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 99;
            opacity: 0;
            visibility: hidden;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3rem;
            }
            
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .about-content {
                padding-left: 0;
                margin-top: 50px;
            }
            
            .carousel-control-prev,
            .carousel-control-next {
                display: none;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .floating-card {
                display: none;
            }
            
            .digital-image {
                margin-top: 50px;
            }
        }
    </style>
</head>
<body>
    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>

    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="loader"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hospital-alt"></i>
                Delthota Divisional Hospital
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#digital">Digital System</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <div class="d-flex gap-2 ms-lg-3">
                    <a href="../auth/login.php" class="btn-login">Login</a>
                    <a href="../auth/register.php" class="btn-register">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="hero-badge">
                        <i class="fas fa-hospital-user me-2"></i>
                        Welcome to Digital Healthcare
                    </span>
                    <h1 class="hero-title">
                        Your Health, <br><span>Digitally Transformed</span>
                    </h1>
                    <p class="hero-description">
                        Experience healthcare reimagined with our state-of-the-art digital system. 
                        Book appointments, access records, and track your health journey - all from anywhere.
                    </p>
                    <div class="hero-buttons">
                        <a href="../auth/register.php" class="btn-login">Get Started</a>
                        <a href="#digital" class="btn-register">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-image">
                        <img src="https://aihms.in/blog/wp-content/uploads/2021/08/digitalization1.jpg" alt="Digital Healthcare">
                        <div class="floating-card floating-card-1">
                            <i class="fas fa-calendar-check"></i>
                            <div class="card-text">
                                <h4>5000+</h4>
                                <p>Online Appointments</p>
                            </div>
                        </div>
                        <div class="floating-card floating-card-2">
                            <i class="fas fa-user-md"></i>
                            <div class="card-text">
                                <h4><?php echo $total_doctors; ?>+</h4>
                                <p>Expert Doctors</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card" data-aos="zoom-in">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_appointments; ?>+</div>
                    <div class="stat-label">Appointments</div>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_doctors; ?>+</div>
                    <div class="stat-label">Expert Doctors</div>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_patients; ?>+</div>
                    <div class="stat-label">Happy Patients</div>
                </div>
                
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_years; ?></div>
                    <div class="stat-label">Years of Service</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1173&q=80" alt="About Hospital">
                        <div class="experience-badge">
                            <span class="years"><?php echo $total_years; ?></span>
                            <span class="text">Years of Excellence</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="about-content">
                        <span class="section-subtitle">About Us</span>
                        <h2 class="about-title">
                            Delthota Divisional <span>Hospital</span>
                        </h2>
                        <p class="about-text">
                            Established in 1985, Delthota Divisional Hospital has been serving our community 
                            with dedication and compassion. Now, we're embracing the digital age to provide 
                            you with seamless healthcare experiences.
                        </p>
                        <ul class="features-list">
                            <li>
                                <i class="fas fa-check"></i>
                                <span>24/7 Emergency Services with Digital Triage</span>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <span>Online Appointment Booking System</span>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <span>Digital Medical Records Access</span>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <span>Real-time Health Progress Tracking</span>
                            </li>
                            <li>
                                <i class="fas fa-check"></i>
                                <span>Secure Patient Portal</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-subtitle">Our Services</span>
                <h2 class="section-title">Comprehensive <span>Healthcare</span> Services</h2>
                <p class="section-description">
                    From general medicine to specialized care, we offer a wide range of medical services 
                    to meet all your healthcare needs.
                </p>
            </div>
            
            <div class="services-grid">
                <div class="service-card" data-aos="flip-left">
                    <div class="service-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <h3 class="service-title">General Medicine</h3>
                    <p class="service-description">
                        Expert general medical consultations and treatments for all ages with digital prescription management.
                    </p>
                    <a href="services.php#general" class="service-link">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card" data-aos="flip-left" data-aos-delay="100">
                    <div class="service-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3 class="service-title">Cardiology</h3>
                    <p class="service-description">
                        Advanced heart care services with modern diagnostic equipment and digital ECG monitoring.
                    </p>
                    <a href="services.php#cardiology" class="service-link">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card" data-aos="flip-left" data-aos-delay="200">
                    <div class="service-icon">
                        <i class="fas fa-child"></i>
                    </div>
                    <h3 class="service-title">Pediatrics</h3>
                    <p class="service-description">
                        Specialized care for children with digital growth tracking and vaccination reminders.
                    </p>
                    <a href="services.php#pediatrics" class="service-link">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card" data-aos="flip-left" data-aos-delay="300">
                    <div class="service-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="service-title">Neurology</h3>
                    <p class="service-description">
                        Comprehensive neurological care with digital cognitive assessments and progress tracking.
                    </p>
                    <a href="services.php#neurology" class="service-link">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card" data-aos="flip-left" data-aos-delay="400">
                    <div class="service-icon">
                        <i class="fas fa-bone"></i>
                    </div>
                    <h3 class="service-title">Orthopedics</h3>
                    <p class="service-description">
                        Bone and joint care with digital rehabilitation tracking and recovery monitoring.
                    </p>
                    <a href="services.php#orthopedics" class="service-link">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="service-card" data-aos="flip-left" data-aos-delay="500">
                    <div class="service-icon">
                        <i class="fas fa-lungs"></i>
                    </div>
                    <h3 class="service-title">Pulmonology</h3>
                    <p class="service-description">
                        Respiratory care with digital spirometry and oxygen saturation tracking.
                    </p>
                    <a href="services.php#pulmonology" class="service-link">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Digital Transformation Section -->
    <section id="digital" class="digital-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="digital-content">
                        <span class="digital-badge">
                            <i class="fas fa-microchip me-2"></i>
                            Digital Transformation
                        </span>
                        <h2 class="digital-title">Experience Healthcare in the Digital Age</h2>
                        <p class="digital-text">
                            Our new digital system revolutionizes how you interact with healthcare. 
                            No more long queues, lost records, or appointment confusion.
                        </p>
                        
                        <div class="features-grid">
                            <div class="feature-item">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <h4>Online Appointments</h4>
                                    <p>Book 24/7 from anywhere</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <i class="fas fa-notes-medical"></i>
                                <div>
                                    <h4>Digital Records</h4>
                                    <p>Access anytime, anywhere</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <i class="fas fa-chart-line"></i>
                                <div>
                                    <h4>Progress Tracking</h4>
                                    <p>Monitor your health journey</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <i class="fas fa-bell"></i>
                                <div>
                                    <h4>Smart Reminders</h4>
                                    <p>Never miss an appointment</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <i class="fas fa-prescription"></i>
                                <div>
                                    <h4>E-Prescriptions</h4>
                                    <p>Digital prescriptions</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <i class="fas fa-lock"></i>
                                <div>
                                    <h4>Secure Access</h4>
                                    <p>Your data is protected</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="digital-image">
                        <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" alt="Digital Healthcare">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-subtitle">Testimonials</span>
                <h2 class="section-title">What Our <span>Patients</span> Say</h2>
                <p class="section-description">
                    Real stories from patients who've experienced our digital healthcare system
                </p>
            </div>
            
            <div id="testimonialsCarousel" class="carousel slide testimonials-slider" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php if ($testimonials_result && mysqli_num_rows($testimonials_result) > 0): ?>
                        <?php $active = true; ?>
                        <?php while($testimonial = mysqli_fetch_assoc($testimonials_result)): ?>
                            <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                                <div class="testimonial-card">
                                    <div class="testimonial-quote">"</div>
                                    <div class="testimonial-avatar">
                                        <img src="../assets/images/avatars/<?php echo $testimonial['profile_image'] ?? 'default-patient.jpg'; ?>" alt="<?php echo $testimonial['full_name']; ?>">
                                    </div>
                                    <div class="testimonial-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $testimonial['rating'] ? '' : '-o'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="testimonial-text">"<?php echo $testimonial['comment']; ?>"</p>
                                    <h4 class="testimonial-name"><?php echo $testimonial['full_name']; ?></h4>
                                    <p class="testimonial-role">Happy Patient</p>
                                </div>
                            </div>
                            <?php $active = false; ?>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="carousel-item active">
                            <div class="testimonial-card">
                                <div class="testimonial-quote">"</div>
                                <div class="testimonial-avatar">
                                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=388&q=80" alt="Patient">
                                </div>
                                <div class="testimonial-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="testimonial-text">"The digital system has made managing my healthcare so easy. I can book appointments, view my records, and track my progress all from my phone!"</p>
                                <h4 class="testimonial-name">Saman Perera</h4>
                                <p class="testimonial-role">Patient since 2023</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title" data-aos="fade-up">Ready to Experience Digital Healthcare?</h2>
            <p class="cta-description" data-aos="fade-up" data-aos-delay="100">
                Join thousands of patients who've embraced the future of healthcare. Register now and 
                experience the convenience of our digital system.
            </p>
            <div class="cta-buttons" data-aos="fade-up" data-aos-delay="200">
                <a href="../auth/register.php" class="btn-cta-primary">
                    <i class="fas fa-user-plus me-2"></i>Register Now
                </a>
                <a href="#contact" class="btn-cta-outline">
                    <i class="fas fa-envelope me-2"></i>Contact Us
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section with Map -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="contact-info">
                        <h3>Get In Touch</h3>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Visit Us</h4>
                                <p>Delthota Road, Delthota,<br>Sri Lanka</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Call Us</h4>
                                <p>General: +94 81 123 4567<br>Emergency: 1990</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Email Us</h4>
                                <p>info@delthotahospital.lk<br>support@delthotahospital.lk</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Working Hours</h4>
                                <p>Mon-Fri: 8:00 AM - 8:00 PM<br>Sat-Sun: 9:00 AM - 5:00 PM</p>
                            </div>
                        </div>
                        
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126743.58640665885!2d80.57452054355447!3d7.293094573994105!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3662d8d8d8d8d%3A0x8d8d8d8d8d8d8d8d!2sDelthota%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1645789654321!5m2!1sen!2slk"
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-widget">
                        <a href="index.php" class="footer-logo">
                            <i class="fas fa-hospital-alt"></i>
                            Delthota Hospital
                        </a>
                        <p class="footer-text">
                            Providing quality healthcare services to our community with compassion, 
                            excellence, and advanced digital technology.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <div class="footer-widget">
                        <h4 class="footer-title">Quick Links</h4>
                        <ul class="footer-links">
                            <li><a href="#home">Home</a></li>
                            <li><a href="#about">About Us</a></li>
                            <li><a href="#services">Services</a></li>
                            <li><a href="#digital">Digital System</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <div class="footer-widget">
                        <h4 class="footer-title">For Patients</h4>
                        <ul class="footer-links">
                            <li><a href="../auth/register.php">Register</a></li>
                            <li><a href="../auth/login.php">Login</a></li>
                            <li><a href="doctors.php">Find a Doctor</a></li>
                            <li><a href="services.php">Our Services</a></li>
                            <li><a href="faq.php">FAQs</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <div class="footer-widget">
                        <h4 class="footer-title">Contact Info</h4>
                        <ul class="footer-contact">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Delthota Road, Delthota</span>
                            </li>
                            <li>
                                <i class="fas fa-phone-alt"></i>
                                <span>+94 81 123 4567</span>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <span>info@delthotahospital.lk</span>
                            </li>
                            <li>
                                <i class="fas fa-clock"></i>
                                <span>24/7 Emergency</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Delthota Divisional Hospital. All rights reserved. | 
                Digital Healthcare System v2.0</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Preloader
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('preloader').classList.add('fade-out');
            }, 500);
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Back to Top Button
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth Scroll for Navigation Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Custom Cursor
        const cursor = document.querySelector('.cursor');
        const cursorFollower = document.querySelector('.cursor-follower');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            
            setTimeout(() => {
                cursorFollower.style.left = e.clientX + 'px';
                cursorFollower.style.top = e.clientY + 'px';
            }, 100);
        });

        // Parallax Effect on Hero Section
        document.addEventListener('scroll', function() {
            const hero = document.querySelector('.hero-section');
            const scrolled = window.pageYOffset;
            hero.style.transform = 'translateY(' + (scrolled * 0.3) + 'px)';
        });
    </script>
</body>
</html>