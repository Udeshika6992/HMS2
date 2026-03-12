<?php
$page_title = 'View Prescription';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$prescription_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT p.*, 
               pat.full_name as patient_name,
               pat.address as patient_address,
               pat.phone as patient_phone,
               pat.email as patient_email,
               p2.blood_group,
               p2.date_of_birth,
               TIMESTAMPDIFF(YEAR, p2.date_of_birth, CURDATE()) as patient_age,
               doc.full_name as doctor_name,
               doc.email as doctor_email,
               d.specialization,
               d.qualification
        FROM prescriptions p
        JOIN users pat ON p.patient_id = pat.id
        JOIN users doc ON p.doctor_id = doc.id
        LEFT JOIN patients p2 ON pat.id = p2.user_id
        LEFT JOIN doctors d ON doc.id = d.user_id
        WHERE p.id = $prescription_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Prescription not found';
    redirect('index.php');
}

$prescription = mysqli_fetch_assoc($result);

// Get prescription items
$items_sql = "SELECT * FROM prescription_items WHERE prescription_id = $prescription_id";
$items_result = mysqli_query($conn, $items_sql);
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
                <h1 class="h2">Prescription Details</h1>
                <div>
                    <a href="index.php" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            
            <!-- Prescription Header -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <h4><?php echo SITE_NAME; ?></h4>
                            <p>Delthota Road, Delthota<br>Phone: 081 123 4567</p>
                        </div>
                        <div class="col-6 text-end">
                            <h4>Prescription</h4>
                            <p>#<?php echo str_pad($prescription['id'], 6, '0', STR_PAD_LEFT); ?><br>
                            Date: <?php echo formatDate($prescription['prescribed_date']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Patient Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="width: 120px;">Name:</th>
                                    <td><?php echo $prescription['patient_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Age/Gender:</th>
                                    <td><?php echo $prescription['patient_age']; ?> years</td>
                                </tr>
                                <tr>
                                    <th>Blood Group:</th>
                                    <td><?php echo $prescription['blood_group'] ?? '-'; ?></td>
                                </tr>
                                <tr>
                                    <th>Address:</th>
                                    <td><?php echo $prescription['patient_address'] ?? '-'; ?></td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td><?php echo $prescription['patient_phone'] ?? '-'; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Doctor Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="width: 120px;">Name:</th>
                                    <td><?php echo $prescription['doctor_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Specialization:</th>
                                    <td><?php echo $prescription['specialization'] ?? '-'; ?></td>
                                </tr>
                                <tr>
                                    <th>Qualification:</th>
                                    <td><?php echo $prescription['qualification'] ?? '-'; ?></td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td><?php echo $prescription['doctor_email']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Diagnosis -->
            <?php if ($prescription['diagnosis']): ?>
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Diagnosis</h5>
                </div>
                <div class="card-body">
                    <p><?php echo nl2br($prescription['diagnosis']); ?></p>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Prescription Items -->
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">Prescribed Medicines</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Medicine</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Duration</th>
                                    <th>Instructions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($items_result) > 0): ?>
                                    <?php $count = 1; ?>
                                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                                        <tr>
                                            <td><?php echo $count++; ?></td>
                                            <td><strong><?php echo $item['medicine_name']; ?></strong></td>
                                            <td><?php echo $item['dosage'] ?? '-'; ?></td>
                                            <td><?php echo $item['frequency'] ?? '-'; ?></td>
                                            <td><?php echo $item['duration'] ?? '-'; ?></td>
                                            <td><?php echo $item['instructions'] ?? '-'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">No medicines prescribed</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Additional Notes -->
            <?php if ($prescription['notes']): ?>
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Additional Notes</h5>
                </div>
                <div class="card-body">
                    <p><?php echo nl2br($prescription['notes']); ?></p>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Validity -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <p><strong>Prescribed Date:</strong> <?php echo formatDate($prescription['prescribed_date']); ?></p>
                        </div>
                        <div class="col-6">
                            <p><strong>Valid Until:</strong> <?php echo $prescription['valid_until'] ? formatDate($prescription['valid_until']) : 'Not specified'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>