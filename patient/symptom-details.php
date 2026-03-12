<?php
$page_title = 'Symptom Details';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$symptom_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get symptom details
$sql = "SELECT * FROM symptom_tracker 
        WHERE id = $symptom_id AND patient_id = $patient_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Symptom not found';
    redirect('progress-dashboard.php');
}

$symptom = mysqli_fetch_assoc($result);
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.symptom-details-page {
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
}

.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 5px solid #f59e0b;
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1f2937;
}

.page-title i {
    color: #f59e0b;
    margin-right: 12px;
}

.btn-back {
    padding: 10px 20px;
    background: #f8f9fa;
    color: #4b5563;
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s;
}

.btn-back:hover {
    background: #e9ecef;
}

.details-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    overflow: hidden;
}

.symptom-header {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.symptom-icon {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.2);
    border-radius: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

.symptom-header h2 {
    margin: 0 0 5px 0;
    font-size: 1.8rem;
}

.severity-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 600;
}

.severity-badge.mild { background: #d1fae5; color: #065f46; }
.severity-badge.moderate { background: #fef3c7; color: #92400e; }
.severity-badge.severe { background: #fee2e2; color: #991b1b; }

.details-body {
    padding: 30px;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    margin-bottom: 25px;
}

.detail-item {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
}

.detail-item.full-width {
    grid-column: 1 / -1;
}

.detail-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #f59e0b;
    font-weight: 600;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.detail-value {
    color: #1f2937;
    font-size: 1rem;
    line-height: 1.5;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.btn-edit, .btn-delete {
    flex: 1;
    padding: 12px;
    border-radius: 10px;
    text-align: center;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-edit {
    background: #f59e0b;
    color: white;
}

.btn-delete {
    background: #ef4444;
    color: white;
}

.btn-edit:hover, .btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .symptom-header {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<div class="symptom-details-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-notes-medical"></i>
            Symptom Details
        </h1>
        <a href="progress-dashboard.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Details Card -->
    <div class="details-card">
        <div class="symptom-header">
            <div class="symptom-icon">
                <i class="fas fa-notes-medical"></i>
            </div>
            <div>
                <h2><?php echo $symptom['symptom_name']; ?></h2>
                <span class="severity-badge <?php echo $symptom['severity']; ?>">
                    <?php echo ucfirst($symptom['severity']); ?> Severity
                </span>
            </div>
        </div>

        <div class="details-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-calendar-alt"></i> Date Recorded
                    </div>
                    <div class="detail-value">
                        <?php echo date('l, F j, Y', strtotime($symptom['recorded_date'])); ?>
                    </div>
                </div>

                <?php if ($symptom['duration']): ?>
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-clock"></i> Duration
                    </div>
                    <div class="detail-value">
                        <?php echo $symptom['duration']; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($symptom['body_part']): ?>
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-arrows-alt"></i> Body Part
                    </div>
                    <div class="detail-value">
                        <?php echo $symptom['body_part']; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($symptom['triggers']): ?>
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-bolt"></i> Triggers
                    </div>
                    <div class="detail-value">
                        <?php echo $symptom['triggers']; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($symptom['relieved_by']): ?>
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-check-circle"></i> Relieved By
                    </div>
                    <div class="detail-value">
                        <?php echo $symptom['relieved_by']; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($symptom['notes']): ?>
                <div class="detail-item full-width">
                    <div class="detail-label">
                        <i class="fas fa-sticky-note"></i> Additional Notes
                    </div>
                    <div class="detail-value">
                        <?php echo nl2br($symptom['notes']); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="action-buttons">
                <a href="edit-symptom.php?id=<?php echo $symptom_id; ?>" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete-symptom.php?id=<?php echo $symptom_id; ?>" class="btn-delete" 
                   onclick="return confirm('Are you sure you want to delete this symptom record?')">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/patient-footer.php'; ?>