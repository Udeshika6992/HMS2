<?php
$page_title = 'View Prescription';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$prescription_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get prescription details
$sql = "SELECT p.*, 
               u.full_name as doctor_name,
               u.email as doctor_email,
               u.phone as doctor_phone,
               d.specialization,
               d.qualification,
               pat.full_name as patient_name,
               pat.email as patient_email,
               pat.phone as patient_phone,
               p2.date_of_birth,
               p2.blood_group,
               TIMESTAMPDIFF(YEAR, p2.date_of_birth, CURDATE()) as patient_age
        FROM prescriptions p
        JOIN users u ON p.doctor_id = u.id
        LEFT JOIN doctors d ON u.id = d.user_id
        JOIN users pat ON p.patient_id = pat.id
        LEFT JOIN patients p2 ON pat.id = p2.user_id
        WHERE p.id = $prescription_id AND p.patient_id = $patient_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Prescription not found';
    redirect('prescriptions.php');
}

$prescription = mysqli_fetch_assoc($result);

// Get prescription items
$items_sql = "SELECT * FROM prescription_items WHERE prescription_id = $prescription_id ORDER BY id ASC";
$items_result = mysqli_query($conn, $items_sql);

$is_valid = !$prescription['valid_until'] || strtotime($prescription['valid_until']) >= time();
?>
<?php include '../includes/patient-header.php'; ?>

<div class="view-prescription-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-prescription"></i>
            Prescription Details
        </h1>
        <div class="header-actions">
            <a href="prescriptions.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Prescriptions
            </a>
            <a href="download-prescription.php?id=<?php echo $prescription_id; ?>" class="btn btn-primary">
                <i class="fas fa-download"></i> Download
            </a>
        </div>
    </div>

    <!-- Prescription Header -->
    <div class="prescription-header">
        <div class="hospital-info">
            <h2>Delthota Divisional Hospital</h2>
            <p>Delthota Road, Delthota, Sri Lanka</p>
            <p>Tel: +94 81 123 4567 | Emergency: 1990</p>
        </div>
        <div class="prescription-id">
            <span class="label">Prescription #</span>
            <span class="value"><?php echo str_pad($prescription['id'], 6, '0', STR_PAD_LEFT); ?></span>
        </div>
    </div>

    <!-- Prescription Meta -->
    <div class="prescription-meta">
        <div class="meta-item">
            <span class="meta-label">Date</span>
            <span class="meta-value"><?php echo date('l, d F Y', strtotime($prescription['prescribed_date'])); ?></span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Valid Until</span>
            <span class="meta-value <?php echo !$is_valid ? 'text-danger' : ''; ?>">
                <?php echo $prescription['valid_until'] ? date('l, d F Y', strtotime($prescription['valid_until'])) : 'Not specified'; ?>
                <?php if (!$is_valid): ?>
                    <span class="badge bg-danger ms-2">Expired</span>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <div class="row g-4">
        <!-- Doctor & Patient Info -->
        <div class="col-md-6">
            <div class="info-card">
                <h5><i class="fas fa-user-md"></i> Prescribing Doctor</h5>
                <div class="info-content">
                    <p><strong>Dr. <?php echo $prescription['doctor_name']; ?></strong></p>
                    <p><?php echo $prescription['specialization'] ?? 'General Practitioner'; ?></p>
                    <p><?php echo $prescription['qualification'] ?? 'MBBS'; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo $prescription['doctor_email']; ?></p>
                    <?php if ($prescription['doctor_phone']): ?>
                        <p><i class="fas fa-phone"></i> <?php echo $prescription['doctor_phone']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-card">
                <h5><i class="fas fa-user"></i> Patient Information</h5>
                <div class="info-content">
                    <p><strong><?php echo $prescription['patient_name']; ?></strong></p>
                    <?php if ($prescription['patient_age']): ?>
                        <p>Age: <?php echo $prescription['patient_age']; ?> years</p>
                    <?php endif; ?>
                    <?php if ($prescription['blood_group']): ?>
                        <p>Blood Group: <?php echo $prescription['blood_group']; ?></p>
                    <?php endif; ?>
                    <p><i class="fas fa-envelope"></i> <?php echo $prescription['patient_email']; ?></p>
                    <?php if ($prescription['patient_phone']): ?>
                        <p><i class="fas fa-phone"></i> <?php echo $prescription['patient_phone']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Diagnosis -->
        <?php if ($prescription['diagnosis']): ?>
        <div class="col-12">
            <div class="diagnosis-card">
                <h5><i class="fas fa-notes-medical"></i> Diagnosis</h5>
                <p><?php echo nl2br($prescription['diagnosis']); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Prescribed Medicines -->
        <div class="col-12">
            <div class="medicines-card">
                <h5><i class="fas fa-pills"></i> Prescribed Medicines</h5>
                <div class="table-responsive">
                    <table class="medicines-table">
                        <thead>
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
                            <?php 
                            $count = 1;
                            while($item = mysqli_fetch_assoc($items_result)): 
                            ?>
                                <tr>
                                    <td><?php echo $count++; ?></td>
                                    <td><strong><?php echo $item['medicine_name']; ?></strong></td>
                                    <td><?php echo $item['dosage'] ?? '-'; ?></td>
                                    <td><?php echo $item['frequency'] ?? '-'; ?></td>
                                    <td><?php echo $item['duration'] ?? '-'; ?></td>
                                    <td><?php echo $item['instructions'] ?? '-'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Additional Notes -->
        <?php if ($prescription['notes']): ?>
        <div class="col-12">
            <div class="notes-card">
                <h5><i class="fas fa-sticky-note"></i> Additional Notes</h5>
                <p><?php echo nl2br($prescription['notes']); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Footer Actions -->
        <div class="col-12">
            <div class="footer-actions">
                <a href="download-prescription.php?id=<?php echo $prescription_id; ?>" class="btn btn-primary">
                    <i class="fas fa-download"></i> Download Prescription
                </a>
                <a href="#" onclick="window.print()" class="btn btn-secondary">
                    <i class="fas fa-print"></i> Print
                </a>
            </div>
            <div class="disclaimer">
                <small>This is a computer generated prescription and is valid only with doctor's signature.</small>
            </div>
        </div>
    </div>
</div>

<style>
.view-prescription-page {
    padding: 20px;
    background: #f8f9fa;
    min-height: 100vh;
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

/* Prescription Header */
.prescription-header {
    background: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    border-left: 4px solid #10b981;
}

.hospital-info h2 {
    margin: 0 0 10px 0;
    color: #1f2937;
    font-size: 1.5rem;
}

.hospital-info p {
    margin: 5px 0;
    color: #6c757d;
    font-size: 0.9rem;
}

.prescription-id {
    text-align: right;
}

.prescription-id .label {
    display: block;
    color: #6c757d;
    font-size: 0.85rem;
    margin-bottom: 5px;
}

.prescription-id .value {
    font-size: 1.3rem;
    font-weight: 700;
    color: #10b981;
}

/* Prescription Meta */
.prescription-meta {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    display: flex;
    gap: 40px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.meta-item {
    display: flex;
    flex-direction: column;
}

.meta-label {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.meta-value {
    font-size: 1rem;
    font-weight: 500;
    color: #1f2937;
}

.meta-value.text-danger {
    color: #dc3545;
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    height: 100%;
}

.info-card h5 {
    margin: 0 0 20px 0;
    color: #10b981;
    font-size: 1rem;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
}

.info-card h5 i {
    margin-right: 8px;
}

.info-content p {
    margin: 8px 0;
    color: #4b5563;
}

.info-content p i {
    width: 20px;
    color: #10b981;
}

/* Diagnosis Card */
.diagnosis-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.diagnosis-card h5 {
    margin: 0 0 15px 0;
    color: #10b981;
    font-size: 1rem;
}

.diagnosis-card p {
    margin: 0;
    color: #4b5563;
    line-height: 1.6;
}

/* Medicines Card */
.medicines-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.medicines-card h5 {
    margin: 0 0 20px 0;
    color: #10b981;
    font-size: 1rem;
}

.medicines-table {
    width: 100%;
    border-collapse: collapse;
}

.medicines-table th {
    background: #f8f9fa;
    padding: 12px;
    text-align: left;
    font-size: 0.85rem;
    font-weight: 600;
    color: #495057;
}

.medicines-table td {
    padding: 12px;
    border-bottom: 1px solid #e9ecef;
    font-size: 0.9rem;
}

.medicines-table tr:last-child td {
    border-bottom: none;
}

/* Notes Card */
.notes-card {
    background: #fff3cd;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.notes-card h5 {
    margin: 0 0 15px 0;
    color: #856404;
    font-size: 1rem;
}

.notes-card p {
    margin: 0;
    color: #856404;
}

/* Footer Actions */
.footer-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn-primary {
    background: #10b981;
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #059669;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.disclaimer {
    margin-top: 20px;
    text-align: center;
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .prescription-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .prescription-meta {
        flex-direction: column;
        gap: 15px;
    }
    
    .footer-actions {
        flex-direction: column;
    }
    
    .btn-primary, .btn-secondary {
        width: 100%;
        text-align: center;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>