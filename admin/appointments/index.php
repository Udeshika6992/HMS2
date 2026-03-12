<?php
$page_title = 'Manage Appointments';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get filter parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$date_from = isset($_GET['date_from']) ? sanitize($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? sanitize($_GET['date_to']) : '';

// Build query
$sql = "SELECT a.*, 
               doc.full_name as doctor_name, 
               doc.email as doctor_email,
               pat.full_name as patient_name,
               pat.email as patient_email,
               d.specialization
        FROM appointments a 
        JOIN users doc ON a.doctor_id = doc.id 
        JOIN users pat ON a.patient_id = pat.id 
        LEFT JOIN doctors d ON doc.id = d.user_id
        WHERE 1=1";

if ($search) {
    $sql .= " AND (pat.full_name LIKE '%$search%' OR doc.full_name LIKE '%$search%')";
}
if ($doctor_id) {
    $sql .= " AND a.doctor_id = $doctor_id";
}
if ($patient_id) {
    $sql .= " AND a.patient_id = $patient_id";
}
if ($status) {
    $sql .= " AND a.status = '$status'";
}
if ($date_from) {
    $sql .= " AND a.appointment_date >= '$date_from'";
}
if ($date_to) {
    $sql .= " AND a.appointment_date <= '$date_to'";
}
$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = mysqli_query($conn, $sql);

// Get doctors for filter
$doctors_sql = "SELECT u.id, u.full_name FROM users u JOIN doctors d ON u.id = d.user_id WHERE u.role = 'doctor' ORDER BY u.full_name";
$doctors_result = mysqli_query($conn, $doctors_sql);

// Get patients for filter
$patients_sql = "SELECT id, full_name FROM users WHERE role = 'patient' ORDER BY full_name";
$patients_result = mysqli_query($conn, $patients_sql);

// Get statistics
$total_sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN appointment_date = CURDATE() THEN 1 ELSE 0 END) as today
              FROM appointments";
$total_result = mysqli_query($conn, $total_sql);
$stats = mysqli_fetch_assoc($total_result);
?>
<?php include '../../includes/header.php'; ?>


<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manage Appointments</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="statistics.php" class="btn btn-sm btn-info me-2">
                        <i class="fas fa-chart-bar"></i> Statistics
                    </a>
                    <a href="create.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> New Appointment
                    </a>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['total'] ?? 0; ?></h5>
                            <small>Total</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['today'] ?? 0; ?></h5>
                            <small>Today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['pending'] ?? 0; ?></h5>
                            <small>Pending</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['confirmed'] ?? 0; ?></h5>
                            <small>Confirmed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['completed'] ?? 0; ?></h5>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['cancelled'] ?? 0; ?></h5>
                            <small>Cancelled</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" placeholder="Patient or doctor name..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Doctor</label>
                            <select class="form-select" name="doctor_id">
                                <option value="">All Doctors</option>
                                <?php while($doc = mysqli_fetch_assoc($doctors_result)): ?>
                                    <option value="<?php echo $doc['id']; ?>" <?php echo $doctor_id == $doc['id'] ? 'selected' : ''; ?>>
                                        <?php echo $doc['full_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Patient</label>
                            <select class="form-select" name="patient_id">
                                <option value="">All Patients</option>
                                <?php while($pat = mysqli_fetch_assoc($patients_result)): ?>
                                    <option value="<?php echo $pat['id']; ?>" <?php echo $patient_id == $pat['id'] ? 'selected' : ''; ?>>
                                        <?php echo $pat['full_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="">All</option>
                                <option value="pending" <?php echo $status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $status == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $status == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $status == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date Range</label>
                            <div class="input-group">
                                <input type="date" class="form-control" name="date_from" value="<?php echo $date_from; ?>" placeholder="From">
                                <input type="date" class="form-control" name="date_to" value="<?php echo $date_to; ?>" placeholder="To">
                            </div>
                        </div>
                        <div class="col-md-12 d-flex justify-content-end">
                            <a href="index.php" class="btn btn-secondary me-2">Clear</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Appointments Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Booked On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while($apt = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo $apt['id']; ?></td>
                                            <td>
                                                <?php echo $apt['patient_name']; ?><br>
                                                <small class="text-muted"><?php echo $apt['patient_email']; ?></small>
                                            </td>
                                            <td>
                                                <?php echo $apt['doctor_name']; ?><br>
                                                <small class="text-muted"><?php echo $apt['doctor_email']; ?></small>
                                            </td>
                                            <td><?php echo $apt['specialization'] ?? '-'; ?></td>
                                            <td><?php echo formatDate($apt['appointment_date']); ?></td>
                                            <td><?php echo formatTime($apt['appointment_time']); ?></td>
                                            <td>
                                                <?php 
                                                $status_class = '';
                                                switch($apt['status']) {
                                                    case 'confirmed':
                                                        $status_class = 'badge bg-success';
                                                        break;
                                                    case 'pending':
                                                        $status_class = 'badge bg-warning';
                                                        break;
                                                    case 'completed':
                                                        $status_class = 'badge bg-info';
                                                        break;
                                                    case 'cancelled':
                                                        $status_class = 'badge bg-danger';
                                                        break;
                                                }
                                                ?>
                                                <span class="<?php echo $status_class; ?>"><?php echo ucfirst($apt['status']); ?></span>
                                            </td>
                                            <td><?php echo formatDate($apt['created_at']); ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="view.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-info" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="edit.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-success" title="Update Status" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $apt['id']; ?>">
                                                        <i class="fas fa-sync-alt"></i>
                                                    </button>
                                                    <a href="delete.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this appointment?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                                
                                                <!-- Status Update Modal -->
                                                <div class="modal fade" id="statusModal<?php echo $apt['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Update Appointment Status</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form method="POST" action="update-status.php">
                                                                <div class="modal-body">
                                                                    <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Current Status</label>
                                                                        <input type="text" class="form-control" value="<?php echo ucfirst($apt['status']); ?>" readonly>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">New Status</label>
                                                                        <select class="form-select" name="status" required>
                                                                            <option value="">Select Status</option>
                                                                            <option value="pending">Pending</option>
                                                                            <option value="confirmed">Confirmed</option>
                                                                            <option value="completed">Completed</option>
                                                                            <option value="cancelled">Cancelled</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-primary">Update Status</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No appointments found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>