<?php
$page_title = 'Appointment Statistics';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get date range
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');

// Monthly statistics
$monthly_sql = "SELECT 
                    DATE_FORMAT(appointment_date, '%Y-%m') as month,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                FROM appointments
                WHERE YEAR(appointment_date) = $year
                GROUP BY DATE_FORMAT(appointment_date, '%Y-%m')
                ORDER BY month";
$monthly_result = mysqli_query($conn, $monthly_sql);

// Daily statistics for selected month
$daily_sql = "SELECT 
                    appointment_date,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                FROM appointments
                WHERE YEAR(appointment_date) = $year AND MONTH(appointment_date) = $month
                GROUP BY appointment_date
                ORDER BY appointment_date";
$daily_result = mysqli_query($conn, $daily_sql);

// Doctor performance
$doctor_sql = "SELECT 
                    u.full_name as doctor_name,
                    COUNT(a.id) as total_appointments,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
                    AVG(CASE WHEN f.rating IS NOT NULL THEN f.rating ELSE NULL END) as avg_rating
                FROM users u
                LEFT JOIN appointments a ON u.id = a.doctor_id AND YEAR(a.appointment_date) = $year
                LEFT JOIN feedback f ON u.id = f.doctor_id
                WHERE u.role = 'doctor'
                GROUP BY u.id
                ORDER BY total_appointments DESC";
$doctor_result = mysqli_query($conn, $doctor_sql);

// Overall statistics
$overall_sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                FROM appointments
                WHERE YEAR(appointment_date) = $year";
$overall_result = mysqli_query($conn, $overall_sql);
$overall = mysqli_fetch_assoc($overall_result);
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
                <h1 class="h2">Appointment Statistics</h1>
                <div>
                    <form method="GET" class="d-inline">
                        <select name="year" class="form-select d-inline w-auto" style="display: inline-block !important; width: auto !important;">
                            <?php for($y = date('Y'); $y >= date('Y')-5; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>
                        <select name="month" class="form-select d-inline w-auto" style="display: inline-block !important; width: auto !important;">
                            <?php for($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>" <?php echo $m == $month ? 'selected' : ''; ?>><?php echo date('F', mktime(0,0,0,$m,1)); ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                    </form>
                    <a href="index.php" class="btn btn-sm btn-secondary ms-2">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <!-- Overall Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $overall['total'] ?? 0; ?></h3>
                            <small>Total</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $overall['confirmed'] ?? 0; ?></h3>
                            <small>Confirmed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $overall['pending'] ?? 0; ?></h3>
                            <small>Pending</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $overall['completed'] ?? 0; ?></h3>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $overall['cancelled'] ?? 0; ?></h3>
                            <small>Cancelled</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3><?php echo $overall['total'] > 0 ? round(($overall['completed'] / $overall['total']) * 100, 1) : 0; ?>%</h3>
                            <small>Success Rate</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Monthly Statistics - <?php echo $year; ?></h5>
                        </div>
                        <div class="card-body">
                            <canvas id="monthlyChart" style="height: 300px;"></canvas>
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
            
            <!-- Daily Statistics -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Daily Statistics - <?php echo date('F Y', mktime(0,0,0,$month,1,$year)); ?></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Confirmed</th>
                                    <th>Pending</th>
                                    <th>Completed</th>
                                    <th>Cancelled</th>
                                    <th>Success Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($daily_result && mysqli_num_rows($daily_result) > 0): ?>
                                    <?php while($day = mysqli_fetch_assoc($daily_result)): ?>
                                        <tr>
                                            <td><?php echo formatDate($day['appointment_date']); ?></td>
                                            <td><?php echo $day['total']; ?></td>
                                            <td><?php echo $day['confirmed']; ?></td>
                                            <td><?php echo $day['pending']; ?></td>
                                            <td><?php echo $day['completed']; ?></td>
                                            <td><?php echo $day['cancelled']; ?></td>
                                            <td>
                                                <?php if($day['total'] > 0): ?>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-success" style="width: <?php echo ($day['completed'] / $day['total']) * 100; ?>%">
                                                            <?php echo round(($day['completed'] / $day['total']) * 100, 1); ?>%
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    0%
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No data for this month</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Doctor Performance -->
            <div class="card">
                <div class="card-header">
                    <h5>Doctor Performance - <?php echo $year; ?></h5>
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
                                    <th>Average Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($doctor_result && mysqli_num_rows($doctor_result) > 0): ?>
                                    <?php while($doc = mysqli_fetch_assoc($doctor_result)): ?>
                                        <tr>
                                            <td><?php echo $doc['doctor_name']; ?></td>
                                            <td><?php echo $doc['total_appointments']; ?></td>
                                            <td><?php echo $doc['completed']; ?></td>
                                            <td>
                                                <?php if($doc['total_appointments'] > 0): ?>
                                                    <?php echo round(($doc['completed'] / $doc['total_appointments']) * 100, 1); ?>%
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
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No doctor data available</td>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    <?php
    // Prepare monthly chart data
    $months = [];
    $confirmed_data = [];
    $completed_data = [];
    $cancelled_data = [];
    
    mysqli_data_seek($monthly_result, 0);
    while($row = mysqli_fetch_assoc($monthly_result)) {
        $months[] = date('M', strtotime($row['month'] . '-01'));
        $confirmed_data[] = $row['confirmed'];
        $completed_data[] = $row['completed'];
        $cancelled_data[] = $row['cancelled'];
    }
    ?>
    
    // Monthly Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Confirmed',
                data: <?php echo json_encode($confirmed_data); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }, {
                label: 'Completed',
                data: <?php echo json_encode($completed_data); ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                borderColor: 'rgb(75, 192, 192)',
                borderWidth: 1
            }, {
                label: 'Cancelled',
                data: <?php echo json_encode($cancelled_data); ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.5)',
                borderColor: 'rgb(255, 99, 132)',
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
    
    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Confirmed', 'Pending', 'Completed', 'Cancelled'],
            datasets: [{
                data: [
                    <?php echo $overall['confirmed'] ?? 0; ?>,
                    <?php echo $overall['pending'] ?? 0; ?>,
                    <?php echo $overall['completed'] ?? 0; ?>,
                    <?php echo $overall['cancelled'] ?? 0; ?>
                ],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 206, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(255, 99, 132, 0.5)'
                ],
                borderColor: [
                    'rgb(54, 162, 235)',
                    'rgb(255, 206, 86)',
                    'rgb(75, 192, 192)',
                    'rgb(255, 99, 132)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>