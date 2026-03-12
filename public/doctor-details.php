<?php
$page_title = 'Doctor Details';
require_once '../functions.php';

$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctor = getDoctorById($doctor_id);

if (!$doctor) {
    $_SESSION['error'] = 'Doctor not found';
    redirect('doctors.php');
}

// Get doctor's availability
$availability = getDoctorAvailability($doctor_id);

// Get doctor's reviews/feedback
$review_sql = "SELECT f.*, u.full_name as patient_name, u.profile_image 
               FROM feedback f 
               JOIN users u ON f.patient_id = u.id 
               WHERE f.doctor_id = '$doctor_id' 
               ORDER BY f.created_at DESC";
$review_result = mysqli_query($conn, $review_sql);
$reviews = [];
while ($row = mysqli_fetch_assoc($review_result)) {
    $reviews[] = $row;
}

// Calculate average rating
$avg_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
            FROM feedback WHERE doctor_id = '$doctor_id'";
$avg_result = mysqli_query($conn, $avg_sql);
$avg_data = mysqli_fetch_assoc($avg_result);
$avg_rating = round($avg_data['avg_rating'] ?? 0, 1);
$total_reviews = $avg_data['total_reviews'] ?? 0;
?>
<?php include '../includes/header.php'; ?>

<style>
.doctor-profile-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.doctor-profile-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    border: 5px solid white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    object-fit: cover;
}
.info-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    height: 100%;
    margin-bottom: 30px;
}
.info-card h5 {
    color: #667eea;
    margin-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 10px;
}
.rating-stars {
    color: #ffc107;
    font-size: 1.2rem;
}
.rating-number {
    font-size: 2rem;
    font-weight: bold;
    color: #667eea;
}
.availability-badge {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.9rem;
    margin-right: 5px;
    margin-bottom: 5px;
    display: inline-block;
}
.review-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
.review-card img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}
.qualification-item {
    margin-bottom: 15px;
    padding-left: 20px;
    border-left: 3px solid #667eea;
}
</style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<?php if ($doctor): ?>
    <!-- Profile Header -->
    <section class="doctor-profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="../assets/images/avatars/<?php echo $doctor['profile_image'] ?? 'default-doctor.jpg'; ?>" alt="<?php echo $doctor['full_name']; ?>" class="doctor-profile-image">
                </div>
                <div class="col-md-6">
                    <h1 class="display-5 fw-bold"><?php echo $doctor['full_name']; ?></h1>
                    <p class="lead mb-3"><?php echo $doctor['specialization']; ?></p>
                    <p><i class="fas fa-building me-2"></i><?php echo $doctor['department_name'] ?? 'General Medicine'; ?></p>
                    <p><i class="fas fa-briefcase me-2"></i><?php echo $doctor['experience']; ?> years of experience</p>
                    <div class="d-flex align-items-center">
                        <div class="rating-stars me-3">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?php echo $i <= $avg_rating ? '' : '-o'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="fw-bold"><?php echo $avg_rating; ?></span>
                        <span class="text-white-50 ms-2">(<?php echo $total_reviews; ?> reviews)</span>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <?php if (isPatient()): ?>
                        <a href="../patient/book-appointment.php?doctor_id=<?php echo $doctor['id']; ?>" class="btn btn-light btn-lg">
                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                        </a>
                    <?php elseif (!isLoggedIn()): ?>
                        <a href="../auth/login.php" class="btn btn-light btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- About -->
                    <div class="info-card">
                        <h5><i class="fas fa-user-md me-2"></i>About Dr. <?php echo explode(' ', $doctor['full_name'])[1]; ?></h5>
                        <p><?php echo $doctor['about'] ?? 'Dr. ' . $doctor['full_name'] . ' is a highly qualified and experienced medical professional dedicated to providing excellent patient care.'; ?></p>
                    </div>

                    <!-- Qualifications -->
                    <div class="info-card">
                        <h5><i class="fas fa-graduation-cap me-2"></i>Qualifications & Training</h5>
                        <?php 
                        $qualifications = explode("\n", $doctor['qualification'] ?? 'MBBS');
                        foreach ($qualifications as $qual): 
                        ?>
                        <div class="qualification-item">
                            <p class="mb-0"><?php echo trim($qual); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Reviews -->
                    <div class="info-card">
                        <h5><i class="fas fa-comments me-2"></i>Patient Reviews</h5>
                        <?php if (empty($reviews)): ?>
                            <p class="text-muted">No reviews yet.</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                            <div class="review-card">
                                <div class="d-flex">
                                    <img src="../assets/images/avatars/<?php echo $review['profile_image'] ?? 'default-patient.jpg'; ?>" alt="<?php echo $review['patient_name']; ?>" class="me-3">
                                    <div>
                                        <h6 class="mb-1"><?php echo $review['patient_name']; ?></h6>
                                        <div class="rating-stars mb-2" style="font-size: 0.9rem;">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="mb-1">"<?php echo $review['comment']; ?>"</p>
                                        <small class="text-muted"><?php echo formatDate($review['created_at']); ?></small>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Availability -->
                    <div class="info-card">
                        <h5><i class="fas fa-clock me-2"></i>Availability</h5>
                        <?php if (!empty($availability)): ?>
                            <?php foreach ($availability as $slot): ?>
                                <span class="availability-badge">
                                    <i class="fas fa-calendar-day me-1"></i><?php echo $slot['day']; ?>:
                                    <?php echo formatTime($slot['start']); ?> - <?php echo formatTime($slot['end']); ?>
                                </span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Availability not set</p>
                        <?php endif; ?>
                    </div>

                    <!-- Contact Info -->
                    <div class="info-card">
                        <h5><i class="fas fa-address-card me-2"></i>Contact Information</h5>
                        <p><i class="fas fa-envelope me-2 text-primary"></i> <?php echo $doctor['email']; ?></p>
                        <p><i class="fas fa-phone me-2 text-primary"></i> <?php echo $doctor['phone'] ?? 'Not available'; ?></p>
                        <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> Delthota Divisional Hospital</p>
                    </div>

                    <!-- Quick Actions -->
                    <div class="info-card">
                        <h5><i class="fas fa-cog me-2"></i>Quick Actions</h5>
                        <?php if (isPatient()): ?>
                            <a href="../patient/book-appointment.php?doctor_id=<?php echo $doctor['id']; ?>" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                            </a>
                        <?php endif; ?>
                        <a href="doctors.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-arrow-left me-2"></i>Back to Doctors
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>