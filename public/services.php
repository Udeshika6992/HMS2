<?php
$page_title = 'Our Services';
require_once '../functions.php';

$services = getAllServices();
?>
<?php include '../includes/header.php'; ?>

<style>
.services-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.service-category-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    transition: all 0.3s;
}
.service-category-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
.service-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
}
.service-body {
    padding: 25px;
}
.service-feature {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}
.service-feature i {
    width: 30px;
    color: #667eea;
    font-size: 1.2rem;
}
.service-doctors {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    margin-top: 20px;
}
.service-doctors img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 10px;
    object-fit: cover;
}
.emergency-banner {
    background: #ff6b6b;
    color: white;
    padding: 40px;
    border-radius: 15px;
    text-align: center;
}
</style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="services-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Our Medical Services</h1>
        <p class="lead">Comprehensive healthcare services tailored to your needs</p>
    </div>
</section>

<!-- Services Grid -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <?php foreach ($services as $service): 
                $doctors = getDoctorsByDepartment($service['id']);
            ?>
            <div class="col-lg-6" id="<?php echo strtolower(str_replace(' ', '-', $service['name'])); ?>">
                <div class="service-category-card">
                    <div class="service-header">
                        <h3 class="mb-0"><?php echo $service['name']; ?></h3>
                    </div>
                    <div class="service-body">
                        <p><?php echo $service['description']; ?></p>
                        
                        <div class="service-feature">
                            <i class="fas fa-clock"></i>
                            <span>Monday - Friday: 8:00 AM - 8:00 PM</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Weekend: 9:00 AM - 5:00 PM</span>
                        </div>
                        <div class="service-feature">
                            <i class="fas fa-phone-alt"></i>
                            <span>Emergency: +94 81 123 4567</span>
                        </div>
                        
                        <?php if (!empty($doctors)): ?>
                        <div class="service-doctors">
                            <h6 class="mb-3">Our Specialists:</h6>
                            <div class="d-flex flex-wrap align-items-center">
                                <?php foreach (array_slice($doctors, 0, 5) as $doctor): ?>
                                <a href="doctor-details.php?id=<?php echo $doctor['id']; ?>" class="text-decoration-none" title="<?php echo $doctor['full_name']; ?>">
                                    <img src="../assets/images/avatars/<?php echo $doctor['profile_image'] ?? 'default-doctor.jpg'; ?>" alt="<?php echo $doctor['full_name']; ?>">
                                </a>
                                <?php endforeach; ?>
                                <?php if (count($doctors) > 5): ?>
                                <span class="ms-2 text-muted">+<?php echo count($doctors) - 5; ?> more</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <a href="doctors.php?department=<?php echo $service['id']; ?>" class="btn btn-outline-primary mt-3">
                            View All Doctors <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Emergency Services -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="emergency-banner">
            <i class="fas fa-ambulance fa-4x mb-4"></i>
            <h2 class="display-5 fw-bold mb-3">24/7 Emergency Services</h2>
            <p class="lead mb-4">Immediate medical assistance available around the clock</p>
            <h3 class="mb-4"><i class="fas fa-phone-alt me-3"></i>1990</h3>
            <a href="contact.php" class="btn btn-light btn-lg">
                <i class="fas fa-envelope me-2"></i>Contact Us
            </a>
        </div>
    </div>
</section>

<!-- Additional Services -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center display-5 fw-bold mb-5">Additional Facilities</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card">
                    <i class="fas fa-flask"></i>
                    <h4>Laboratory Services</h4>
                    <p>State-of-the-art diagnostic laboratory with modern equipment</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <i class="fas fa-x-ray"></i>
                    <h4>Radiology</h4>
                    <p>X-ray, Ultrasound, and other imaging services</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <i class="fas fa-truck"></i>
                    <h4>Pharmacy</h4>
                    <p>24/7 pharmacy with all essential medications</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>