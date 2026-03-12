<?php
$page_title = 'View User';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = getUserDetails($user_id);

if (!$user) {
    $_SESSION['error'] = 'User not found';
    redirect('index.php');
}

// Get additional details based on role
$additional_info = null;
if ($user['role'] == 'doctor') {
    $sql = "SELECT * FROM doctors WHERE user_id = $user_id";
    $result = mysqli_query($conn, $sql);
    $additional_info = mysqli_fetch_assoc($result);
} elseif ($user['role'] == 'patient') {
    $sql = "SELECT * FROM patients WHERE user_id = $user_id";
    $result = mysqli_query($conn, $sql);
    $additional_info = mysqli_fetch_assoc($result);
}

// Get recent activity
$activity_sql = "SELECT * FROM activity_logs WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 10";
$activity_result = mysqli_query($conn, $activity_sql);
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
                <h1 class="h2">User Details</h1>
                <div>
                    <a href="edit.php?id=<?php echo $user_id; ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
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
                            <img src="../../assets/images/avatars/<?php echo $user['profile_image'] ?? 'default-avatar.png'; ?>" 
                                 alt="Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">
                            <h4><?php echo $user['full_name']; ?></h4>
                            <p class="text-muted">@<?php echo $user['username']; ?></p>
                            <p>
                                <?php 
                                $role_class = '';
                                switch($user['role']) {
                                    case 'admin':
                                        $role_class = 'badge bg-danger';
                                        break;
                                    case 'doctor':
                                        $role_class = 'badge bg-success';
                                        break;
                                    case 'patient':
                                        $role_class = 'badge bg-info';
                                        break;
                                }
                                ?>
                                <span class="<?php echo $role_class; ?>"><?php echo ucfirst($user['role']); ?></span>
                                <?php if ($user['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </p>
                            <p class="text-muted"><i class="fas fa-calendar-alt me-2"></i>Joined: <?php echo formatDate($user['created_at']); ?></p>
                            <p class="text-muted"><i class="fas fa-clock me-2"></i>Last Login: <?php echo $user['last_login'] ? formatDate($user['last_login'], 'd M Y H:i') : 'Never'; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Contact Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="width: 150px;">Email:</th>
                                    <td><?php echo $user['email']; ?></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td><?php echo $user['phone'] ?? 'Not provided'; ?></td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td><?php echo $user['address'] ?? 'Not provided'; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <?php if ($additional_info): ?>
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5><?php echo ucfirst($user['role']); ?> Details</h5>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <?php if ($user['role'] == 'doctor'): ?>
                                        <tr>
                                            <th style="width: 150px;">Specialization:</th>
                                            <td><?php echo $additional_info['specialization'] ?? 'Not specified'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Qualification:</th>
                                            <td><?php echo $additional_info['qualification'] ?? 'Not specified'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Experience:</th>
                                            <td><?php echo $additional_info['experience'] ?? '0'; ?> years</td>
                                        </tr>
                                        <tr>
                                            <th>Available Days:</th>
                                            <td><?php echo $additional_info['available_days'] ?? 'Not set'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Available Time:</th>
                                            <td><?php echo $additional_info['available_time_start'] ? formatTime($additional_info['available_time_start']) . ' - ' . formatTime($additional_info['available_time_end']) : 'Not set'; ?></td>
                                        </tr>
                                    <?php elseif ($user['role'] == 'patient'): ?>
                                        <tr>
                                            <th style="width: 150px;">Date of Birth:</th>
                                            <td><?php echo $additional_info['date_of_birth'] ? formatDate($additional_info['date_of_birth']) : 'Not provided'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Gender:</th>
                                            <td><?php echo ucfirst($additional_info['gender'] ?? 'Not specified'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Blood Group:</th>
                                            <td><?php echo $additional_info['blood_group'] ?? 'Not specified'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Emergency Contact:</th>
                                            <td><?php echo $additional_info['emergency_name'] ? $additional_info['emergency_name'] . ' - ' . $additional_info['emergency_contact'] : 'Not provided'; ?></td>
                                        </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Recent Activity</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>IP Address</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($activity_result && mysqli_num_rows($activity_result) > 0): ?>
                                            <?php while($log = mysqli_fetch_assoc($activity_result)): ?>
                                                <tr>
                                                    <td><?php echo $log['action']; ?></td>
                                                    <td><?php echo $log['ip_address'] ?? '-'; ?></td>
                                                    <td><?php echo formatDate($log['created_at'], 'd M Y H:i'); ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3" class="text-center">No activity found</td>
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