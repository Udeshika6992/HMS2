<?php
$page_title = 'View Doctor';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctor = getDoctorDetails($user_id);

if (!$doctor) {
    $_SESSION['error'] = 'Doctor not found';
    redirect('index.php');
}

// Get doctor's appointments
$appt_sql = "SELECT a.*, u.full_name as patient_name 
             FROM appointments a 
             JOIN users u ON a.patient_id = u.id 
             WHERE a.doctor_id = $user_id 
             ORDER BY a.appointment_date DESC 
             LIMIT 10";
$appt_result = mysqli_query($conn, $appt_sql);

// Get doctor's patients count
$patient_count_sql = "SELECT COUNT(DISTINCT patient_id) as count FROM appointments WHERE doctor_id = $user_id";
$patient_count_result = mysqli_query($conn, $patient_count_sql);
$patient_count = mysqli_fetch_assoc($patient_count_result)['count'];

// Get average rating
$rating_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
               FROM feedback WHERE doctor_id = $user_id";
$rating_result = mysqli_query($conn, $rating_sql);
$rating_data = mysqli_fetch_assoc($rating_result);
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Doctor Details</h1>
                <div>
                    <a href="edit.php?id=<?php echo $user_id; ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="set-schedule.php?id=<?php echo $user_id; ?>" class="btn btn-sm btn-info">
                        <i class="fas fa-clock"></i> Schedule
                    </a>
                    <a href="index.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="../../assets/images/avatars/<?php echo $doctor['profile_image'] ?? 'default-avatar.png'; ?>" 
                                 alt="Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">
                            <h4><?php echo $doctor['full_name']; ?></h4>
                            <p class="text-primary fw-bold"><?php echo $doctor['specialization']; ?></p>
                            <p>
                                <?php if ($doctor['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </p>
                            
                            <div class="row mt-3">
                                <div class="col-6">
                                    <h5><?php echo $doctor['experience'] ?? '0'; ?></h5>
                                    <small class="text-muted">Years Exp</small>
                                </div>
                                <div class="col-6">
                                    <h5><?php echo $patient_count; ?></h5>
                                    <small class="text-muted">Patients</small>
                                </div>
                            </div>
                            
                            <?php if ($rating_data['total_reviews'] > 0): ?>
                                <div class="mt-3">
                                    <div class="text-warning">
                                        <?php 
                                        $avg = round($rating_data['avg_rating'], 1);
                                        for ($i = 1; $i <= 5; $i++): 
                                        ?>
                                            <i class="fas fa-star<?php echo $i <= $avg ? '' : ($i - 0.5 <= $avg ? '-half-alt' : '-o'); ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <small class="text-muted"><?php echo $rating_data['total_reviews']; ?> reviews</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8 mb-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Professional Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="width: 150px;">Full Name:</th>
                                    <td><?php echo $doctor['full_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Username:</th>
                                    <td><?php echo $doctor['username']; ?></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td><?php echo $doctor['email']; ?></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td><?php echo $doctor['phone'] ?? 'Not provided'; ?></td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td><?php echo $doctor['address'] ?? 'Not provided'; ?></td>
                                </tr>
                                <tr>
                                    <th>Specialization:</th>
                                    <td><?php echo $doctor['specialization'] ?? 'Not specified'; ?></td>
                                </tr>
                                <tr>
                                    <th>Qualification:</th>
                                    <td><?php echo $doctor['qualification'] ?? 'Not specified'; ?></td>
                                </tr>
                                <tr>
                                    <th>Experience:</th>
                                    <td><?php echo $doctor['experience'] ?? '0'; ?> years</td>
                                </tr>
                                <tr>
                                    <th>Department:</th>
                                    <td><?php echo $doctor['department_name'] ?? 'Not assigned'; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Schedule & Availability</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($doctor['available_days']): ?>
                                <p><strong>Available Days:</strong> <?php echo $doctor['available_days']; ?></p>
                                <p><strong>Available Time:</strong> 
                                    <?php echo $doctor['available_time_start'] ? formatTime($doctor['available_time_start']) . ' - ' . formatTime($doctor['available_time_end']) : 'Not set'; ?>
                                </p>
                            <?php else: ?>
                                <p class="text-muted">Schedule not set</p>
                                <a href="set-schedule.php?id=<?php echo $user_id; ?>" class="btn btn-sm btn-primary">
                                    Set Schedule
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($doctor['about']): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>About</h5>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br($doctor['about']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5>Recent Appointments</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Patient</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($appt_result && mysqli_num_rows($appt_result) > 0): ?>
                                            <?php while($apt = mysqli_fetch_assoc($appt_result)): ?>
                                                <tr>
                                                    <td><?php echo $apt['patient_name']; ?></td>
                                                    <td><?php echo formatDate($apt['appointment_date']); ?></td>
                                                    <td><?php echo formatTime($apt['appointment_time']); ?></td>
                                                    <td>
                                                        <?php 
                                                        $status_class = '';
                                                        switch($apt['status']) {
                                                            case 'confirmed': $status_class = 'badge bg-success'; break;
                                                            case 'pending': $status_class = 'badge bg-warning'; break;
                                                            case 'completed': $status_class = 'badge bg-info'; break;
                                                            case 'cancelled': $status_class = 'badge bg-danger'; break;
                                                        }
                                                        ?>
                                                        <span class="<?php echo $status_class; ?>"><?php echo ucfirst($apt['status']); ?></span>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center">No appointments found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>