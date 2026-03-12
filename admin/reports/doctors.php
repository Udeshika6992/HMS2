<?php
$page_title = 'Doctor Report';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$from_date = isset($_GET['from_date']) ? sanitize($_GET['from_date']) : date('Y-m-d', strtotime('-30 days'));
$to_date = isset($_GET['to_date']) ? sanitize($_GET['to_date']) : date('Y-m-d');

// Doctor performance summary
$summary_sql = "SELECT 
                    u.id,
                    u.full_name,
                    d.specialization,
                    d.experience,
                    COUNT(a.id) as total_appointments,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    AVG(f.rating) as avg_rating,
                    COUNT(DISTINCT a.patient_id) as unique_patients
                FROM users u
                JOIN doctors d ON u.id = d.user_id
                LEFT JOIN appointments a ON u.id = a.doctor_id 
                    AND a.appointment_date BETWEEN '$from_date' AND '$to_date'
                LEFT JOIN feedback f ON u.id = f.doctor_id
                WHERE u.role = 'doctor'
                GROUP BY u.id
                ORDER BY total_appointments DESC";
$summary_result = mysqli_query($conn, $summary_sql);

// Department distribution
$dept_sql = "SELECT 
                dep.name as department,
                COUNT(DISTINCT d.user_id) as doctor_count,
                COUNT(a.id) as total_appointments
             FROM departments dep
             LEFT JOIN doctors d ON dep.id = d.department_id
             LEFT JOIN appointments a ON d.user_id = a.doctor_id
                 AND a.appointment_date BETWEEN '$from_date' AND '$to_date'
             GROUP BY dep.id
             ORDER BY total_appointments DESC";
$dept_result = mysqli_query($conn, $dept_sql);

// Rating distribution
$rating_sql = "SELECT 
                f.rating,
                COUNT(*) as count
              FROM feedback f
              WHERE f.created_at BETWEEN '$from_date' AND '$to_date'
              GROUP BY f.rating
              ORDER BY f.rating DESC";
$rating_result = mysqli_query($conn, $rating_sql);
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
                <h1 class="h2">Doctor Performance Report</h1>
                <div>
                    <a href="export-pdf.php?type=doctors&from=<?php echo $from_date; ?>&to=<?php echo $to_date; ?>" class="btn btn-sm btn-success">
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
            
            <!-- Department Distribution -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Department Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="deptChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Rating Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="ratingChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Doctor Performance Table -->
            <div class="card">
                <div class="card-header">
                    <h5>Doctor Performance Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Experience</th>
                                    <th>Total Appts</th>
                                    <th>Completed</th>
                                    <th>Cancelled</th>
                                    <th>Success Rate</th>
                                    <th>Unique Patients</th>
                                    <th>Avg Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($doc = mysqli_fetch_assoc($summary_result)): 
                                    $success_rate = $doc['total_appointments'] > 0 ? 
                                        round(($doc['completed'] / $doc['total_appointments']) * 100, 1) : 0;
                                ?>
                                    <tr>
                                        <td><?php echo $doc['full_name']; ?></td>
                                        <td><?php echo $doc['specialization']; ?></td>
                                        <td><?php echo $doc['experience']; ?> years</td>
                                        <td><?php echo $doc['total_appointments']; ?></td>
                                        <td><?php echo $doc['completed']; ?></td>
                                        <td><?php echo $doc['cancelled']; ?></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" style="width: <?php echo $success_rate; ?>%">
                                                    <?php echo $success_rate; ?>%
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $doc['unique_patients']; ?></td>
                                        <td>
                                            <?php if($doc['avg_rating']): ?>
                                                <?php echo round($doc['avg_rating'], 1); ?> 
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
    // Department chart data
    $dept_labels = [];
    $dept_doctors = [];
    $dept_appointments = [];
    mysqli_data_seek($dept_result, 0);
    while($row = mysqli_fetch_assoc($dept_result)) {
        $dept_labels[] = $row['department'];
        $dept_doctors[] = $row['doctor_count'];
        $dept_appointments[] = $row['total_appointments'];
    }
    
    // Rating chart data
    $rating_labels = [];
    $rating_counts = [];
    $rating_colors = [];
    for($r=5; $r>=1; $r--) {
        $rating_labels[] = $r . ' Star';
        $found = false;
        mysqli_data_seek($rating_result, 0);
        while($row = mysqli_fetch_assoc($rating_result)) {
            if($row['rating'] == $r) {
                $rating_counts[] = $row['count'];
                $found = true;
                break;
            }
        }
        if(!$found) {
            $rating_counts[] = 0;
        }
        $rating_colors[] = 'rgba(' . (255 - ($r*30)) . ', ' . (100 + ($r*20)) . ', 132, 0.5)';
    }
    ?>
    
    // Department Chart
    new Chart(document.getElementById('deptChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($dept_labels); ?>,
            datasets: [{
                label: 'Doctors',
                data: <?php echo json_encode($dept_doctors); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1,
                yAxisID: 'y'
            }, {
                label: 'Appointments',
                data: <?php echo json_encode($dept_appointments); ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.5)',
                borderColor: 'rgb(255, 99, 132)',
                borderWidth: 1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',
                    ticks: {
                        stepSize: 1
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
    
    // Rating Chart
    new Chart(document.getElementById('ratingChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($rating_labels); ?>,
            datasets: [{
                label: 'Number of Reviews',
                data: <?php echo json_encode($rating_counts); ?>,
                backgroundColor: <?php echo json_encode($rating_colors); ?>,
                borderWidth: 1
            }]
        },
        options: {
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