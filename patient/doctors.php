<?php
$page_title = 'Our Doctors';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$specialization = isset($_GET['specialization']) ? sanitize($_GET['specialization']) : '';

// Build query
$sql = "SELECT u.id, u.full_name, u.profile_image, u.email, u.phone,
               d.specialization, d.qualification, d.experience, d.about,
               dep.name as department_name,
               (SELECT AVG(rating) FROM feedback WHERE doctor_id = u.id) as avg_rating,
               (SELECT COUNT(*) FROM feedback WHERE doctor_id = u.id) as review_count
        FROM users u
        JOIN doctors d ON u.id = d.user_id
        LEFT JOIN departments dep ON d.department_id = dep.id
        WHERE u.role = 'doctor' AND u.is_active = 1";

if ($search) {
    $sql .= " AND (u.full_name LIKE '%$search%' OR d.specialization LIKE '%$search%' OR dep.name LIKE '%$search%')";
}
if ($specialization) {
    $sql .= " AND d.specialization = '$specialization'";
}

$sql .= " ORDER BY avg_rating DESC, u.full_name ASC";

$result = mysqli_query($conn, $sql);

// Get unique specializations for filter
$spec_sql = "SELECT DISTINCT specialization FROM doctors WHERE specialization IS NOT NULL ORDER BY specialization";
$spec_result = mysqli_query($conn, $spec_sql);
?>
<?php include '../includes/patient-header.php'; ?>

<div class="doctors-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-user-md"></i>
            Our Doctors
        </h1>
    </div>

    <!-- Search and Filter -->
    <div class="filter-section">
        <form method="GET" action="" class="filter-form">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search by name, specialization, or department..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="filter-box">
                <select name="specialization">
                    <option value="">All Specializations</option>
                    <?php while($spec = mysqli_fetch_assoc($spec_result)): ?>
                        <option value="<?php echo $spec['specialization']; ?>" 
                                <?php echo $specialization == $spec['specialization'] ? 'selected' : ''; ?>>
                            <?php echo $spec['specialization']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn-filter">Apply Filters</button>
            </div>
        </form>
    </div>

    <!-- Doctors Grid -->
    <div class="doctors-grid">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while($doctor = mysqli_fetch_assoc($result)): ?>
                <div class="doctor-card">
                    <div class="doctor-header">
                        <div class="doctor-avatar">
                            <?php echo strtoupper(substr($doctor['full_name'], 0, 1)); ?>
                        </div>
                        <h3>Dr. <?php echo $doctor['full_name']; ?></h3>
                        <p class="specialization"><?php echo $doctor['specialization']; ?></p>
                    </div>

                    <div class="doctor-body">
                        <div class="doctor-info">
                            <div class="info-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><?php echo $doctor['qualification'] ?? 'MBBS'; ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-briefcase"></i>
                                <span><?php echo $doctor['experience']; ?> years experience</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-building"></i>
                                <span><?php echo $doctor['department_name'] ?? 'General'; ?></span>
                            </div>
                        </div>

                        <?php if ($doctor['about']): ?>
                            <p class="doctor-about"><?php echo substr($doctor['about'], 0, 100); ?>...</p>
                        <?php endif; ?>

                        <div class="doctor-rating">
                            <?php 
                            $rating = round($doctor['avg_rating'] ?? 0, 1);
                            for($i = 1; $i <= 5; $i++): 
                                if($i <= floor($rating)) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif($i - 0.5 <= $rating) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            endfor;
                            ?>
                            <span>(<?php echo $doctor['review_count'] ?? 0; ?> reviews)</span>
                        </div>
                    </div>

                    <div class="doctor-footer">
                        <a href="doctor-details.php?id=<?php echo $doctor['id']; ?>" class="btn-view">
                            <i class="fas fa-eye"></i> View Profile
                        </a>
                        <a href="book-appointment.php?doctor_id=<?php echo $doctor['id']; ?>" class="btn-book">
                            <i class="fas fa-calendar-plus"></i> Book Appointment
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-md"></i>
                <h3>No Doctors Found</h3>
                <p>Try adjusting your search filters.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.doctors-page {
    padding: 20px;
}

/* Page Header */
.page-header {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

/* Filter Section */
.filter-section {
    background: white;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.filter-form {
    display: flex;
    gap: 15px;
    align-items: center;
}

.search-box {
    flex: 2;
    position: relative;
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #10b981;
}

.search-box input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s;
}

.search-box input:focus {
    border-color: #10b981;
    outline: none;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.filter-box {
    flex: 1;
    display: flex;
    gap: 10px;
}

.filter-box select {
    flex: 1;
    padding: 12px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 0.95rem;
}

.btn-filter {
    padding: 12px 25px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-filter:hover {
    background: #059669;
    transform: translateY(-2px);
}

/* Doctors Grid */
.doctors-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.doctor-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
}

.doctor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(16, 185, 129, 0.15);
}

.doctor-header {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 25px 20px;
    text-align: center;
}

.doctor-avatar {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    margin: 0 auto 15px;
    border: 3px solid white;
}

.doctor-header h3 {
    margin: 0 0 5px 0;
    font-size: 1.2rem;
}

.doctor-header .specialization {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.doctor-body {
    padding: 20px;
    flex: 1;
}

.doctor-info {
    margin-bottom: 15px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #f1f3f5;
    color: #4b5563;
    font-size: 0.9rem;
}

.info-item i {
    width: 20px;
    color: #10b981;
}

.info-item:last-child {
    border-bottom: none;
}

.doctor-about {
    color: #6c757d;
    font-size: 0.85rem;
    line-height: 1.5;
    margin-bottom: 15px;
    font-style: italic;
}

.doctor-rating {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #ffc107;
    font-size: 0.9rem;
}

.doctor-rating span {
    color: #6c757d;
    font-size: 0.8rem;
    margin-left: 5px;
}

.doctor-footer {
    display: flex;
    border-top: 1px solid #e9ecef;
}

.btn-view, .btn-book {
    flex: 1;
    padding: 15px;
    text-align: center;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-view {
    background: #f8f9fa;
    color: #10b981;
}

.btn-book {
    background: #10b981;
    color: white;
}

.btn-view:hover {
    background: #e9ecef;
}

.btn-book:hover {
    background: #059669;
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 16px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #1f2937;
}

/* Responsive */
@media (max-width: 992px) {
    .doctors-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .filter-form {
        flex-direction: column;
    }
    
    .filter-box {
        width: 100%;
    }
}

@media (max-width: 768px) {
    .doctors-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>