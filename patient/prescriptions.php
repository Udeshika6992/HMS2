<?php
$page_title = 'My Prescriptions';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get all prescriptions
$prescriptions_sql = "SELECT p.*, u.full_name as doctor_name, d.specialization,
                             (SELECT COUNT(*) FROM prescription_items WHERE prescription_id = p.id) as item_count
                      FROM prescriptions p
                      JOIN users u ON p.doctor_id = u.id
                      LEFT JOIN doctors d ON u.id = d.user_id
                      WHERE p.patient_id = $patient_id
                      ORDER BY p.prescribed_date DESC";
$prescriptions_result = mysqli_query($conn, $prescriptions_sql);

// Get statistics
$stats_sql = "SELECT 
                COUNT(*) as total_prescriptions,
                COUNT(DISTINCT doctor_id) as total_doctors,
                MAX(prescribed_date) as latest_prescription,
                COUNT(CASE WHEN valid_until >= CURDATE() OR valid_until IS NULL THEN 1 END) as active
              FROM prescriptions
              WHERE patient_id = $patient_id";
$stats_result = mysqli_query($conn, $stats_sql);
$stats = mysqli_fetch_assoc($stats_result);
?>
<?php include '../includes/patient-header.php'; ?>

<div class="prescriptions-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-prescription"></i>
            My Prescriptions
        </h1>
        <div class="header-actions">
            <span class="badge bg-success">Active: <?php echo $stats['active'] ?? 0; ?></span>
            <span class="badge bg-primary">Total: <?php echo $stats['total_prescriptions'] ?? 0; ?></span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-prescription"></i>
            </div>
            <div class="stat-info">
                <h3>Total Prescriptions</h3>
                <span class="stat-value"><?php echo $stats['total_prescriptions'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-success">
                <i class="fas fa-user-md"></i>
            </div>
            <div class="stat-info">
                <h3>Doctors</h3>
                <span class="stat-value"><?php echo $stats['total_doctors'] ?? 0; ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-info">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>Latest</h3>
                <span class="stat-value"><?php echo $stats['latest_prescription'] ? date('d M', strtotime($stats['latest_prescription'])) : 'N/A'; ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>Active</h3>
                <span class="stat-value"><?php echo $stats['active'] ?? 0; ?></span>
            </div>
        </div>
    </div>

    <!-- Prescriptions List -->
    <div class="prescriptions-list">
        <?php if ($prescriptions_result && mysqli_num_rows($prescriptions_result) > 0): ?>
            <?php while($presc = mysqli_fetch_assoc($prescriptions_result)): 
                $is_valid = !$presc['valid_until'] || strtotime($presc['valid_until']) >= time();
            ?>
                <div class="prescription-card <?php echo !$is_valid ? 'expired' : ''; ?>">
                    <div class="prescription-header">
                        <div class="doctor-info">
                            <div class="doctor-avatar">
                                <?php echo strtoupper(substr($presc['doctor_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <h4>Dr. <?php echo $presc['doctor_name']; ?></h4>
                                <p class="specialization"><?php echo $presc['specialization'] ?? 'General Practitioner'; ?></p>
                            </div>
                        </div>
                        <div class="prescription-date">
                            <i class="fas fa-calendar-alt"></i>
                            <?php echo date('d M Y', strtotime($presc['prescribed_date'])); ?>
                        </div>
                    </div>

                    <div class="prescription-body">
                        <?php if ($presc['diagnosis']): ?>
                            <div class="diagnosis">
                                <strong>Diagnosis:</strong>
                                <p><?php echo $presc['diagnosis']; ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="items-count">
                            <i class="fas fa-pills"></i>
                            <?php echo $presc['item_count']; ?> medicine(s) prescribed
                        </div>

                        <?php if ($presc['valid_until']): ?>
                            <div class="validity <?php echo !$is_valid ? 'expired' : ''; ?>">
                                <i class="fas fa-clock"></i>
                                Valid until: <?php echo date('d M Y', strtotime($presc['valid_until'])); ?>
                                <?php if (!$is_valid): ?>
                                    <span class="badge bg-danger">Expired</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($presc['notes']): ?>
                            <div class="notes">
                                <small><?php echo $presc['notes']; ?></small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="prescription-footer">
                        <div class="action-buttons">
                            <a href="view-prescription.php?id=<?php echo $presc['id']; ?>" class="btn-action view">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            <a href="download-prescription.php?id=<?php echo $presc['id']; ?>" class="btn-action download">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-prescription"></i>
                <h3>No Prescriptions Found</h3>
                <p>Your prescriptions will appear here after your consultations with doctors.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.prescriptions-page {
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

.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.badge.bg-success { background: #d1e7dd; color: #0f5132; }
.badge.bg-primary { background: #e7f1ff; color: #0d6efd; }

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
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

/* Prescriptions List */
.prescriptions-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.prescription-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    overflow: hidden;
    border-left: 4px solid #10b981;
}

.prescription-card.expired {
    border-left-color: #6c757d;
    opacity: 0.8;
}

.prescription-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.doctor-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.doctor-avatar {
    width: 45px;
    height: 45px;
    background: #10b981;
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    font-weight: bold;
}

.doctor-info h4 {
    margin: 0 0 4px 0;
    font-size: 1rem;
}

.specialization {
    margin: 0;
    color: #6c757d;
    font-size: 0.8rem;
}

.prescription-date {
    color: #6c757d;
    font-size: 0.85rem;
}

.prescription-date i {
    margin-right: 5px;
    color: #10b981;
}

.prescription-body {
    padding: 20px;
}

.diagnosis {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 15px;
}

.diagnosis strong {
    display: block;
    margin-bottom: 5px;
    color: #495057;
    font-size: 0.85rem;
}

.diagnosis p {
    margin: 0;
    color: #212529;
    font-size: 0.9rem;
}

.items-count {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #10b981;
    font-weight: 500;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.validity {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: #495057;
    background: #f8f9fa;
    padding: 8px 12px;
    border-radius: 6px;
}

.validity.expired {
    color: #842029;
    background: #f8d7da;
}

.validity i {
    color: #10b981;
}

.validity.expired i {
    color: #842029;
}

.notes {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px dashed #e9ecef;
    color: #6c757d;
    font-style: italic;
}

.prescription-footer {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn-action {
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.85rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-action.view {
    background: #e7f1ff;
    color: #0d6efd;
}

.btn-action.download {
    background: #e2e3e5;
    color: #4b5563;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 16px;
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
    
    .prescription-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
        justify-content: center;
    }
}
</style>

<?php include '../includes/patient-footer.php'; ?>