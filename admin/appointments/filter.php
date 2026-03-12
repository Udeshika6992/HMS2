<?php
$page_title = 'Filter Appointments';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get filter type
$filter = isset($_GET['type']) ? sanitize($_GET['type']) : '';

// Build filter conditions
$where = "1=1";
$title = "All Appointments";

switch($filter) {
    case 'today':
        $where = "a.appointment_date = CURDATE()";
        $title = "Today's Appointments";
        break;
    case 'tomorrow':
        $where = "a.appointment_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY)";
        $title = "Tomorrow's Appointments";
        break;
    case 'week':
        $where = "YEARWEEK(a.appointment_date) = YEARWEEK(CURDATE())";
        $title = "This Week's Appointments";
        break;
    case 'month':
        $where = "MONTH(a.appointment_date) = MONTH(CURDATE()) AND YEAR(a.appointment_date) = YEAR(CURDATE())";
        $title = "This Month's Appointments";
        break;
    case 'pending':
        $where = "a.status = 'pending'";
        $title = "Pending Appointments";
        break;
    case 'confirmed':
        $where = "a.status = 'confirmed'";
        $title = "Confirmed Appointments";
        break;
    case 'completed':
        $where = "a.status = 'completed'";
        $title = "Completed Appointments";
        break;
    case 'cancelled':
        $where = "a.status = 'cancelled'";
        $title = "Cancelled Appointments";
        break;
}

// Build query
$sql = "SELECT a.*, 
               doc.full_name as doctor_name, 
               pat.full_name as patient_name
        FROM appointments a 
        JOIN users doc ON a.doctor_id = doc.id 
        JOIN users pat ON a.patient_id = pat.id 
        WHERE $where
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = mysqli_query($conn, $sql);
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
                <h1 class="h2"><?php echo $title; ?></h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to All Appointments
                </a>
            </div>
            
            <!-- Quick Filter Buttons -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Quick Filters</h5>
                    <div class="btn-group flex-wrap">
                        <a href="filter.php?type=today" class="btn btn-outline-primary <?php echo $filter == 'today' ? 'active' : ''; ?>">Today</a>
                        <a href="filter.php?type=tomorrow" class="btn btn-outline-primary <?php echo $filter == 'tomorrow' ? 'active' : ''; ?>">Tomorrow</a>
                        <a href="filter.php?type=week" class="btn btn-outline-primary <?php echo $filter == 'week' ? 'active' : ''; ?>">This Week</a>
                        <a href="filter.php?type=month" class="btn btn-outline-primary <?php echo $filter == 'month' ? 'active' : ''; ?>">This Month</a>
                        <a href="filter.php?type=pending" class="btn btn-outline-warning <?php echo $filter == 'pending' ? 'active' : ''; ?>">Pending</a>
                        <a href="filter.php?type=confirmed" class="btn btn-outline-success <?php echo $filter == 'confirmed' ? 'active' : ''; ?>">Confirmed</a>
                        <a href="filter.php?type=completed" class="btn btn-outline-info <?php echo $filter == 'completed' ? 'active' : ''; ?>">Completed</a>
                        <a href="filter.php?type=cancelled" class="btn btn-outline-danger <?php echo $filter == 'cancelled' ? 'active' : ''; ?>">Cancelled</a>
                    </div>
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
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while($apt = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo $apt['id']; ?></td>
                                            <td><?php echo $apt['patient_name']; ?></td>
                                            <td><?php echo $apt['doctor_name']; ?></td>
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
                                            <td>
                                                <a href="view.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No appointments found</td>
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