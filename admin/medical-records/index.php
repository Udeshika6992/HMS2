<?php
$page_title = 'Medical Records';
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
$date_from = isset($_GET['date_from']) ? sanitize($_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? sanitize($_GET['date_to']) : '';

// Build query
$sql = "SELECT mr.*, 
               pat.full_name as patient_name,
               doc.full_name as doctor_name
        FROM medical_records mr
        JOIN users pat ON mr.patient_id = pat.id
        JOIN users doc ON mr.doctor_id = doc.id
        WHERE 1=1";

if ($search) {
    $sql .= " AND (pat.full_name LIKE '%$search%' OR doc.full_name LIKE '%$search%' OR mr.diagnosis LIKE '%$search%')";
}
if ($patient_id) {
    $sql .= " AND mr.patient_id = $patient_id";
}
if ($doctor_id) {
    $sql .= " AND mr.doctor_id = $doctor_id";
}
if ($date_from) {
    $sql .= " AND mr.record_date >= '$date_from'";
}
if ($date_to) {
    $sql .= " AND mr.record_date <= '$date_to'";
}
$sql .= " ORDER BY mr.record_date DESC";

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
                <h1 class="h2">Medical Records</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="export.php" class="btn btn-sm btn-success me-2">
                        <i class="fas fa-download"></i> Export
                    </a>
                    <a href="backup.php" class="btn btn-sm btn-info me-2">
                        <i class="fas fa-database"></i> Backup
                    </a>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" placeholder="Patient, doctor, diagnosis..." value="<?php echo htmlspecialchars($search); ?>">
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
                        <div class="col-md-3">
                            <label class="form-label">Date Range</label>
                            <div class="input-group">
                                <input type="date" class="form-control" name="date_from" value="<?php echo $date_from; ?>">
                                <input type="date" class="form-control" name="date_to" value="<?php echo $date_to; ?>">
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Records Table -->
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
                                    <th>Follow Up</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while($record = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo $record['id']; ?></td>
                                            <td><?php echo formatDate($record['record_date']); ?></td>
                                            <td><?php echo $record['patient_name']; ?></td>
                                            <td><?php echo $record['doctor_name']; ?></td>
                                            <td><?php echo substr($record['diagnosis'] ?? '', 0, 50); ?></td>
                                            <td><?php echo $record['follow_up_date'] ? formatDate($record['follow_up_date']) : '-'; ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="view.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-info" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="../doctor/view-medical-record.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="delete.php?id=<?php echo $record['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this record?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No medical records found</td>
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