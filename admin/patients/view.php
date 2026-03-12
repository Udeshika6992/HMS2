<?php
$page_title = 'View Patient';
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

// Get patient's appointments
$appt_sql = "SELECT a.*, u.full_name as doctor_name, d.specialization 
             FROM appointments a 
             JOIN users u ON a.doctor_id = u.id 
             LEFT JOIN doctors d ON u.id = d.user_id
             WHERE a.patient_id = $user_id 
             ORDER BY a.appointment_date DESC 
             LIMIT 10";
$appt_result = mysqli_query($conn, $appt_sql);

// Get medical records
$records_sql = "SELECT mr.*, u.full_name as doctor_name 
                FROM medical_records mr 
                JOIN users u ON mr.doctor_id = u.id 
                WHERE mr.patient_id = $user_id 
                ORDER BY mr.record_date DESC 
                LIMIT 10";
$records_result = mysqli_query($conn, $records_sql);

// Get prescriptions
$presc_sql = "SELECT p.*, u.full_name as doctor_name 
              FROM prescriptions p 
              JOIN users u ON p.doctor_id = u.id 
              WHERE p.patient_id = $user_id 
              ORDER BY p.prescribed_date DESC 
              LIMIT 10";
$presc_result = mysqli_query($conn, $presc_sql);

// Get progress data
$progress_sql = "SELECT * FROM patient_progress WHERE patient_id = $user_id ORDER BY recorded_date DESC LIMIT 5";
$progress_result = mysqli_query($conn, $progress_sql);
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
                <h1 class="h2">Patient Details: <?php echo $patient['full_name']; ?></h1>
                <div>
                    <a href="edit.php?id=<?php echo $user_id; ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="medical-history.php?id=<?php echo $user_id; ?>" class="btn btn-sm btn-info">
                        <i class="fas fa-notes-medical"></i> Medical History
                    </a>
                    <a href="index.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <img src="../../assets/images/avatars/<?php echo $patient['profile_image'] ?? 'default-avatar.png'; ?>" 
                                 alt="Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">
                            <h4><?php echo $patient['full_name']; ?></h4>
                            <p class="text-muted">@<?php echo $patient['username']; ?></p>
                            <p>
                                <?php if ($patient['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                                <?php if ($patient['blood_group']): ?>
                                    <span class="badge bg-info">Blood: <?php echo $patient['blood_group']; ?></span>
                                <?php endif; ?>
                            </p>
                            
                            <div class="row mt-3">
                                <div class="col-6">
                                    <h5><?php echo $patient['age'] ?? '-'; ?></h5>
                                    <small class="text-muted">Age</small>
                                </div>
                                <div class="col-6">
                                    <h5><?php echo ucfirst($patient['gender'] ?? '-'); ?></h5>
                                    <small class="text-muted">Gender</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8 mb-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Contact Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="width: 150px;">Email:</th>
                                    <td><?php echo $patient['email']; ?></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td><?php echo $patient['phone'] ?? 'Not provided'; ?></td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td><?php echo $patient['address'] ?? 'Not provided'; ?></td>
                                </tr>
                                <tr>
                                    <th>Date of Birth:</th>
                                    <td><?php echo $patient['date_of_birth'] ? formatDate($patient['date_of_birth']) : 'Not provided'; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Emergency Contact</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($patient['emergency_name'] || $patient['emergency_contact']): ?>
                                <p><strong>Name:</strong> <?php echo $patient['emergency_name'] ?? 'Not provided'; ?></p>
                                <p><strong>Phone:</strong> <?php echo $patient['emergency_contact'] ?? 'Not provided'; ?></p>
                            <?php else: ?>
                                <p class="text-muted">No emergency contact information</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($patient['allergies'] || $patient['chronic_diseases'] || $patient['current_medications']): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Medical Information</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($patient['allergies']): ?>
                                <p><strong>Allergies:</strong> <?php echo nl2br($patient['allergies']); ?></p>
                            <?php endif; ?>
                            <?php if ($patient['chronic_diseases']): ?>
                                <p><strong>Chronic Diseases:</strong> <?php echo nl2br($patient['chronic_diseases']); ?></p>
                            <?php endif; ?>
                            <?php if ($patient['current_medications']): ?>
                                <p><strong>Current Medications:</strong> <?php echo nl2br($patient['current_medications']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Tabs for different sections -->
            <ul class="nav nav-tabs mb-4" id="patientTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="appointments-tab" data-bs-toggle="tab" data-bs-target="#appointments" type="button" role="tab">Recent Appointments</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="records-tab" data-bs-toggle="tab" data-bs-target="#records" type="button" role="tab">Medical Records</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="prescriptions-tab" data-bs-toggle="tab" data-bs-target="#prescriptions" type="button" role="tab">Prescriptions</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="progress-tab" data-bs-toggle="tab" data-bs-target="#progress" type="button" role="tab">Health Progress</button>
                </li>
            </ul>
            
            <div class="tab-content" id="patientTabsContent">
                <!-- Appointments Tab -->
                <div class="tab-pane fade show active" id="appointments" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Doctor</th>
                                            <th>Specialization</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($appt_result && mysqli_num_rows($appt_result) > 0): ?>
                                            <?php while($apt = mysqli_fetch_assoc($appt_result)): ?>
                                                <tr>
                                                    <td><?php echo $apt['doctor_name']; ?></td>
                                                    <td><?php echo $apt['specialization'] ?? '-'; ?></td>
                                                    <td><?php echo formatDate($apt['appointment_date']); ?></td>
                                                    <td><?php echo formatTime($apt['appointment_time']); ?></td>
                                                    <td>
                                                        <?php 
                                                        $status_class = '';
                                                        switch($apt['status']) {
                                                            case 'confirmed': $status_class = 'badge bg-success'; break;
                                                            case 'pending': $status_class = 'badge bg-warning'; break;
                                                            case 'completed': $status_class = 'badge bg-info'; break;
                                                            case 'cancelled': $status_class = 'badge bg-danger'; break;
                                                        }
                                                        ?>
                                                        <span class="<?php echo $status_class; ?>"><?php echo ucfirst($apt['status']); ?></span>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No appointments found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Medical Records Tab -->
                <div class="tab-pane fade" id="records" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Doctor</th>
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
                                                    <td><?php echo substr($record['diagnosis'] ?? '', 0, 50); ?></td>
                                                    <td><?php echo substr($record['treatment'] ?? '', 0, 50); ?></td>
                                                    <td><?php echo $record['follow_up_date'] ? formatDate($record['follow_up_date']) : '-'; ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No medical records found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Prescriptions Tab -->
                <div class="tab-pane fade" id="prescriptions" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Doctor</th>
                                            <th>Diagnosis</th>
                                            <th>Valid Until</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($presc_result && mysqli_num_rows($presc_result) > 0): ?>
                                            <?php while($presc = mysqli_fetch_assoc($presc_result)): ?>
                                                <tr>
                                                    <td><?php echo formatDate($presc['prescribed_date']); ?></td>
                                                    <td><?php echo $presc['doctor_name']; ?></td>
                                                    <td><?php echo substr($presc['diagnosis'] ?? '', 0, 50); ?></td>
                                                    <td><?php echo $presc['valid_until'] ? formatDate($presc['valid_until']) : '-'; ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center">No prescriptions found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Progress Tab -->
                <div class="tab-pane fade" id="progress" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>BP</th>
                                            <th>Heart Rate</th>
                                            <th>Weight</th>
                                            <th>Temperature</th>
                                            <th>Blood Sugar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($progress_result && mysqli_num_rows($progress_result) > 0): ?>
                                            <?php while($prog = mysqli_fetch_assoc($progress_result)): ?>
                                                <tr>
                                                    <td><?php echo formatDate($prog['recorded_date']); ?></td>
                                                    <td><?php echo $prog['blood_pressure_systolic'] ? $prog['blood_pressure_systolic'] . '/' . $prog['blood_pressure_diastolic'] : '-'; ?></td>
                                                    <td><?php echo $prog['heart_rate'] ?? '-'; ?></td>
                                                    <td><?php echo $prog['weight'] ? $prog['weight'] . ' kg' : '-'; ?></td>
                                                    <td><?php echo $prog['temperature'] ? $prog['temperature'] . '°F' : '-'; ?></td>
                                                    <td><?php echo $prog['blood_sugar'] ?? '-'; ?></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center">No progress data found</td>
                                            </tr>
                                        <?php endif; ?>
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

<?php include '../../includes/footer.php'; ?>