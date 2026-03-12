<?php
$page_title = 'Yearly Report';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$selected_year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

// Monthly breakdown
$monthly_sql = "SELECT 
                    MONTH(a.appointment_date) as month,
                    COUNT(*) as total_appointments,
                    COUNT(DISTINCT a.patient_id) as unique_patients,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                FROM appointments a
                WHERE YEAR(a.appointment_date) = $selected_year
                GROUP BY MONTH(a.appointment_date)
                ORDER BY month";
$monthly_result = mysqli_query($conn, $monthly_sql);

// Yearly summary
$summary_sql = "SELECT 
                    COUNT(DISTINCT a.id) as total_appointments,
                    COUNT(DISTINCT a.patient_id) as total_patients,
                    COUNT(DISTINCT a.doctor_id) as active_doctors,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    COUNT(DISTINCT u.id) as new_patients
                FROM appointments a
                CROSS JOIN (SELECT COUNT(*) as id FROM users WHERE role = 'patient' AND YEAR(created_at) = $selected_year) u
                WHERE YEAR(a.appointment_date) = $selected_year";
$summary_result = mysqli_query($conn, $summary_sql);
$summary = mysqli_fetch_assoc($summary_result);

// Year comparison
$comparison_sql = "SELECT 
                        YEAR(a.appointment_date) as year,
                        COUNT(*) as total
                   FROM appointments a
                   WHERE YEAR(a.appointment_date) BETWEEN $selected_year-4 AND $selected_year
                   GROUP BY YEAR(a.appointment_date)
                   ORDER BY year";
$comparison_result = mysqli_query($conn, $comparison_sql);

// Top doctors of the year
$top_doctors_sql = "SELECT 
                        u.full_name,
                        d.specialization,
                        COUNT(a.id) as appointments,
                        AVG(f.rating) as avg_rating
                    FROM users u
                    JOIN doctors d ON u.id = d.user_id
                    LEFT JOIN appointments a ON u.id = a.doctor_id AND YEAR(a.appointment_date) = $selected_year
                    LEFT JOIN feedback f ON u.id = f.doctor_id AND YEAR(f.created_at) = $selected_year
                    WHERE u.role = 'doctor'
                    GROUP BY u.id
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
                <h1 class="h2">Yearly Report - <?php echo $selected_year; ?></h1>
                <div>
                    <form method="GET" class="d-inline">
                        <select name="year" class="form-select d-inline w-auto" style="display: inline-block !important; width: auto !important;">
                            <?php for($y=date('Y'); $y>=2020; $y--): ?>
                                <option value="<?php echo $y; ?>" <?php echo $y == $selected_year ? 'selected' : ''; ?>>
                                    <?php echo $y; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm">View</button>
                    </form>
                    <a href="export-pdf.php?type=yearly&year=<?php echo $selected_year; ?>" class="btn btn-sm btn-success">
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
                            <h3><?php echo $summary['completed'] ?? 0; ?></h3>
                            <small><?php echo $summary['total_appointments'] > 0 ? round(($summary['completed']/$summary['total_appointments'])*100, 1) : 0; ?>%</small>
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
                            <h6>New Patients</h6>
                            <h3><?php echo $summary['new_patients'] ?? 0; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Monthly Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="monthlyChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Year Comparison</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="comparisonChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Top Doctors -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Top Doctors of <?php echo $selected_year; ?></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Appointments</th>
                                    <th>Average Rating</th>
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
    // Monthly chart data
    $monthly_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $monthly_totals = array_fill(0, 12, 0);
    $monthly_completed = array_fill(0, 12, 0);
    
    mysqli_data_seek($monthly_result, 0);
    while($row = mysqli_fetch_assoc($monthly_result)) {
        $monthly_totals[$row['month']-1] = $row['total_appointments'];
        $monthly_completed[$row['month']-1] = $row['completed'];
    }
    
    // Comparison chart data
    $comp_labels = [];
    $comp_totals = [];
    mysqli_data_seek($comparison_result, 0);
    while($row = mysqli_fetch_assoc($comparison_result)) {
        $comp_labels[] = $row['year'];
        $comp_totals[] = $row['total'];
    }
    ?>
    
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($monthly_labels); ?>,
            datasets: [{
                label: 'Total Appointments',
                data: <?php echo json_encode($monthly_totals); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }, {
                label: 'Completed',
                data: <?php echo json_encode($monthly_completed); ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                borderColor: 'rgb(75, 192, 192)',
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
    
    new Chart(document.getElementById('comparisonChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($comp_labels); ?>,
            datasets: [{
                label: 'Appointments',
                data: <?php echo json_encode($comp_totals); ?>,
                borderColor: 'rgb(153, 102, 255)',
                backgroundColor: 'rgba(153, 102, 255, 0.2)',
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
</script>

<?php include '../../includes/footer.php'; ?>