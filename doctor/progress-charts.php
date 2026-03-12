<?php
$page_title = 'Progress Charts';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

// Verify patient
$patient_sql = "SELECT u.*, p.blood_group, p.date_of_birth,
                       TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as age
                FROM users u
                JOIN patients p ON u.id = p.user_id
                WHERE u.id = $patient_id AND u.role = 'patient'
                AND EXISTS (SELECT 1 FROM appointments WHERE patient_id = u.id AND doctor_id = $doctor_id)";

$patient_result = mysqli_query($conn, $patient_sql);

if (!$patient_result || mysqli_num_rows($patient_result) == 0) {
    $_SESSION['error'] = 'Patient not found';
    redirect('my-patients.php');
}

$patient = mysqli_fetch_assoc($patient_result);

// Get date range filter
$range = isset($_GET['range']) ? $_GET['range'] : '30';
$days = ($range == 'all') ? 3650 : (int)$range;

// Get progress data
$progress_sql = "SELECT * FROM patient_progress 
                 WHERE patient_id = $patient_id 
                 AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL $days DAY)
                 ORDER BY recorded_date ASC";
$progress_result = mysqli_query($conn, $progress_sql);

// Prepare chart data
$chart_labels = [];
$chart_bp_systolic = [];
$chart_bp_diastolic = [];
$chart_heart_rate = [];
$chart_weight = [];
$chart_temperature = [];
$chart_blood_sugar = [];

while ($row = mysqli_fetch_assoc($progress_result)) {
    $chart_labels[] = date('d M', strtotime($row['recorded_date']));
    $chart_bp_systolic[] = $row['blood_pressure_systolic'] ? (int)$row['blood_pressure_systolic'] : null;
    $chart_bp_diastolic[] = $row['blood_pressure_diastolic'] ? (int)$row['blood_pressure_diastolic'] : null;
    $chart_heart_rate[] = $row['heart_rate'] ? (int)$row['heart_rate'] : null;
    $chart_weight[] = $row['weight'] ? (float)$row['weight'] : null;
    $chart_temperature[] = $row['temperature'] ? (float)$row['temperature'] : null;
    $chart_blood_sugar[] = $row['blood_sugar'] ? (int)$row['blood_sugar'] : null;
}

// Calculate statistics
$avg_systolic = !empty($chart_bp_systolic) ? round(array_sum(array_filter($chart_bp_systolic)) / count(array_filter($chart_bp_systolic))) : 0;
$avg_diastolic = !empty($chart_bp_diastolic) ? round(array_sum(array_filter($chart_bp_diastolic)) / count(array_filter($chart_bp_diastolic))) : 0;
$avg_heart_rate = !empty($chart_heart_rate) ? round(array_sum(array_filter($chart_heart_rate)) / count(array_filter($chart_heart_rate))) : 0;
$avg_weight = !empty($chart_weight) ? round(array_sum($chart_weight) / count($chart_weight), 1) : 0;
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="progress-charts-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1 class="page-title">
                <i class="fas fa-chart-pie"></i>
                Detailed Progress Charts
            </h1>
            <div class="patient-info-badge">
                <span class="patient-name"><?php echo $patient['full_name']; ?></span>
                <span class="patient-details">
                    <i class="fas fa-birthday-cake"></i> <?php echo $patient['age']; ?> yrs
                    <i class="fas fa-tint ms-2"></i> <?php echo $patient['blood_group'] ?? 'N/A'; ?>
                </span>
            </div>
        </div>
        <div class="header-actions">
            <a href="patient-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Back to Progress
            </a>
            <div class="btn-group">
                <a href="?patient_id=<?php echo $patient_id; ?>&range=7" class="btn btn-outline-primary <?php echo $range == '7' ? 'active' : ''; ?>">7D</a>
                <a href="?patient_id=<?php echo $patient_id; ?>&range=30" class="btn btn-outline-primary <?php echo $range == '30' ? 'active' : ''; ?>">30D</a>
                <a href="?patient_id=<?php echo $patient_id; ?>&range=90" class="btn btn-outline-primary <?php echo $range == '90' ? 'active' : ''; ?>">90D</a>
                <a href="?patient_id=<?php echo $patient_id; ?>&range=365" class="btn btn-outline-primary <?php echo $range == '365' ? 'active' : ''; ?>">1Y</a>
                <a href="?patient_id=<?php echo $patient_id; ?>&range=all" class="btn btn-outline-primary <?php echo $range == 'all' ? 'active' : ''; ?>">All</a>
            </div>
        </div>
    </div>

    <?php if (!empty($chart_labels)): ?>
        <!-- Statistics Summary -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="stat-info">
                    <h3>Avg. Blood Pressure</h3>
                    <span class="value"><?php echo $avg_systolic; ?>/<?php echo $avg_diastolic; ?> mmHg</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="stat-info">
                    <h3>Avg. Heart Rate</h3>
                    <span class="value"><?php echo $avg_heart_rate; ?> bpm</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-weight-scale"></i>
                </div>
                <div class="stat-info">
                    <h3>Avg. Weight</h3>
                    <span class="value"><?php echo $avg_weight; ?> kg</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Readings</h3>
                    <span class="value"><?php echo count($chart_labels); ?></span>
                </div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="charts-grid">
            <!-- Blood Pressure Chart -->
            <div class="chart-card full-width">
                <div class="card-header">
                    <h5><i class="fas fa-heartbeat text-danger"></i> Blood Pressure Trends</h5>
                    <div class="chart-legend">
                        <span class="legend-item"><span class="color-box" style="background: #dc3545;"></span> Systolic</span>
                        <span class="legend-item"><span class="color-box" style="background: #0d6efd;"></span> Diastolic</span>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="bpChart" style="height: 350px;"></canvas>
                </div>
            </div>

            <!-- Heart Rate Chart -->
            <div class="chart-card">
                <div class="card-header">
                    <h5><i class="fas fa-heart text-danger"></i> Heart Rate</h5>
                </div>
                <div class="card-body">
                    <canvas id="heartRateChart" style="height: 300px;"></canvas>
                </div>
            </div>

            <!-- Blood Sugar Chart -->
            <div class="chart-card">
                <div class="card-header">
                    <h5><i class="fas fa-droplet text-primary"></i> Blood Sugar</h5>
                </div>
                <div class="card-body">
                    <canvas id="bloodSugarChart" style="height: 300px;"></canvas>
                </div>
            </div>

            <!-- Weight Chart -->
            <div class="chart-card">
                <div class="card-header">
                    <h5><i class="fas fa-weight-scale text-success"></i> Weight</h5>
                </div>
                <div class="card-body">
                    <canvas id="weightChart" style="height: 300px;"></canvas>
                </div>
            </div>

            <!-- Temperature Chart -->
            <div class="chart-card">
                <div class="card-header">
                    <h5><i class="fas fa-temperature-high text-warning"></i> Temperature</h5>
                </div>
                <div class="card-body">
                    <canvas id="temperatureChart" style="height: 300px;"></canvas>
                </div>
            </div>

            <!-- Correlation Chart -->
            <div class="chart-card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-line text-info"></i> BP & Heart Rate Correlation</h5>
                </div>
                <div class="card-body">
                    <canvas id="correlationChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Data Export -->
        <div class="export-section">
            <h5><i class="fas fa-download"></i> Export Data</h5>
            <div class="export-buttons">
                <a href="export-progress.php?patient_id=<?php echo $patient_id; ?>&format=csv" class="btn-export">
                    <i class="fas fa-file-csv"></i> CSV
                </a>
                <a href="export-progress.php?patient_id=<?php echo $patient_id; ?>&format=pdf" class="btn-export">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
                <a href="export-progress.php?patient_id=<?php echo $patient_id; ?>&format=excel" class="btn-export">
                    <i class="fas fa-file-excel"></i> Excel
                </a>
                <button onclick="window.print()" class="btn-export">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-chart-line"></i>
            <h3>No Data Available</h3>
            <p>There is no progress data for this patient in the selected time range.</p>
            <a href="add-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Add Reading
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.progress-charts-page {
    padding: 20px;
}

/* Page Header */
.page-header {
    background: white;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.header-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.patient-info-badge {
    background: #e7f1ff;
    padding: 8px 16px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.btn-group .btn-outline-primary {
    border: 1px solid #0d6efd;
    color: #0d6efd;
    padding: 6px 12px;
    text-decoration: none;
    font-size: 0.85rem;
}

.btn-group .btn-outline-primary.active {
    background: #0d6efd;
    color: white;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
}

.stat-icon.bg-primary { background: #0d6efd; }
.stat-icon.bg-success { background: #198754; }
.stat-icon.bg-info { background: #0dcaf0; }
.stat-icon.bg-warning { background: #ffc107; }

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.85rem;
    color: #6c757d;
}

.stat-info .value {
    font-size: 1.3rem;
    font-weight: 700;
    color: #212529;
}

/* Charts Grid */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.chart-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

.chart-card.full-width {
    grid-column: 1 / -1;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
}

.chart-legend {
    display: flex;
    gap: 15px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.8rem;
    color: #6c757d;
}

.color-box {
    width: 12px;
    height: 12px;
    border-radius: 3px;
}

.card-body {
    padding: 20px;
    height: 350px;
}

/* Export Section */
.export-section {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.export-section h5 {
    margin: 0 0 15px 0;
    color: #495057;
    font-size: 1rem;
}

.export-section h5 i {
    color: #0d6efd;
    margin-right: 8px;
}

.export-buttons {
    display: flex;
    gap: 10px;
}

.btn-export {
    padding: 10px 20px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    text-decoration: none;
    color: #495057;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: white;
}

.btn-export:hover {
    background: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 16px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-grid,
    .charts-grid {
        grid-template-columns: 1fr;
    }
    
    .header-left {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .export-buttons {
        flex-wrap: wrap;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($chart_labels)): ?>
    // Blood Pressure Chart
    new Chart(document.getElementById('bpChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Systolic',
                data: <?php echo json_encode($chart_bp_systolic); ?>,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.3,
                fill: false,
                borderWidth: 3
            }, {
                label: 'Diastolic',
                data: <?php echo json_encode($chart_bp_diastolic); ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.3,
                fill: false,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'mmHg' }
                }
            }
        }
    });

    // Heart Rate Chart
    new Chart(document.getElementById('heartRateChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Heart Rate (bpm)',
                data: <?php echo json_encode($chart_heart_rate); ?>,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.3,
                fill: true,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'bpm' }
                }
            }
        }
    });

    // Blood Sugar Chart
    new Chart(document.getElementById('bloodSugarChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Blood Sugar (mg/dL)',
                data: <?php echo json_encode($chart_blood_sugar); ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.3,
                fill: true,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'mg/dL' }
                }
            }
        }
    });

    // Weight Chart
    new Chart(document.getElementById('weightChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Weight (kg)',
                data: <?php echo json_encode($chart_weight); ?>,
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                tension: 0.3,
                fill: true,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    title: { display: true, text: 'kg' }
                }
            }
        }
    });

    // Temperature Chart
    new Chart(document.getElementById('temperatureChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Temperature (°F)',
                data: <?php echo json_encode($chart_temperature); ?>,
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                tension: 0.3,
                fill: true,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: false,
                    min: 95,
                    max: 105,
                    title: { display: true, text: '°F' }
                }
            }
        }
    });

    // Correlation Chart
    new Chart(document.getElementById('correlationChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Systolic BP',
                data: <?php echo json_encode($chart_bp_systolic); ?>,
                borderColor: '#dc3545',
                yAxisID: 'y',
                tension: 0.3,
                borderWidth: 2
            }, {
                label: 'Heart Rate',
                data: <?php echo json_encode($chart_heart_rate); ?>,
                borderColor: '#0d6efd',
                yAxisID: 'y1',
                tension: 0.3,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'BP (mmHg)' }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'Heart Rate (bpm)' },
                    grid: { drawOnChartArea: false }
                }
            }
        }
    });
<?php endif; ?>
</script>

<?php include '../includes/doctor-footer.php'; ?>