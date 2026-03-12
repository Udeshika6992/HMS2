<?php
$page_title = 'About Us';
require_once '../functions.php';
?>
<?php include '../includes/header.php'; ?>

<style>
.about-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 0;
}
.mission-vision-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    height: 100%;
    transition: transform 0.3s;
}
.mission-vision-card:hover {
    transform: translateY(-10px);
}
.mission-vision-card i {
    font-size: 3rem;
    color: #667eea;
    margin-bottom: 20px;
}
.timeline {
    position: relative;
    padding: 20px 0;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    width: 2px;
    height: 100%;
    background: #667eea;
    transform: translateX(-50%);
}
.timeline-item {
    position: relative;
    margin-bottom: 50px;
}
.timeline-item:nth-child(odd) .timeline-content {
    left: 0;
}
.timeline-item:nth-child(even) .timeline-content {
    left: 50%;
}
.timeline-content {
    position: relative;
    width: 45%;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.timeline-year {
    position: absolute;
    top: -10px;
    background: #667eea;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: bold;
}
.value-card {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    height: 100%;
    transition: all 0.3s;
}
.value-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
.value-card i {
    font-size: 2.5rem;
    color: #667eea;
    margin-bottom: 15px;
}
</style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="about-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">About Delthota Divisional Hospital</h1>
        <p class="lead">Serving our community with compassion and excellence since 1985</p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="mission-vision-card">
                    <i class="fas fa-bullseye"></i>
                    <h3 class="mb-3">Our Mission</h3>
                    <p>To provide accessible, affordable, and high-quality healthcare services to every individual in our community, with compassion, dignity, and respect.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mission-vision-card">
                    <i class="fas fa-eye"></i>
                    <h3 class="mb-3">Our Vision</h3>
                    <p>To be the leading community hospital in Sri Lanka, recognized for excellence in patient care, medical education, and innovative healthcare solutions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- History Timeline -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center display-5 fw-bold mb-5">Our Journey</h2>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-content">
                    <span class="timeline-year">1985</span>
                    <h4>Hospital Founded</h4>
                    <p>Delthota Divisional Hospital was established to serve the healthcare needs of the local community.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <span class="timeline-year">1995</span>
                    <h4>Expansion of Services</h4>
                    <p>Added new departments including Pediatrics and Cardiology to better serve our patients.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <span class="timeline-year">2005</span>
                    <h4>Modernization</h4>
                    <p>Upgraded facilities with modern medical equipment and expanded our team of specialists.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <span class="timeline-year">2015</span>
                    <h4>Digital Transformation</h4>
                    <p>Implemented digital record systems to improve efficiency and patient care.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <span class="timeline-year">2024</span>
                    <h4>Smart Hospital Initiative</h4>
                    <p>Launched our new web-based hospital management system for better patient experience.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center display-5 fw-bold mb-5">Our Core Values</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h4>Compassion</h4>
                    <p>We treat every patient with kindness, empathy, and understanding.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="value-card">
                    <i class="fas fa-star"></i>
                    <h4>Excellence</h4>
                    <p>We strive for the highest quality in everything we do.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="value-card">
                    <i class="fas fa-hand-holding-heart"></i>
                    <h4>Integrity</h4>
                    <p>We maintain the highest ethical standards in patient care.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="value-card">
                    <i class="fas fa-users"></i>
                    <h4>Teamwork</h4>
                    <p>We work together to provide the best possible care.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <h3 class="display-4 fw-bold">30+</h3>
                <p>Years of Service</p>
            </div>
            <div class="col-md-3">
                <h3 class="display-4 fw-bold">50+</h3>
                <p>Expert Doctors</p>
            </div>
            <div class="col-md-3">
                <h3 class="display-4 fw-bold">100k+</h3>
                <p>Happy Patients</p>
            </div>
            <div class="col-md-3">
                <h3 class="display-4 fw-bold">10+</h3>
                <p>Departments</p>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>