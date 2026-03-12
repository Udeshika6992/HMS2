<?php
$page_title = 'View Appointment';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT a.*, 
               doc.full_name as doctor_name, 
               doc.email as doctor_email,
               doc.phone as doctor_phone,
               pat.full_name as patient_name,
               pat.email as patient_email,
               pat.phone as patient_phone,
               pat.address as patient_address,
               d.specialization,
               d.qualification,
               p.blood_group,
               p.date_of_birth,
               TIMESTAMPDIFF(YEAR, p.date_of_birth, CURDATE()) as patient_age
        FROM appointments a 
        JOIN users doc ON a.doctor_id = doc.id 
        JOIN users pat ON a.patient_id = pat.id 
        LEFT JOIN doctors d ON doc.id = d.user_id
        LEFT JOIN patients p ON pat.id = p.user_id
        WHERE a.id = $appointment_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Appointment not found';
    redirect('index.php');
}

$appointment = mysqli_fetch_assoc($result);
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
                <h1 class="h2">Appointment Details #<?php echo $appointment['id']; ?></h1>
                <div>
                    <a href="edit.php?id=<?php echo $appointment_id; ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="index.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Appointment Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="width: 150px;">Appointment ID:</th>
                                    <td>#<?php echo $appointment['id']; ?></td>
                                </tr>
                                <tr>
                                    <th>Date:</th>
                                    <td><?php echo formatDate($appointment['appointment_date']); ?></td>
                                </tr>
                                <tr>
                                    <th>Time:</th>
                                    <td><?php echo formatTime($appointment['appointment_time']); ?></td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <?php 
                                        $status_class = '';
                                        switch($appointment['status']) {
                                            case 'confirmed': $status_class = 'badge bg-success'; break;
                                            case 'pending': $status_class = 'badge bg-warning'; break;
                                            case 'completed': $status_class = 'badge bg-info'; break;
                                            case 'cancelled': $status_class = 'badge bg-danger'; break;
                                        }
                                        ?>
                                        <span class="<?php echo $status_class; ?>"><?php echo ucfirst($appointment['status']); ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Booked On:</th>
                                    <td><?php echo formatDate($appointment['created_at'], 'd M Y H:i'); ?></td>
                                </tr>
                            </table>
                            
                            <?php if ($appointment['symptoms']): ?>
                                <div class="mt-3">
                                    <h6>Symptoms / Reason:</h6>
                                    <p><?php echo nl2br($appointment['symptoms']); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($appointment['notes']): ?>
                                <div class="mt-3">
                                    <h6>Additional Notes:</h6>
                                    <p><?php echo nl2br($appointment['notes']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Patient Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="width: 150px;">Name:</th>
                                    <td><?php echo $appointment['patient_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td><?php echo $appointment['patient_email']; ?></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td><?php echo $appointment['patient_phone'] ?? 'Not provided'; ?></td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td><?php echo $appointment['patient_address'] ?? 'Not provided'; ?></td>
                                </tr>
                                <tr>
                                    <th>Age:</th>
                                    <td><?php echo $appointment['patient_age'] ?? '-'; ?> years</td>
                                </tr>
                                <tr>
                                    <th>Blood Group:</th>
                                    <td><?php echo $appointment['blood_group'] ?? '-'; ?></td>
                                </tr>
                            </table>
                            
                            <div class="mt-3">
                                <a href="../patients/view.php?id=<?php echo $appointment['patient_id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-user"></i> View Full Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Doctor Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table">
                                        <tr>
                                            <th style="width: 150px;">Name:</th>
                                            <td><?php echo $appointment['doctor_name']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td><?php echo $appointment['doctor_email']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Phone:</th>
                                            <td><?php echo $appointment['doctor_phone'] ?? 'Not provided'; ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table">
                                        <tr>
                                            <th style="width: 150px;">Specialization:</th>
                                            <td><?php echo $appointment['specialization'] ?? '-'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Qualification:</th>
                                            <td><?php echo $appointment['qualification'] ?? '-'; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <a href="../doctors/view.php?id=<?php echo $appointment['doctor_id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-user-md"></i> View Doctor Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5>Actions</h5>
                            <form method="POST" action="update-status.php" class="d-inline">
                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                <select name="status" class="form-select d-inline w-auto" style="display: inline-block !important; width: auto !important;">
                                    <option value="pending" <?php echo $appointment['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $appointment['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="completed" <?php echo $appointment['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $appointment['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Update Status</button>
                            </form>
                            <a href="edit.php?id=<?php echo $appointment['id']; ?>" class="btn btn-warning btn-sm">Edit Appointment</a>
                            <a href="delete.php?id=<?php echo $appointment['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete Appointment</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>