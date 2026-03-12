<?php
$page_title = 'Medical History';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get all medical records
$records_sql = "SELECT mr.*, u.full_name as doctor_name, d.specialization
                FROM medical_records mr
                JOIN users u ON mr.doctor_id = u.id
                LEFT JOIN doctors d ON u.id = d.user_id
                WHERE mr.patient_id = $patient_id
                ORDER BY mr.record_date DESC";
$records_result = mysqli_query($conn, $records_sql);

// Get statistics
$stats_sql = "SELECT 
                COUNT(*) as total_records,
                COUNT(DISTINCT doctor_id) as total_doctors,
                MAX(record_date) as last_record,
                MIN(record_date) as first_record
              FROM medical_records
              WHERE patient_id = $patient_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);

// Get conditions by year for chart
$yearly_sql = "SELECT 
                YEAR(record_date) as year,
                COUNT(*) as count
               FROM medical_records
               WHERE patient_id = $patient_id
               GROUP BY YEAR(record_date)
               ORDER BY year DESC";
$yearly_result = mysqli_query($conn, $yearly_sql);
$years = [];
$yearly_counts = [];
while ($row = mysqli_fetch_assoc($yearly_result)) {
    $years[] = $row['year'];
    $yearly_counts[] = $row['count'];
}
?>
<?php include '../includes/patient-header.php'; ?>

<div class="medical-history-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-notes-medical"></i>
            Medical History
        </h1>
        <div class="header-actions">
            <a href="dashboard.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-file-medical"></i>
            </div>
            <div class="stat-info">
                <h3>Total Records</h3>
                <span class="stat-value"><?php echo $stats['total_records'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-user-md"></i>
            </div>
            <div class="stat-info">
                <h3>Doctors Seen</h3>
                <span class="stat-value"><?php echo $stats['total_doctors'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-info">
                <h3>First Visit</h3>
                <span class="stat-value"><?php echo $stats['first_record'] ? date('d M Y', strtotime($stats['first_record'])) : 'N/A'; ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>Last Visit</h3>
                <span class="stat-value"><?php echo $stats['last_record'] ? date('d M Y', strtotime($stats['last_record'])) : 'N/A'; ?></span>
            </div>
        </div>
    </div>

    <!-- Yearly Chart -->
    <?php if (!empty($years)): ?>
    <div class="chart-card">
        <div class="card-header">
            <h5><i class="fas fa-chart-bar"></i> Records by Year</h5>
        </div>
        <div class="card-body">
            <canvas id="yearlyChart" style="height: 250px;"></canvas>
        </div>
    </div>
    <?php endif; ?>

    <!-- Records Timeline -->
    <div class="timeline-card">
        <div class="card-header">
            <h5><i class="fas fa-history"></i> Medical Records Timeline</h5>
        </div>
        <div class="card-body">
            <?php if ($records_result && mysqli_num_rows($records_result) > 0): ?>
                <div class="timeline">
                    <?php 
                    $current_year = '';
                    while($record = mysqli_fetch_assoc($records_result)): 
                        $year = date('Y', strtotime($record['record_date']));
                    ?>
                        <?php if ($year != $current_year): ?>
                            <?php if ($current_year != '') echo '</div>'; ?>
                            <div class="timeline-year">
                                <div class="year-badge"><?php echo $year; ?></div>
                            </div>
                            <div class="year-records">
                            <?php $current_year = $year; ?>
                        <?php endif; ?>

                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <span class="record-date">
                                        <i class="fas fa-calendar-alt"></i> 
                                        <?php echo date('d M', strtotime($record['record_date'])); ?>
                                    </span>
                                    <span class="doctor-name">
                                        <i class="fas fa-user-md"></i> Dr. <?php echo $record['doctor_name']; ?>
                                    </span>
                                </div>
                                
                                <?php if ($record['diagnosis']): ?>
                                    <div class="diagnosis-box">
                                        <strong>Diagnosis:</strong>
                                        <p><?php echo nl2br($record['diagnosis']); ?></p>
                                    </div>
                                <?php endif; ?>

                                <?php if ($record['treatment']): ?>
                                    <div class="treatment-box">
                                        <strong>Treatment:</strong>
                                        <p><?php echo nl2br($record['treatment']); ?></p>
                                    </div>
                                <?php endif; ?>

                                <div class="timeline-footer">
                                    <a href="view-record.php?id=<?php echo $record['id']; ?>" class="btn-view">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                    <a href="download-record.php?id=<?php echo $record['id']; ?>" class="btn-download">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-notes-medical"></i>
                    <h3>No Medical Records Found</h3>
                    <p>Your medical history will appear here after your first consultation.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.medical-history-page {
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

/* Chart Card */
.chart-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    overflow: hidden;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.card-header h5 {
    margin: 0;
    font-size: 1rem;
    color: #1f2937;
}

.card-header h5 i {
    color: #10b981;
    margin-right: 8px;
}

.card-body {
    padding: 20px;
}

/* Timeline Card */
.timeline-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
}

/* Timeline */
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-year {
    position: relative;
    margin: 30px 0 20px 0;
}

.year-badge {
    display: inline-block;
    background: #10b981;
    color: white;
    padding: 5px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
    position: relative;
    left: 20px;
}

.year-records {
    margin-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    padding-left: 45px;
}

.timeline-dot {
    position: absolute;
    left: 23px;
    top: 5px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #10b981;
    border: 3px solid white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    z-index: 1;
}

.timeline-content {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    position: relative;
    transition: all 0.3s;
}

.timeline-content:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.record-date {
    font-weight: 600;
    color: #10b981;
    background: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
}

.record-date i {
    margin-right: 4px;
}

.doctor-name {
    font-size: 0.85rem;
    color: #6c757d;
}

.doctor-name i {
    margin-right: 4px;
    color: #10b981;
}

.diagnosis-box,
.treatment-box {
    background: white;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 10px;
}

.diagnosis-box strong,
.treatment-box strong {
    display: block;
    margin-bottom: 5px;
    color: #495057;
    font-size: 0.85rem;
}

.diagnosis-box p,
.treatment-box p {
    margin: 0;
    color: #212529;
    font-size: 0.9rem;
}

.timeline-footer {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
}

.btn-view, .btn-download {
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.8rem;
    transition: all 0.3s;
}

.btn-view {
    background: #e7f1ff;
    color: #0d6efd;
}

.btn-download {
    background: #e2e3e5;
    color: #4b5563;
}

.btn-view:hover, .btn-download:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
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
    
    .timeline::before {
        left: 20px;
    }
    
    .timeline-item {
        padding-left: 35px;
    }
    
    .timeline-dot {
        left: 13px;
    }
    
    .timeline-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php if (!empty($years)): ?>
<script>
    const ctx = document.getElementById('yearlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($years); ?>,
            datasets: [{
                label: 'Number of Records',
                data: <?php echo json_encode($yearly_counts); ?>,
                backgroundColor: '#10b981',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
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
<?php endif; ?>

<?php include '../includes/patient-footer.php'; ?>