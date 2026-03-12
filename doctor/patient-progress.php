<?php
$page_title = 'Patient Progress';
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

// Get progress data
$progress_sql = "SELECT * FROM patient_progress 
                 WHERE patient_id = $patient_id 
                 ORDER BY recorded_date DESC";
$progress_result = mysqli_query($conn, $progress_sql);

// Prepare chart data
$chart_labels = [];
$chart_bp_systolic = [];
$chart_bp_diastolic = [];
$chart_heart_rate = [];
$chart_weight = [];
$chart_temperature = [];
$chart_blood_sugar = [];

$progress_data = [];
while ($row = mysqli_fetch_assoc($progress_result)) {
    $progress_data[] = $row;
    $chart_labels[] = date('d M', strtotime($row['recorded_date']));
    $chart_bp_systolic[] = $row['blood_pressure_systolic'] ? (int)$row['blood_pressure_systolic'] : null;
    $chart_bp_diastolic[] = $row['blood_pressure_diastolic'] ? (int)$row['blood_pressure_diastolic'] : null;
    $chart_heart_rate[] = $row['heart_rate'] ? (int)$row['heart_rate'] : null;
    $chart_weight[] = $row['weight'] ? (float)$row['weight'] : null;
    $chart_temperature[] = $row['temperature'] ? (float)$row['temperature'] : null;
    $chart_blood_sugar[] = $row['blood_sugar'] ? (int)$row['blood_sugar'] : null;
}

// Reset pointer
mysqli_data_seek($progress_result, 0);
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="patient-progress-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1 class="page-title">
                <i class="fas fa-chart-line"></i>
                Patient Progress Tracking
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
            <a href="patient-details.php?id=<?php echo $patient_id; ?>" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Back to Patient
            </a>
            <a href="add-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Add New Reading
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="card-icon bg-primary">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="card-info">
                <h3>Total Readings</h3>
                <span class="number"><?php echo count($progress_data); ?></span>
            </div>
        </div>

        <div class="summary-card">
            <div class="card-icon bg-success">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="card-info">
                <h3>Last Reading</h3>
                <span class="number"><?php echo !empty($progress_data) ? date('d M', strtotime($progress_data[0]['recorded_date'])) : 'N/A'; ?></span>
            </div>
        </div>

        <div class="summary-card">
            <div class="card-icon bg-info">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="card-info">
                <h3>Tracking Since</h3>
                <span class="number"><?php echo !empty($progress_data) ? date('d M Y', strtotime(end($progress_data)['recorded_date'])) : 'N/A'; ?></span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <?php if (!empty($progress_data)): ?>
        <!-- Blood Pressure Chart -->
        <div class="chart-card">
            <div class="card-header">
                <h5><i class="fas fa-heartbeat text-danger"></i> Blood Pressure Trends</h5>
                <div class="chart-legend">
                    <span class="legend-item"><span class="color-box" style="background: #dc3545;"></span> Systolic</span>
                    <span class="legend-item"><span class="color-box" style="background: #0d6efd;"></span> Diastolic</span>
                </div>
            </div>
            <div class="card-body">
                <canvas id="bpChart" style="height: 300px;"></canvas>
            </div>
        </div>

        <!-- Heart Rate & Blood Sugar -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="chart-card">
                    <div class="card-header">
                        <h5><i class="fas fa-heart text-danger"></i> Heart Rate</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="heartRateChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="chart-card">
                    <div class="card-header">
                        <h5><i class="fas fa-tint text-primary"></i> Blood Sugar</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="bloodSugarChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weight & Temperature -->
        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="chart-card">
                    <div class="card-header">
                        <h5><i class="fas fa-weight-scale text-success"></i> Weight (kg)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="weightChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="chart-card">
                    <div class="card-header">
                        <h5><i class="fas fa-temperature-high text-warning"></i> Temperature (°F)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="temperatureChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Progress History Table -->
    <div class="history-card">
        <div class="card-header">
            <h5><i class="fas fa-history"></i> Progress History</h5>
            <a href="progress-charts.php?patient_id=<?php echo $patient_id; ?>" class="btn-view-all">View Detailed Charts</a>
        </div>
        <div class="card-body">
            <?php if (!empty($progress_data)): ?>
                <div class="table-responsive">
                    <table class="progress-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Blood Pressure</th>
                                <th>Heart Rate</th>
                                <th>Weight</th>
                                <th>Temperature</th>
                                <th>Blood Sugar</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($progress_data as $progress): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($progress['recorded_date'])); ?></td>
                                    <td>
                                        <?php if ($progress['blood_pressure_systolic'] && $progress['blood_pressure_diastolic']): ?>
                                            <span class="bp-reading <?php echo ($progress['blood_pressure_systolic'] > 130 || $progress['blood_pressure_diastolic'] > 80) ? 'high' : 'normal'; ?>">
                                                <?php echo $progress['blood_pressure_systolic']; ?>/<?php echo $progress['blood_pressure_diastolic']; ?>
                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $progress['heart_rate'] ?? '-'; ?> bpm</td>
                                    <td><?php echo $progress['weight'] ? $progress['weight'] . ' kg' : '-'; ?></td>
                                    <td><?php echo $progress['temperature'] ? $progress['temperature'] . '°F' : '-'; ?></td>
                                    <td><?php echo $progress['blood_sugar'] ?? '-'; ?> mg/dL</td>
                                    <td>
                                        <div class="action-group">
                                            <a href="edit-progress.php?id=<?php echo $progress['id']; ?>" class="btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete-progress.php?id=<?php echo $progress['id']; ?>" class="btn-sm text-danger" 
                                               onclick="return confirm('Delete this progress record?')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-chart-line"></i>
                    <h3>No Progress Data</h3>
                    <p>Start tracking this patient's health progress by adding your first reading.</p>
                    <a href="add-progress.php?patient_id=<?php echo $patient_id; ?>" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add First Reading
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.patient-progress-page {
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

.patient-name {
    font-weight: 600;
    color: #0d6efd;
}

/* Summary Cards */
.summary-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.summary-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
}

.card-icon.bg-primary { background: #0d6efd; }
.card-icon.bg-success { background: #198754; }
.card-icon.bg-info { background: #0dcaf0; }

.card-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.9rem;
    color: #6c757d;
}

.card-info .number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #212529;
}

/* Chart Cards */
.chart-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    overflow: hidden;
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

.card-header h5 i {
    margin-right: 8px;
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
}

/* History Card */
.history-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-top: 30px;
}

.btn-view-all {
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
}

.progress-table {
    width: 100%;
    border-collapse: collapse;
}

.progress-table th {
    background: #f8f9fa;
    padding: 12px 15px;
    text-align: left;
    font-size: 0.8rem;
    font-weight: 600;
    color: #495057;
    text-transform: uppercase;
}

.progress-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    font-size: 0.9rem;
}

.bp-reading {
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 500;
}

.bp-reading.normal {
    background: #d1e7dd;
    color: #0f5132;
}

.bp-reading.high {
    background: #f8d7da;
    color: #842029;
}

.action-group {
    display: flex;
    gap: 8px;
}

.action-group .btn-sm {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #495057;
    text-decoration: none;
    transition: all 0.3s;
}

.action-group .btn-sm:hover {
    background: #0d6efd;
    color: white;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #212529;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .header-left {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .summary-cards {
        grid-template-columns: 1fr;
    }
    
    .progress-table {
        display: block;
        overflow-x: auto;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($progress_data)): ?>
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
                fill: false
            }, {
                label: 'Diastolic',
                data: <?php echo json_encode($chart_bp_diastolic); ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.3,
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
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
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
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
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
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
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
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
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });
<?php endif; ?>
</script>

<?php include '../includes/doctor-footer.php'; ?>