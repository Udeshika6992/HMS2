<?php
$page_title = 'Patient Medical History';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$patient = getPatientDetails($user_id);

if (!$patient) {
    $_SESSION['error'] = 'Patient not found';
    redirect('index.php');
}

// Get all medical records
$records_sql = "SELECT mr.*, u.full_name as doctor_name, d.specialization 
                FROM medical_records mr 
                JOIN users u ON mr.doctor_id = u.id 
                LEFT JOIN doctors d ON u.id = d.user_id
                WHERE mr.patient_id = $user_id 
                ORDER BY mr.record_date DESC";
$records_result = mysqli_query($conn, $records_sql);

// Get all prescriptions
$presc_sql = "SELECT p.*, u.full_name as doctor_name, 
              (SELECT COUNT(*) FROM prescription_items WHERE prescription_id = p.id) as item_count
              FROM prescriptions p 
              JOIN users u ON p.doctor_id = u.id 
              WHERE p.patient_id = $user_id 
              ORDER BY p.prescribed_date DESC";
$presc_result = mysqli_query($conn, $presc_sql);

// Get all progress data for charts
$progress_sql = "SELECT * FROM patient_progress WHERE patient_id = $user_id ORDER BY recorded_date ASC";
$progress_result = mysqli_query($conn, $progress_sql);
$progress_data = [];
while ($row = mysqli_fetch_assoc($progress_result)) {
    $progress_data[] = $row;
}

// Prepare chart data
$chart_dates = [];
$chart_bp_systolic = [];
$chart_bp_diastolic = [];
$chart_heart_rate = [];
$chart_weight = [];
$chart_blood_sugar = [];

foreach ($progress_data as $data) {
    $chart_dates[] = date('d M', strtotime($data['recorded_date']));
    $chart_bp_systolic[] = $data['blood_pressure_systolic'] ?? null;
    $chart_bp_diastolic[] = $data['blood_pressure_diastolic'] ?? null;
    $chart_heart_rate[] = $data['heart_rate'] ?? null;
    $chart_weight[] = $data['weight'] ?? null;
    $chart_blood_sugar[] = $data['blood_sugar'] ?? null;
}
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
                <h1 class="h2">Medical History: <?php echo $patient['full_name']; ?></h1>
                <div>
                    <a href="view.php?id=<?php echo $user_id; ?>" class="btn btn-sm btn-info">
                        <i class="fas fa-arrow-left"></i> Back to Patient
                    </a>
                </div>
            </div>
            
            <!-- Patient Info Summary -->
            <div class="alert alert-info mb-4">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Patient:</strong> <?php echo $patient['full_name']; ?>
                    </div>
                    <div class="col-md-2">
                        <strong>Age:</strong> <?php echo $patient['age'] ?? '-'; ?>
                    </div>
                    <div class="col-md-2">
                        <strong>Gender:</strong> <?php echo ucfirst($patient['gender'] ?? '-'); ?>
                    </div>
                    <div class="col-md-2">
                        <strong>Blood Group:</strong> <?php echo $patient['blood_group'] ?? '-'; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Contact:</strong> <?php echo $patient['phone'] ?? '-'; ?>
                    </div>
                </div>
            </div>
            
            <!-- Progress Charts -->
            <?php if (!empty($progress_data)): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Health Progress Charts</h5>
                </div>
                <div class="card-body">
                    <canvas id="bpChart" style="height: 300px; margin-bottom: 30px;"></canvas>
                    <canvas id="weightChart" style="height: 300px;"></canvas>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Medical Records -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Medical Records</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Diagnosis</th>
                                    <th>Treatment</th>
                                    <th>Follow Up</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($records_result && mysqli_num_rows($records_result) > 0): ?>
                                    <?php while($record = mysqli_fetch_assoc($records_result)): ?>
                                        <tr>
                                            <td><?php echo formatDate($record['record_date']); ?></td>
                                            <td><?php echo $record['doctor_name']; ?></td>
                                            <td><?php echo $record['specialization'] ?? '-'; ?></td>
                                            <td><?php echo nl2br($record['diagnosis'] ?? '-'); ?></td>
                                            <td><?php echo nl2br($record['treatment'] ?? '-'); ?></td>
                                            <td><?php echo $record['follow_up_date'] ? formatDate($record['follow_up_date']) : '-'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No medical records found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Prescriptions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Prescriptions</h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="prescriptionsAccordion">
                        <?php if ($presc_result && mysqli_num_rows($presc_result) > 0): ?>
                            <?php $presc_count = 0; ?>
                            <?php while($presc = mysqli_fetch_assoc($presc_result)): 
                                $presc_count++;
                                // Get prescription items
                                $items_sql = "SELECT * FROM prescription_items WHERE prescription_id = " . $presc['id'];
                                $items_result = mysqli_query($conn, $items_sql);
                            ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button <?php echo $presc_count > 1 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#presc<?php echo $presc['id']; ?>">
                                            <strong><?php echo formatDate($presc['prescribed_date']); ?></strong> - 
                                            Dr. <?php echo $presc['doctor_name']; ?> - 
                                            <?php echo $presc['diagnosis'] ?? 'Prescription'; ?>
                                            <span class="badge bg-info ms-3"><?php echo $presc['item_count']; ?> items</span>
                                        </button>
                                    </h2>
                                    <div id="presc<?php echo $presc['id']; ?>" class="accordion-collapse collapse <?php echo $presc_count == 1 ? 'show' : ''; ?>" data-bs-parent="#prescriptionsAccordion">
                                        <div class="accordion-body">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Medicine</th>
                                                        <th>Dosage</th>
                                                        <th>Frequency</th>
                                                        <th>Duration</th>
                                                        <th>Instructions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                                                        <tr>
                                                            <td><?php echo $item['medicine_name']; ?></td>
                                                            <td><?php echo $item['dosage'] ?? '-'; ?></td>
                                                            <td><?php echo $item['frequency'] ?? '-'; ?></td>
                                                            <td><?php echo $item['duration'] ?? '-'; ?></td>
                                                            <td><?php echo $item['instructions'] ?? '-'; ?></td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                            <?php if ($presc['notes']): ?>
                                                <p class="mt-2 mb-0"><strong>Notes:</strong> <?php echo nl2br($presc['notes']); ?></p>
                                            <?php endif; ?>
                                            <?php if ($presc['valid_until']): ?>
                                                <p class="mt-2 mb-0 text-muted"><small>Valid until: <?php echo formatDate($presc['valid_until']); ?></small></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-center">No prescriptions found</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    <?php if (!empty($progress_data)): ?>
    // Blood Pressure Chart
    const bpCtx = document.getElementById('bpChart').getContext('2d');
    new Chart(bpCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_dates); ?>,
            datasets: [{
                label: 'Systolic',
                data: <?php echo json_encode($chart_bp_systolic); ?>,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1
            }, {
                label: 'Diastolic',
                data: <?php echo json_encode($chart_bp_diastolic); ?>,
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Blood Pressure Trends'
                }
            }
        }
    });

    // Weight Chart
    const weightCtx = document.getElementById('weightChart').getContext('2d');
    new Chart(weightCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_dates); ?>,
            datasets: [{
                label: 'Weight (kg)',
                data: <?php echo json_encode($chart_weight); ?>,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Weight Trends'
                }
            }
        }
    });
    <?php endif; ?>
</script>

<?php include '../../includes/footer.php'; ?>