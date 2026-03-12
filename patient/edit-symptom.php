<?php
$page_title = 'Edit Symptom';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];
$symptom_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get symptom details
$sql = "SELECT * FROM symptom_tracker WHERE id = $symptom_id AND patient_id = $patient_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Symptom not found';
    redirect('progress-dashboard.php');
}

$symptom = mysqli_fetch_assoc($result);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $recorded_date = sanitize($_POST['recorded_date']);
    $symptom_name = sanitize($_POST['symptom_name']);
    $severity = sanitize($_POST['severity']);
    $duration = sanitize($_POST['duration']);
    $body_part = sanitize($_POST['body_part']);
    $triggers = sanitize($_POST['triggers']);
    $relieved_by = sanitize($_POST['relieved_by']);
    $notes = sanitize($_POST['notes']);
    
    if (empty($symptom_name) || empty($severity)) {
        $error = 'Please enter symptom name and severity';
    } else {
        $sql = "UPDATE symptom_tracker SET 
                recorded_date = '$recorded_date',
                symptom_name = '$symptom_name',
                severity = '$severity',
                duration = '$duration',
                body_part = '$body_part',
                triggers = '$triggers',
                relieved_by = '$relieved_by',
                notes = '$notes'
                WHERE id = $symptom_id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = 'Symptom updated successfully';
            redirect("symptom-details.php?id=$symptom_id");
        } else {
            $error = 'Failed to update symptom: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/patient-header.php'; ?>

<style>
/* Add your CSS here - similar to log-symptom.php */
</style>

<div class="log-symptom-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-edit"></i>
            Edit Symptom
        </h1>
        <a href="symptom-details.php?id=<?php echo $symptom_id; ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="recorded_date"><i class="fas fa-calendar-alt"></i> Date</label>
                <input type="date" class="form-control" id="recorded_date" name="recorded_date" 
                       value="<?php echo $symptom['recorded_date']; ?>" required>
            </div>

            <div class="form-group">
                <label for="symptom_name"><i class="fas fa-notes-medical"></i> Symptom Name</label>
                <input type="text" class="form-control" id="symptom_name" name="symptom_name" 
                       value="<?php echo $symptom['symptom_name']; ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-exclamation-triangle"></i> Severity</label>
                <div class="severity-options">
                    <div class="severity-option mild">
                        <input type="radio" name="severity" value="mild" id="severity_mild" 
                               <?php echo $symptom['severity'] == 'mild' ? 'checked' : ''; ?> required>
                        <label for="severity_mild">Mild</label>
                    </div>
                    <div class="severity-option moderate">
                        <input type="radio" name="severity" value="moderate" id="severity_moderate"
                               <?php echo $symptom['severity'] == 'moderate' ? 'checked' : ''; ?>>
                        <label for="severity_moderate">Moderate</label>
                    </div>
                    <div class="severity-option severe">
                        <input type="radio" name="severity" value="severe" id="severity_severe"
                               <?php echo $symptom['severity'] == 'severe' ? 'checked' : ''; ?>>
                        <label for="severity_severe">Severe</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="duration"><i class="fas fa-clock"></i> Duration</label>
                <input type="text" class="form-control" id="duration" name="duration" 
                       value="<?php echo $symptom['duration']; ?>">
            </div>

            <div class="form-group">
                <label for="body_part"><i class="fas fa-arrows-alt"></i> Body Part</label>
                <input type="text" class="form-control" id="body_part" name="body_part" 
                       value="<?php echo $symptom['body_part']; ?>">
            </div>

            <div class="form-group">
                <label for="triggers"><i class="fas fa-bolt"></i> Triggers</label>
                <input type="text" class="form-control" id="triggers" name="triggers" 
                       value="<?php echo $symptom['triggers']; ?>">
            </div>

            <div class="form-group">
                <label for="relieved_by"><i class="fas fa-check-circle"></i> Relieved By</label>
                <input type="text" class="form-control" id="relieved_by" name="relieved_by" 
                       value="<?php echo $symptom['relieved_by']; ?>">
            </div>

            <div class="form-group">
                <label for="notes"><i class="fas fa-sticky-note"></i> Additional Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo $symptom['notes']; ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Symptom
                </button>
                <a href="symptom-details.php?id=<?php echo $symptom_id; ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/patient-footer.php'; ?>