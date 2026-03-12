<?php
$page_title = 'Patient Report';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$from_date = isset($_GET['from_date']) ? sanitize($_GET['from_date']) : date('Y-m-d', strtotime('-30 days'));
$to_date = isset($_GET['to_date']) ? sanitize($_GET['to_date']) : date('Y-m-d');

// Patient demographics
$demographics_sql = "SELECT 
                        p.gender,
                        COUNT(*) as count,
                        AVG(TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE())) as avg_age
                     FROM patients p
                     JOIN users u ON p.user_id = u.id
                     WHERE u.created_at <= '$to_date'
                     GROUP BY p.gender";
$demographics_result = mysqli_query($conn, $demographics_sql);

// Blood group distribution
$blood_sql = "SELECT 
                p.blood_group,
                COUNT(*) as count
              FROM patients p
              WHERE p.blood_group IS NOT NULL
              GROUP BY p.blood_group
              ORDER BY count DESC";
$blood_result = mysqli_query($conn, $blood_sql);

// New patients over time
$new_patients_sql = "SELECT 
                        DATE(created_at) as date,
                        COUNT(*) as count
                     FROM users
                     WHERE role = 'patient' 
                        AND created_at BETWEEN '$from_date' AND '$to_date'
                     GROUP BY DATE(created_at)
                     ORDER BY date";
$new_patients_result = mysqli_query($conn, $new_patients_sql);

// Top patients by visits
$top_patients_sql = "SELECT 
                        u.full_name,
                        u.email,
                        u.phone,
                        COUNT(a.id) as visit_count,
                        MAX(a.appointment_date) as last_visit
                     FROM users u
                     LEFT JOIN appointments a ON u.id = a.patient_id
                         AND a.appointment_date BETWEEN '$from_date' AND '$to_date'
                     WHERE u.role = 'patient'
                     GROUP BY u.id
                     HAVING visit_count > 0
                     ORDER BY visit_count DESC
                     LIMIT 20";
$top_patients_result = mysqli_query($conn, $top_patients_sql);

// Age distribution
$age_sql = "SELECT 
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) < 18 THEN 'Under 18'
                    WHEN TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) BETWEEN 18 AND 30 THEN '18-30'
                    WHEN TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) BETWEEN 31 AND 50 THEN '31-50'
                    WHEN TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) BETWEEN 51 AND 70 THEN '51-70'
                    ELSE '70+'
                END as age_group,
                COUNT(*) as count
            FROM patients p
            WHERE p.date_of_birth IS NOT NULL
            GROUP BY age_group
            ORDER BY age_group";
$age_result = mysqli_query($conn, $age_sql);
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
                <h1 class="h2">Patient Report</h1>
                <div>
                    <a href="export-pdf.php?type=patients&from=<?php echo $from_date; ?>&to=<?php echo $to_date; ?>" class="btn btn-sm btn-success">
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
            
            <!-- Demographics Charts -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Gender Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="genderChart" style="height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Blood Group Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="bloodChart" style="height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Age Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="ageChart" style="height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- New Patients Chart -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>New Patients Over Time</h5>
                </div>
                <div class="card-body">
                    <canvas id="newPatientsChart" style="height: 300px;"></canvas>
                </div>
            </div>
            
            <!-- Top Patients Table -->
            <div class="card">
                <div class="card-header">
                    <h5>Most Active Patients</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Visit Count</th>
                                    <th>Last Visit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($patient = mysqli_fetch_assoc($top_patients_result)): ?>
                                    <tr>
                                        <td><?php echo $patient['full_name']; ?></td>
                                        <td><?php echo $patient['email']; ?></td>
                                        <td><?php echo $patient['phone'] ?? '-'; ?></td>
                                        <td><span class="badge bg-primary"><?php echo $patient['visit_count']; ?></span></td>
                                        <td><?php echo formatDate($patient['last_visit']); ?></td>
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
    // Gender chart data
    $gender_labels = [];
    $gender_counts = [];
    $gender_colors = [];
    mysqli_data_seek($demographics_result, 0);
    while($row = mysqli_fetch_assoc($demographics_result)) {
        $gender_labels[] = ucfirst($row['gender']) . ' (Avg Age: ' . round($row['avg_age']) . ')';
        $gender_counts[] = $row['count'];
        $gender_colors[] = $row['gender'] == 'male' ? 'rgba(54, 162, 235, 0.5)' : 'rgba(255, 99, 132, 0.5)';
    }
    
    // Blood group data
    $blood_labels = [];
    $blood_counts = [];
    mysqli_data_seek($blood_result, 0);
    while($row = mysqli_fetch_assoc($blood_result)) {
        $blood_labels[] = $row['blood_group'];
        $blood_counts[] = $row['count'];
    }
    
    // Age group data
    $age_labels = [];
    $age_counts = [];
    mysqli_data_seek($age_result, 0);
    while($row = mysqli_fetch_assoc($age_result)) {
        $age_labels[] = $row['age_group'];
        $age_counts[] = $row['count'];
    }
    
    // New patients data
    $new_labels = [];
    $new_counts = [];
    mysqli_data_seek($new_patients_result, 0);
    while($row = mysqli_fetch_assoc($new_patients_result)) {
        $new_labels[] = date('d M', strtotime($row['date']));
        $new_counts[] = $row['count'];
    }
    ?>
    
    // Gender Chart
    new Chart(document.getElementById('genderChart'), {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($gender_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($gender_counts); ?>,
                backgroundColor: <?php echo json_encode($gender_colors); ?>
            }]
        }
    });
    
    // Blood Group Chart
    new Chart(document.getElementById('bloodChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($blood_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($blood_counts); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.5)',
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 206, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(153, 102, 255, 0.5)',
                    'rgba(255, 159, 64, 0.5)',
                    'rgba(201, 203, 207, 0.5)',
                    'rgba(255, 99, 71, 0.5)'
                ]
            }]
        }
    });
    
    // Age Chart
    new Chart(document.getElementById('ageChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($age_labels); ?>,
            datasets: [{
                label: 'Number of Patients',
                data: <?php echo json_encode($age_counts); ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                borderColor: 'rgb(75, 192, 192)',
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
    
    // New Patients Chart
    new Chart(document.getElementById('newPatientsChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($new_labels); ?>,
            datasets: [{
                label: 'New Patients',
                data: <?php echo json_encode($new_counts); ?>,
                borderColor: 'rgb(153, 102, 255)',
                backgroundColor: 'rgba(153, 102, 255, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>