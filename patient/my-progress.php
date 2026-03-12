<?php
$page_title = 'My Health Progress';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get all progress data
$progress_sql = "SELECT pp.*, u.full_name as recorded_by_name
                 FROM patient_progress pp
                 LEFT JOIN users u ON pp.recorded_by = u.id
                 WHERE pp.patient_id = $patient_id
                 ORDER BY pp.recorded_date DESC";
$progress_result = mysqli_query($conn, $progress_sql);

// Get latest readings
$latest_sql = "SELECT * FROM patient_progress 
               WHERE patient_id = $patient_id 
               ORDER BY recorded_date DESC 
               LIMIT 1";
$latest_result = mysqli_query($conn, $latest_sql);
$latest = mysqli_fetch_assoc($latest_result);

// Get statistics
$stats_sql = "SELECT 
                COUNT(*) as total_readings,
                MIN(weight) as min_weight,
                MAX(weight) as max_weight,
                AVG(weight) as avg_weight,
                AVG(blood_pressure_systolic) as avg_bp_systolic,
                AVG(blood_pressure_diastolic) as avg_bp_diastolic,
                AVG(heart_rate) as avg_heart_rate
              FROM patient_progress
              WHERE patient_id = $patient_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);

// Prepare chart data (last 30 days)
$chart_sql = "SELECT * FROM patient_progress 
              WHERE patient_id = $patient_id 
              AND recorded_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
              ORDER BY recorded_date ASC";
$chart_result = mysqli_query($conn, $chart_sql);
$chart_labels = [];
$chart_weight = [];
$chart_bp_systolic = [];
$chart_bp_diastolic = [];
$chart_heart_rate = [];

while ($row = mysqli_fetch_assoc($chart_result)) {
    $chart_labels[] = date('d M', strtotime($row['recorded_date']));
    $chart_weight[] = $row['weight'];
    $chart_bp_systolic[] = $row['blood_pressure_systolic'];
    $chart_bp_diastolic[] = $row['blood_pressure_diastolic'];
    $chart_heart_rate[] = $row['heart_rate'];
}
?>
<?php include '../includes/patient-header.php'; ?>

<div class="my-progress-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-line"></i>
            My Health Progress
        </h1>
        <div class="header-actions">
            <a href="progress-charts.php" class="btn btn-primary">
                <i class="fas fa-chart-pie"></i> Detailed Charts
            </a>
        </div>
    </div>

    <!-- Current Health Status -->
    <?php if ($latest): ?>
    <div class="current-status">
        <h5><i class="fas fa-heartbeat"></i> Current Health Status (Last Reading: <?php echo date('d M Y', strtotime($latest['recorded_date'])); ?>)</h5>
        <div class="status-grid">
            <?php if ($latest['blood_pressure_systolic'] && $latest['blood_pressure_diastolic']): ?>
            <div class="status-item">
                <div class="status-icon bg-primary">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="status-info">
                    <span class="label">Blood Pressure</span>
                    <span class="value"><?php echo $latest['blood_pressure_systolic']; ?>/<?php echo $latest['blood_pressure_diastolic']; ?> mmHg</span>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($latest['heart_rate']): ?>
            <div class="status-item">
                <div class="status-icon bg-success">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="status-info">
                    <span class="label">Heart Rate</span>
                    <span class="value"><?php echo $latest['heart_rate']; ?> bpm</span>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($latest['weight']): ?>
            <div class="status-item">
                <div class="status-icon bg-warning">
                    <i class="fas fa-weight-scale"></i>
                </div>
                <div class="status-info">
                    <span class="label">Weight</span>
                    <span class="value"><?php echo $latest['weight']; ?> kg</span>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($latest['blood_sugar']): ?>
            <div class="status-item">
                <div class="status-icon bg-info">
                    <i class="fas fa-droplet"></i>
                </div>
                <div class="status-info">
                    <span class="label">Blood Sugar</span>
                    <span class="value"><?php echo $latest['blood_sugar']; ?> mg/dL</span>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($latest['temperature']): ?>
            <div class="status-item">
                <div class="status-icon bg-danger">
                    <i class="fas fa-temperature-high"></i>
                </div>
                <div class="status-info">
                    <span class="label">Temperature</span>
                    <span class="value"><?php echo $latest['temperature']; ?> °F</span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>Total Readings</h3>
                <span class="stat-value"><?php echo $stats['total_readings'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-weight-scale"></i>
            </div>
            <div class="stat-info">
                <h3>Avg Weight</h3>
                <span class="stat-value"><?php echo $stats['avg_weight'] ? round($stats['avg_weight'], 1) : '0'; ?> kg</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-heartbeat"></i>
            </div>
            <div class="stat-info">
                <h3>Avg BP</h3>
                <span class="stat-value"><?php echo round($stats['avg_bp_systolic'] ?? 0); ?>/<?php echo round($stats['avg_bp_diastolic'] ?? 0); ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-heart"></i>
            </div>
            <div class="stat-info">
                <h3>Avg Heart Rate</h3>
                <span class="stat-value"><?php echo round($stats['avg_heart_rate'] ?? 0); ?> bpm</span>
            </div>
        </div>
    </div>

    <!-- Charts (Last 30 Days) -->
    <?php if (!empty($chart_labels)): ?>
    <div class="charts-section">
        <div class="chart-card">
            <div class="card-header">
                <h5><i class="fas fa-weight-scale"></i> Weight Trend (Last 30 Days)</h5>
            </div>
            <div class="card-body">
                <canvas id="weightChart" style="height: 250px;"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="card-header">
                <h5><i class="fas fa-heartbeat"></i> Blood Pressure Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="bpChart" style="height: 250px;"></canvas>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Progress History Table -->
    <div class="history-card">
        <div class="card-header">
            <h5><i class="fas fa-history"></i> Progress History</h5>
        </div>
        <div class="card-body">
            <?php if ($progress_result && mysqli_num_rows($progress_result) > 0): ?>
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
                                <th>Recorded By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($progress_result)): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($row['recorded_date'])); ?></td>
                                    <td>
                                        <?php if ($row['blood_pressure_systolic'] && $row['blood_pressure_diastolic']): ?>
                                            <?php echo $row['blood_pressure_systolic']; ?>/<?php echo $row['blood_pressure_diastolic']; ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row['heart_rate'] ?? '-'; ?> bpm</td>
                                    <td><?php echo $row['weight'] ? $row['weight'] . ' kg' : '-'; ?></td>
                                    <td><?php echo $row['temperature'] ? $row['temperature'] . '°F' : '-'; ?></td>
                                    <td><?php echo $row['blood_sugar'] ? $row['blood_sugar'] . ' mg/dL' : '-'; ?></td>
                                    <td><?php echo $row['recorded_by_name'] ?? 'Doctor'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-chart-line"></i>
                    <h3>No Progress Data</h3>
                    <p>Your health progress will appear here after your consultations.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.my-progress-page {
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

/* Current Status */
.current-status {
    background: white;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.current-status h5 {
    margin: 0 0 20px 0;
    color: #1f2937;
    font-size: 1rem;
}

.current-status h5 i {
    color: #10b981;
    margin-right: 8px;
}

.status-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
}

.status-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
}

.status-icon.bg-primary { background: #10b981; }
.status-icon.bg-success { background: #059669; }
.status-icon.bg-warning { background: #f59e0b; }
.status-icon.bg-info { background: #3b82f6; }
.status-icon.bg-danger { background: #ef4444; }

.status-info {
    flex: 1;
}

.status-info .label {
    display: block;
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.status-info .value {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1f2937;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-icon.bg-primary { background: #10b981; }
.stat-icon.bg-success { background: #059669; }
.stat-icon.bg-info { background: #3b82f6; }
.stat-icon.bg-warning { background: #f59e0b; }

.stat-info h3 {
    margin: 0 0 5px 0;
    font-size: 0.8rem;
    color: #6c757d;
}

.stat-value {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1f2937;
}

/* Charts Section */
.charts-section {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.chart-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.card-header h5 {
    margin: 0;
    font-size: 0.95rem;
    color: #1f2937;
}

.card-header h5 i {
    color: #10b981;
    margin-right: 8px;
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

.progress-table tr:hover td {
    background: #f8f9fa;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #1f2937;
}

.empty-state p {
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .charts-section {
        grid-template-columns: 1fr;
    }
    
    .progress-table {
        display: block;
        overflow-x: auto;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php if (!empty($chart_labels)): ?>
<script>
    // Weight Chart
    new Chart(document.getElementById('weightChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Weight (kg)',
                data: <?php echo json_encode($chart_weight); ?>,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Blood Pressure Chart
    new Chart(document.getElementById('bpChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Systolic',
                data: <?php echo json_encode($chart_bp_systolic); ?>,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.3,
                yAxisID: 'y'
            }, {
                label: 'Diastolic',
                data: <?php echo json_encode($chart_bp_diastolic); ?>,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3,
                yAxisID: 'y'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
<?php endif; ?>

<?php include '../includes/patient-footer.php'; ?>