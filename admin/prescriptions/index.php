<?php
$page_title = 'Manage Prescriptions';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get filter parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;

// Build query
$sql = "SELECT p.*, 
               pat.full_name as patient_name,
               doc.full_name as doctor_name,
               (SELECT COUNT(*) FROM prescription_items WHERE prescription_id = p.id) as item_count
        FROM prescriptions p
        JOIN users pat ON p.patient_id = pat.id
        JOIN users doc ON p.doctor_id = doc.id
        WHERE 1=1";

if ($search) {
    $sql .= " AND (pat.full_name LIKE '%$search%' OR doc.full_name LIKE '%$search%')";
}
if ($patient_id) {
    $sql .= " AND p.patient_id = $patient_id";
}
if ($doctor_id) {
    $sql .= " AND p.doctor_id = $doctor_id";
}
$sql .= " ORDER BY p.prescribed_date DESC";

$result = mysqli_query($conn, $sql);

// Get patients for filter
$patients_sql = "SELECT id, full_name FROM users WHERE role = 'patient' ORDER BY full_name";
$patients_result = mysqli_query($conn, $patients_sql);

// Get doctors for filter
$doctors_sql = "SELECT u.id, u.full_name FROM users u JOIN doctors d ON u.id = d.user_id WHERE u.role = 'doctor' ORDER BY u.full_name";
$doctors_result = mysqli_query($conn, $doctors_sql);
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
                <h1 class="h2">Prescriptions</h1>
            </div>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" placeholder="Patient or doctor name..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3">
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
                        <div class="col-md-3">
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
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Prescriptions Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Diagnosis</th>
                                    <th>Items</th>
                                    <th>Valid Until</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while($presc = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo $presc['id']; ?></td>
                                            <td><?php echo formatDate($presc['prescribed_date']); ?></td>
                                            <td><?php echo $presc['patient_name']; ?></td>
                                            <td><?php echo $presc['doctor_name']; ?></td>
                                            <td><?php echo substr($presc['diagnosis'] ?? '', 0, 50); ?></td>
                                            <td><span class="badge bg-info"><?php echo $presc['item_count']; ?></span></td>
                                            <td><?php echo $presc['valid_until'] ? formatDate($presc['valid_until']) : '-'; ?></td>
                                            <td>
                                                <a href="view.php?id=<?php echo $presc['id']; ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <a href="delete.php?id=<?php echo $presc['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this prescription?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No prescriptions found</td>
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