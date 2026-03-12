<?php
$page_title = 'Appointment Report';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$from_date = isset($_GET['from_date']) ? sanitize($_GET['from_date']) : date('Y-m-d', strtotime('-30 days'));
$to_date = isset($_GET['to_date']) ? sanitize($_GET['to_date']) : date('Y-m-d');
$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';

// Build query for summary
$summary_sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    COUNT(DISTINCT patient_id) as unique_patients,
                    COUNT(DISTINCT doctor_id) as unique_doctors
                FROM appointments 
                WHERE appointment_date BETWEEN '$from_date' AND '$to_date'";
$summary_result = mysqli_query($conn, $summary_sql);
$summary = mysqli_fetch_assoc($summary_result);

// Daily breakdown
$daily_sql = "SELECT 
                appointment_date,
                COUNT(*) as total,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
              FROM appointments 
              WHERE appointment_date BETWEEN '$from_date' AND '$to_date'
              GROUP BY appointment_date
              ORDER BY appointment_date";
$daily_result = mysqli_query($conn, $daily_sql);

// Doctor breakdown
$doctor_sql = "SELECT 
                u.full_name as doctor_name,
                COUNT(a.id) as total,
                SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
                AVG(f.rating) as avg_rating
              FROM users u
              LEFT JOIN appointments a ON u.id = a.doctor_id 
                  AND a.appointment_date BETWEEN '$from_date' AND '$to_date'
              LEFT JOIN feedback f ON u.id = f.doctor_id
              WHERE u.role = 'doctor'
              GROUP BY u.id
              ORDER BY total DESC";
$doctor_result = mysqli_query($conn, $doctor_sql);

// Hourly distribution
$hourly_sql = "SELECT 
                HOUR(appointment_time) as hour,
                COUNT(*) as total
              FROM appointments 
              WHERE appointment_date BETWEEN '$from_date' AND '$to_date'
              GROUP BY HOUR(appointment_time)
              ORDER BY hour";
$hourly_result = mysqli_query($conn, $hourly_sql);

// Get doctors for filter
$doctors_sql = "SELECT u.id, u.full_name FROM users u JOIN doctors d ON u.id = d.user_id WHERE u.role = 'doctor'";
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
                <h1 class="h2">Appointment Report</h1>
                <div>
                    <a href="export-pdf.php?type=appointments&from=<?php echo $from_date; ?>&to=<?php echo $to_date; ?>" class="btn btn-sm btn-success">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <a href="index.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <!-- Date Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">From Date</label>
                            <input type="date" class="form-control" name="from_date" value="<?php echo $from_date; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">To Date</label>
                            <input type="date" class="form-control" name="to_date" value="<?php echo $to_date; ?>" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Apply Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Appointments</h6>
                            <h3><?php echo $summary['total'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Completed</h6>
                            <h3><?php echo $summary['completed'] ?? 0; ?></h3>
                            <small><?php echo $summary['total'] > 0 ? round(($summary['completed']/$summary['total'])*100, 1) : 0; ?>%</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Unique Patients</h6>
                            <h3><?php echo $summary['unique_patients'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6>Active Doctors</h6>
                            <h3><?php echo $summary['unique_doctors'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Daily Appointments</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="dailyChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="statusChart" style="height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Hourly Distribution -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Hourly Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="hourlyChart" style="height: 300px;"></canvas>
                </div>
            </div>
            
            <!-- Doctor Performance -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Doctor Performance</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Total Appointments</th>
                                    <th>Completed</th>
                                    <th>Completion Rate</th>
                                    <th>Avg Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($doc = mysqli_fetch_assoc($doctor_result)): ?>
                                    <tr>
                                        <td><?php echo $doc['doctor_name']; ?></td>
                                        <td><?php echo $doc['total']; ?></td>
                                        <td><?php echo $doc['completed']; ?></td>
                                        <td>
                                            <?php if($doc['total'] > 0): ?>
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" style="width: <?php echo ($doc['completed']/$doc['total'])*100; ?>%">
                                                        <?php echo round(($doc['completed']/$doc['total'])*100, 1); ?>%
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                0%
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($doc['avg_rating']): ?>
                                                <?php echo round($doc['avg_rating'], 1); ?> / 5
                                                <div class="text-warning">
                                                    <?php for($i=1; $i<=5; $i++): ?>
                                                        <i class="fas fa-star<?php echo $i <= round($doc['avg_rating']) ? '' : '-o'; ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            <?php else: ?>
                                                No ratings
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    <?php
    // Daily chart data
    $daily_labels = [];
    $daily_totals = [];
    mysqli_data_seek($daily_result, 0);
    while($row = mysqli_fetch_assoc($daily_result)) {
        $daily_labels[] = date('d M', strtotime($row['appointment_date']));
        $daily_totals[] = $row['total'];
    }
    
    // Hourly chart data
    $hourly_labels = [];
    $hourly_totals = [];
    mysqli_data_seek($hourly_result, 0);
    for($h=8; $h<=18; $h++) {
        $hourly_labels[] = $h . ':00';
        $found = false;
        mysqli_data_seek($hourly_result, 0);
        while($row = mysqli_fetch_assoc($hourly_result)) {
            if($row['hour'] == $h) {
                $hourly_totals[] = $row['total'];
                $found = true;
                break;
            }
        }
        if(!$found) {
            $hourly_totals[] = 0;
        }
    }
    ?>
    
    // Daily Chart
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($daily_labels); ?>,
            datasets: [{
                label: 'Appointments',
                data: <?php echo json_encode($daily_totals); ?>,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
    
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Confirmed', 'Pending', 'Completed', 'Cancelled'],
            datasets: [{
                data: [
                    <?php echo $summary['confirmed'] ?? 0; ?>,
                    <?php echo $summary['pending'] ?? 0; ?>,
                    <?php echo $summary['completed'] ?? 0; ?>,
                    <?php echo $summary['cancelled'] ?? 0; ?>
                ],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 206, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(255, 99, 132, 0.5)'
                ]
            }]
        }
    });
    
    // Hourly Chart
    const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
    new Chart(hourlyCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($hourly_labels); ?>,
            datasets: [{
                label: 'Appointments',
                data: <?php echo json_encode($hourly_totals); ?>,
                backgroundColor: 'rgba(153, 102, 255, 0.5)',
                borderColor: 'rgb(153, 102, 255)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>