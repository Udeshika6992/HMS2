<?php
$page_title = 'Doctor Details';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get doctor details
$sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about,
               d.available_days, d.available_time_start, d.available_time_end,
               dep.name as department_name
        FROM users u
        JOIN doctors d ON u.id = d.user_id
        LEFT JOIN departments dep ON d.department_id = dep.id
        WHERE u.id = $doctor_id AND u.role = 'doctor' AND u.is_active = 1";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Doctor not found';
    redirect('doctors.php');
}

$doctor = mysqli_fetch_assoc($result);

// Get doctor's reviews
$reviews_sql = "SELECT f.*, u.full_name as patient_name, u.profile_image
                FROM feedback f
                JOIN users u ON f.patient_id = u.id
                WHERE f.doctor_id = $doctor_id
                ORDER BY f.created_at DESC
                LIMIT 10";
$reviews_result = mysqli_query($conn, $reviews_sql);

// Get average rating
$rating_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as review_count
               FROM feedback
               WHERE doctor_id = $doctor_id";
$rating_result = mysqli_query($conn, $rating_sql);
$rating = mysqli_fetch_assoc($rating_result);
?>
<?php include '../includes/patient-header.php'; ?>

<div class="doctor-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-user-md"></i>
            Doctor Profile
        </h1>
        <div class="header-actions">
            <a href="doctors.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Doctors
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Doctor Profile Card -->
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($doctor['full_name'], 0, 1)); ?>
                    </div>
                    <h2>Dr. <?php echo $doctor['full_name']; ?></h2>
                    <p class="specialization"><?php echo $doctor['specialization']; ?></p>
                    
                    <div class="rating-display">
                        <?php 
                        $avg_rating = round($rating['avg_rating'] ?? 0, 1);
                        for($i = 1; $i <= 5; $i++): 
                            if($i <= floor($avg_rating)) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif($i - 0.5 <= $avg_rating) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        endfor;
                        ?>
                        <span><?php echo $avg_rating; ?> (<?php echo $rating['review_count'] ?? 0; ?> reviews)</span>
                    </div>
                </div>

                <div class="profile-body">
                    <div class="info-section">
                        <h6><i class="fas fa-graduation-cap"></i> Qualification</h6>
                        <p><?php echo $doctor['qualification'] ?? 'MBBS'; ?></p>
                    </div>

                    <div class="info-section">
                        <h6><i class="fas fa-briefcase"></i> Experience</h6>
                        <p><?php echo $doctor['experience']; ?> years of practice</p>
                    </div>

                    <div class="info-section">
                        <h6><i class="fas fa-building"></i> Department</h6>
                        <p><?php echo $doctor['department_name'] ?? 'General'; ?></p>
                    </div>

                    <div class="info-section">
                        <h6><i class="fas fa-envelope"></i> Email</h6>
                        <p><?php echo $doctor['email']; ?></p>
                    </div>

                    <?php if ($doctor['phone']): ?>
                    <div class="info-section">
                        <h6><i class="fas fa-phone-alt"></i> Contact</h6>
                        <p><?php echo $doctor['phone']; ?></p>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="profile-footer">
                    <a href="book-appointment.php?doctor_id=<?php echo $doctor_id; ?>" class="btn-book">
                        <i class="fas fa-calendar-plus"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>

        <!-- Doctor Details -->
        <div class="col-lg-8">
            <!-- About -->
            <div class="details-card">
                <h5><i class="fas fa-notes-medical"></i> About Dr. <?php echo $doctor['full_name']; ?></h5>
                <div class="about-content">
                    <?php if ($doctor['about']): ?>
                        <p><?php echo nl2br($doctor['about']); ?></p>
                    <?php else: ?>
                        <p class="text-muted">No biography available.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Availability Schedule -->
            <div class="details-card">
                <h5><i class="fas fa-clock"></i> Availability Schedule</h5>
                <?php if ($doctor['available_days']): ?>
                    <div class="schedule-grid">
                        <?php 
                        $days_map = [
                            'Mon' => 'Monday',
                            'Tue' => 'Tuesday',
                            'Wed' => 'Wednesday',
                            'Thu' => 'Thursday',
                            'Fri' => 'Friday',
                            'Sat' => 'Saturday',
                            'Sun' => 'Sunday'
                        ];
                        $available_days = explode(',', $doctor['available_days']);
                        foreach ($available_days as $day): 
                        ?>
                            <div class="schedule-item">
                                <span class="day"><?php echo $days_map[$day] ?? $day; ?></span>
                                <span class="time">
                                    <?php echo date('h:i A', strtotime($doctor['available_time_start'])); ?> - 
                                    <?php echo date('h:i A', strtotime($doctor['available_time_end'])); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Schedule not available</p>
                <?php endif; ?>
            </div>

            <!-- Reviews -->
            <div class="details-card">
                <h5><i class="fas fa-star"></i> Patient Reviews</h5>
                
                <?php if ($reviews_result && mysqli_num_rows($reviews_result) > 0): ?>
                    <div class="reviews-list">
                        <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="reviewer-info">
                                        <div class="reviewer-avatar">
                                            <?php echo strtoupper(substr($review['patient_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h6><?php echo $review['patient_name']; ?></h6>
                                            <div class="review-rating">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="review-date">
                                        <?php echo date('d M Y', strtotime($review['created_at'])); ?>
                                    </span>
                                </div>
                                <?php if ($review['comment']): ?>
                                    <p class="review-comment"><?php echo $review['comment']; ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No reviews yet.</p>
                <?php endif; ?>

                <div class="review-footer">
                    <a href="feedback.php?doctor_id=<?php echo $doctor_id; ?>" class="btn-review">
                        <i class="fas fa-star"></i> Write a Review
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.doctor-details-page {
    padding: 20px;
}

/* Page Header */
.page-header {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

/* Profile Card */
.profile-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    position: sticky;
    top: 90px;
}

.profile-header {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 30px 20px;
    text-align: center;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    background: rgba(255,255,255,0.2);
    border-radius: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: bold;
    margin: 0 auto 15px;
    border: 4px solid white;
}

.profile-header h2 {
    margin: 0 0 5px 0;
    font-size: 1.3rem;
}

.specialization {
    margin: 0 0 10px 0;
    opacity: 0.9;
}

.rating-display {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    color: #ffc107;
    font-size: 0.9rem;
}

.rating-display span {
    color: white;
    font-size: 0.8rem;
    margin-left: 5px;
}

.profile-body {
    padding: 25px;
}

.info-section {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
}

.info-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.info-section h6 {
    margin: 0 0 8px 0;
    color: #10b981;
    font-size: 0.9rem;
}

.info-section h6 i {
    margin-right: 8px;
}

.info-section p {
    margin: 0;
    color: #4b5563;
    line-height: 1.5;
}

.profile-footer {
    padding: 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.btn-book {
    display: block;
    width: 100%;
    padding: 15px;
    background: #10b981;
    color: white;
    text-align: center;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-book:hover {
    background: #059669;
    transform: translateY(-2px);
}

/* Details Cards */
.details-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 25px;
    margin-bottom: 25px;
}

.details-card h5 {
    margin: 0 0 20px 0;
    color: #1f2937;
    font-size: 1.1rem;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
}

.details-card h5 i {
    color: #10b981;
    margin-right: 8px;
}

.about-content {
    color: #4b5563;
    line-height: 1.7;
}

/* Schedule Grid */
.schedule-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.schedule-item {
    display: flex;
    align-items: center;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
}

.schedule-item .day {
    width: 100px;
    font-weight: 600;
    color: #1f2937;
}

.schedule-item .time {
    color: #10b981;
    font-weight: 500;
}

/* Reviews */
.reviews-list {
    margin-bottom: 20px;
}

.review-item {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
}

.review-item:last-child {
    border-bottom: none;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
}

.reviewer-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.reviewer-avatar {
    width: 40px;
    height: 40px;
    background: #10b981;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
}

.reviewer-info h6 {
    margin: 0 0 4px 0;
    font-size: 0.95rem;
}

.review-rating {
    color: #ffc107;
    font-size: 0.8rem;
}

.review-date {
    color: #6c757d;
    font-size: 0.8rem;
}

.review-comment {
    margin: 10px 0 0 52px;
    color: #4b5563;
    font-size: 0.9rem;
    line-height: 1.5;
}

.review-footer {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.btn-review {
    display: inline-block;
    padding: 12px 30px;
    background: #f8f9fa;
    color: #10b981;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-review:hover {
    background: #10b981;
    color: white;
}

/* Responsive */
@media (max-width: 992px) {
    .profile-card {
        position: static;
        margin-bottom: 25px;
    }
}

@media (max-width: 768px) {
    .review-header {
        flex-direction: column;
        gap: 8px;
    }
    
    .review-comment {
        margin-left: 0;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>