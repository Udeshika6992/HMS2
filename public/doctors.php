<?php
$page_title = 'Our Doctors';
require_once '../functions.php';

// Get search parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$department = isset($_GET['department']) ? sanitize($_GET['department']) : '';
$specialization = isset($_GET['specialization']) ? sanitize($_GET['specialization']) : '';

// Build query
$sql = "SELECT u.*, d.specialization, d.qualification, d.experience, d.about, dep.name as department_name 
        FROM users u 
        JOIN doctors d ON u.id = d.user_id 
        LEFT JOIN departments dep ON d.department_id = dep.id
        WHERE u.role = 'doctor' AND u.is_active = 1";

if ($search) {
    $sql .= " AND (u.full_name LIKE '%$search%' OR d.specialization LIKE '%$search%')";
}
if ($department) {
    $sql .= " AND d.department_id = '$department'";
}
if ($specialization) {
    $sql .= " AND d.specialization LIKE '%$specialization%'";
}

$sql .= " ORDER BY d.experience DESC";

$result = mysqli_query($conn, $sql);
$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}

// Get all departments for filter
$dept_sql = "SELECT * FROM departments ORDER BY name ASC";
$dept_result = mysqli_query($conn, $dept_sql);
$departments = [];
while ($row = mysqli_fetch_assoc($dept_result)) {
    $departments[] = $row;
}

// Get all specializations for filter
$spec_sql = "SELECT DISTINCT specialization FROM doctors ORDER BY specialization ASC";
$spec_result = mysqli_query($conn, $spec_sql);
$specializations = [];
while ($row = mysqli_fetch_assoc($spec_result)) {
    $specializations[] = $row['specialization'];
}
?>
<?php include '../includes/header.php'; ?>

<style>
.doctors-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.filter-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}
.doctor-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s;
    height: 100%;
    margin-bottom: 30px;
}
.doctor-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}
.doctor-card img {
    width: 100%;
    height: 300px;
    object-fit: cover;
}
.doctor-info {
    padding: 20px;
}
.doctor-name {
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 5px;
}
.doctor-specialty {
    color: #667eea;
    font-weight: 500;
    margin-bottom: 10px;
}
.doctor-dept {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 10px;
}
.doctor-dept i {
    margin-right: 5px;
    color: #667eea;
}
.doctor-exp {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 15px;
}
.doctor-exp i {
    margin-right: 5px;
    color: #667eea;
}
.doctor-about {
    color: #777;
    font-size: 0.95rem;
    margin-bottom: 20px;
    line-height: 1.6;
}
</style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="doctors-hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Our Expert Doctors</h1>
        <p class="lead">Meet our team of experienced and dedicated medical professionals</p>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-4">
    <div class="container">
        <div class="filter-card">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Search Doctors</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" name="search" placeholder="Name or specialization" value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select class="form-select" name="department">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>" <?php echo $department == $dept['id'] ? 'selected' : ''; ?>>
                                <?php echo $dept['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Specialization</label>
                    <select class="form-select" name="specialization">
                        <option value="">All Specializations</option>
                        <?php foreach ($specializations as $spec): ?>
                            <option value="<?php echo $spec; ?>" <?php echo $specialization == $spec ? 'selected' : ''; ?>>
                                <?php echo $spec; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Doctors Grid -->
<section class="py-4">
    <div class="container">
        <?php if (empty($doctors)): ?>
            <div class="text-center py-5">
                <i class="fas fa-user-md fa-4x text-muted mb-3"></i>
                <h3>No Doctors Found</h3>
                <p class="text-muted">Try adjusting your search filters.</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($doctors as $doctor): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="doctor-card">
                        <img src="../assets/images/avatars/<?php echo $doctor['profile_image'] ?? 'default-doctor.jpg'; ?>" alt="<?php echo $doctor['full_name']; ?>">
                        <div class="doctor-info">
                            <h4 class="doctor-name"><?php echo $doctor['full_name']; ?></h4>
                            <p class="doctor-specialty"><?php echo $doctor['specialization']; ?></p>
                            <p class="doctor-dept">
                                <i class="fas fa-building"></i> <?php echo $doctor['department_name'] ?? 'General'; ?>
                            </p>
                            <p class="doctor-exp">
                                <i class="fas fa-briefcase"></i> <?php echo $doctor['experience']; ?> years experience
                            </p>
                            <p class="doctor-about"><?php echo substr($doctor['about'] ?? 'Experienced medical professional dedicated to patient care.', 0, 100); ?>...</p>
                            <a href="doctor-details.php?id=<?php echo $doctor['id']; ?>" class="btn btn-primary w-100">
                                <i class="fas fa-user-md me-2"></i>View Profile
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>