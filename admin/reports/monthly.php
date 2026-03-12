<?php
$page_title = 'Monthly Report';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$selected_month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$selected_year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

$first_day = "$selected_year-$selected_month-01";
$last_day = date('Y-m-t', strtotime($first_day));

// Summary statistics
$summary_sql = "SELECT 
                    COUNT(DISTINCT a.id) as total_appointments,
                    COUNT(DISTINCT a.patient_id) as total_patients,
                    COUNT(DISTINCT a.doctor_id) as active_doctors,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed_appointments,
                    SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_appointments,
                    COUNT(DISTINCT mr.id) as medical_records,
                    COUNT(DISTINCT p.id) as prescriptions
                FROM appointments a
                LEFT JOIN medical_records mr ON a.id = mr.id AND mr.record_date BETWEEN '$first_day' AND '$last_day'
                LEFT JOIN prescriptions p ON a.id = p.id AND p.prescribed_date BETWEEN '$first_day' AND '$last_day'
                WHERE a.appointment_date BETWEEN '$first_day' AND '$last_day'";
$summary_result = mysqli_query($conn, $summary_sql);
$summary = mysqli_fetch_assoc($summary_result);

// Daily breakdown
$daily_sql = "SELECT 
                DAY(a.appointment_date) as day,
                COUNT(*) as total,
                SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed
              FROM appointments a
              WHERE a.appointment_date BETWEEN '$first_day' AND '$last_day'
              GROUP BY DAY(a.appointment_date)
              ORDER BY day";
$daily_result = mysqli_query($conn, $daily_sql);

// Department performance
$dept_sql = "SELECT 
                dep.name as department,
                COUNT(a.id) as appointments
             FROM departments dep
             LEFT JOIN doctors d ON dep.id = d.department_id
             LEFT JOIN appointments a ON d.user_id = a.doctor_id 
                 AND a.appointment_date BETWEEN '$first_day' AND '$last_day'
             GROUP BY dep.id
             ORDER BY appointments DESC";
$dept_result = mysqli_query($conn, $dept_sql);

// Top doctors
$top_doctors_sql = "SELECT 
                        u.full_name,
                        d.specialization,
                        COUNT(a.id) as appointments,
                        AVG(f.rating) as avg_rating
                    FROM users u
                    JOIN doctors d ON u.id = d.user_id
                    LEFT JOIN appointments a ON u.id = a.doctor_id 
                        AND a.appointment_date BETWEEN '$first_day' AND '$last_day'
                    LEFT JOIN feedback f ON u.id = f.doctor_id 
                        AND MONTH(f.created_at) = $selected_month 
                        AND YEAR(f.created_at) = $selected_year
                    WHERE u.role = 'doctor'
                    GROUP BY u.id
                    HAVING appointments > 0
                    ORDER BY appointments DESC
                    LIMIT 10";
$top_doctors_result = mysqli_query($conn, $top_doctors_sql);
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
                <h1 class="h2">Monthly Report - <?php echo date('F Y', strtotime($first_day)); ?></h1>
                <div>
                    <form method="GET" class="d-inline">
                        <select name="month" class="form-select d-inline w-auto" style="display: inline-block !important; width: auto !important;">
                            <?php for($m=1; $m<=12; $m++): ?>
                                <option value="<?php echo $m; ?>" <?php echo $m == $selected_month ? 'selected' : ''; ?>>
                                    <?php echo date('F', mktime(0,0,0,$m,1)); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <select name="year" class="form-select d-inline w-auto" style="display: inline-block !important; width: auto !important;">
                            <?php for($y=date('Y'); $y>=2020; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php echo $y == $selected_year ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">View</button>
                    </form>
                    <a href="export-pdf.php?type=monthly&month=<?php echo $selected_month; ?>&year=<?php echo $selected_year; ?>" class="btn btn-sm btn-success">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <a href="index.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Appointments</h6>
                            <h3><?php echo $summary['total_appointments'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Completed</h6>
                            <h3><?php echo $summary['completed_appointments'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Unique Patients</h6>
                            <h3><?php echo $summary['total_patients'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6>Medical Records</h6>
                            <h3><?php echo $summary['medical_records'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Daily Chart -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Daily Appointments</h5>
                </div>
                <div class="card-body">
                    <canvas id="dailyChart" style="height: 300px;"></canvas>
                </div>
            </div>
            
            <div class="row">
                <!-- Department Performance -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5>Department Performance</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="deptChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Top Doctors -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5>Top Performing Doctors</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Doctor</th>
                                            <th>Specialization</th>
                                            <th>Appointments</th>
                                            <th>Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($doc = mysqli_fetch_assoc($top_doctors_result)): ?>
                                            <tr>
                                                <td><?php echo $doc['full_name']; ?></td>
                                                <td><?php echo $doc['specialization']; ?></td>
                                                <td><span class="badge bg-primary"><?php echo $doc['appointments']; ?></span></td>
                                                <td>
                                                    <?php if($doc['avg_rating']): ?>
                                                        <?php echo round($doc['avg_rating'], 1); ?> 
                                                        <div class="text-warning">
                                                            <?php for($i=1; $i<=5; $i++): ?>
                                                                <i class="fas fa-star<?php echo $i <= round($doc['avg_rating']) ? '' : '-o'; ?>"></i>
                                                            <?php endfor; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        N/A
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    <?php
    // Daily chart data
    $days_in_month = date('t', strtotime($first_day));
    $daily_totals = array_fill(1, $days_in_month, 0);
    $daily_completed = array_fill(1, $days_in_month, 0);
    
    mysqli_data_seek($daily_result, 0);
    while($row = mysqli_fetch_assoc($daily_result)) {
        $daily_totals[$row['day']] = $row['total'];
        $daily_completed[$row['day']] = $row['completed'];
    }
    
    $daily_labels = range(1, $days_in_month);
    
    // Department chart data
    $dept_labels = [];
    $dept_counts = [];
    mysqli_data_seek($dept_result, 0);
    while($row = mysqli_fetch_assoc($dept_result)) {
        $dept_labels[] = $row['department'];
        $dept_counts[] = $row['appointments'];
    }
    ?>
    
    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($daily_labels); ?>,
            datasets: [{
                label: 'Total Appointments',
                data: <?php echo json_encode(array_values($daily_totals)); ?>,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }, {
                label: 'Completed',
                data: <?php echo json_encode(array_values($daily_completed)); ?>,
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.1,
                fill: true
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
    
    new Chart(document.getElementById('deptChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($dept_labels); ?>,
            datasets: [{
                label: 'Appointments',
                data: <?php echo json_encode($dept_counts); ?>,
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