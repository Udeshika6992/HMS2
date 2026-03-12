<?php
$page_title = 'View Department';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$dept_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT d.*, u.full_name as head_doctor_name
        FROM departments d
        LEFT JOIN users u ON d.head_doctor_id = u.id
        WHERE d.id = $dept_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Department not found';
    redirect('index.php');
}

$department = mysqli_fetch_assoc($result);

// Get doctors in this department
$doctors_sql = "SELECT u.*, d.specialization, d.qualification, d.experience
                FROM users u
                JOIN doctors d ON u.id = d.user_id
                WHERE d.department_id = $dept_id AND u.role = 'doctor'
                ORDER BY u.full_name";
$doctors_result = mysqli_query($conn, $doctors_sql);

// Get appointment statistics
$stats_sql = "SELECT 
                COUNT(*) as total_appointments,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending
              FROM appointments a
              WHERE a.doctor_id IN (SELECT user_id FROM doctors WHERE department_id = $dept_id)";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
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
                <h1 class="h2">Department Details</h1>
                <div>
                    <a href="edit.php?id=<?php echo $dept_id; ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="assign-head.php?id=<?php echo $dept_id; ?>" class="btn btn-sm btn-info">
                        <i class="fas fa-user-tie"></i> Assign Head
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
                            <i class="fas <?php echo $department['icon'] ?? 'fa-building'; ?> fa-4x text-primary mb-3"></i>
                            <h3><?php echo $department['name']; ?></h3>
                            
                            <div class="row mt-4">
                                <div class="col-6">
                                    <h5><?php echo mysqli_num_rows($doctors_result); ?></h5>
                                    <small class="text-muted">Doctors</small>
                                </div>
                                <div class="col-6">
                                    <h5><?php echo $stats['total_appointments'] ?? 0; ?></h5>
                                    <small class="text-muted">Appointments</small>
                                </div>
                            </div>
                            
                            <?php if ($department['head_doctor_name']): ?>
                                <div class="mt-3 p-2 bg-light rounded">
                                    <strong>Head of Department:</strong><br>
                                    <?php echo $department['head_doctor_name']; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8 mb-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Description</h5>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br($department['description'] ?? 'No description available.'); ?></p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5>Doctors in this Department</h5>
                        </div>
                        <div class="card-body">
                            <?php if (mysqli_num_rows($doctors_result) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Specialization</th>
                                                <th>Experience</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($doc = mysqli_fetch_assoc($doctors_result)): ?>
                                                <tr>
                                                    <td><?php echo $doc['full_name']; ?></td>
                                                    <td><?php echo $doc['specialization']; ?></td>
                                                    <td><?php echo $doc['experience']; ?> years</td>
                                                    <td>
                                                        <a href="../doctors/view.php?id=<?php echo $doc['id']; ?>" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">No doctors assigned to this department yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>