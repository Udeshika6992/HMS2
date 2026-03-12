<?php
$page_title = 'Log Symptom';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

$error = '';
$success = '';

// Get common symptoms for suggestions
$common_symptoms = [
    'Headache', 'Fever', 'Cough', 'Fatigue', 'Nausea', 
    'Dizziness', 'Shortness of breath', 'Chest pain', 
    'Back pain', 'Joint pain', 'Sore throat', 'Runny nose',
    'Muscle ache', 'Abdominal pain', 'Vomiting', 'Diarrhea',
    'Rash', 'Swelling', 'Anxiety', 'Depression'
];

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
        $sql = "INSERT INTO symptom_tracker 
                (patient_id, recorded_date, symptom_name, severity, duration, body_part, triggers, relieved_by, notes) 
                VALUES ($patient_id, '$recorded_date', '$symptom_name', '$severity', '$duration', 
                        '$body_part', '$triggers', '$relieved_by', '$notes')";
        
        if (mysqli_query($conn, $sql)) {
            // Check if severe symptom needs alert
            if ($severity == 'severe') {
                $alert_msg = "You logged a severe symptom: $symptom_name. Please consult your doctor if it persists.";
                mysqli_query($conn, "INSERT INTO health_alerts (patient_id, alert_type, alert_message, alert_severity) 
                                    VALUES ($patient_id, 'symptom', '$alert_msg', 'warning')");
            }
            
            $_SESSION['success'] = 'Symptom logged successfully';
            redirect('progress-dashboard.php');
        } else {
            $error = 'Failed to log symptom: ' . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.log-symptom-page {
    padding: 20px;
    max-width: 700px;
    margin: 0 auto;
}

.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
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

.form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    padding: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #4b5563;
}

.form-group label i {
    color: #f59e0b;
    margin-right: 5px;
    width: 20px;
}

.form-control, .form-select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s;
    font-size: 0.95rem;
}

.form-control:focus, .form-select:focus {
    border-color: #f59e0b;
    outline: none;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
}

textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

.severity-options {
    display: flex;
    gap: 15px;
    padding: 10px 0;
}

.severity-option {
    flex: 1;
    text-align: center;
}

.severity-option input[type="radio"] {
    display: none;
}

.severity-option label {
    display: block;
    padding: 12px;
    border-radius: 10px;
    border: 2px solid #e9ecef;
    cursor: pointer;
    transition: all 0.3s;
    font-weight: 500;
}

.severity-option input[type="radio"]:checked + label {
    border-color: #f59e0b;
    background: #fef3c7;
    color: #92400e;
}

.severity-option.mild input[type="radio"]:checked + label {
    background: #d1fae5;
    border-color: #10b981;
    color: #065f46;
}

.severity-option.moderate input[type="radio"]:checked + label {
    background: #fef3c7;
    border-color: #f59e0b;
    color: #92400e;
}

.severity-option.severe input[type="radio"]:checked + label {
    background: #fee2e2;
    border-color: #ef4444;
    color: #991b1b;
}

.symptom-suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
}

.symptom-tag {
    padding: 6px 15px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 30px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
}

.symptom-tag:hover {
    background: #f59e0b;
    color: white;
    border-color: #f59e0b;
}

.btn-submit {
    background: #f59e0b;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}

.btn-submit:hover {
    background: #d97706;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

.alert-success {
    background: #d1e7dd;
    color: #0f5132;
    border-left: 4px solid #198754;
}
</style>

<div class="log-symptom-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-notes-medical"></i>
            Log Symptom
        </h1>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" id="symptomForm">
            <div class="form-group">
                <label for="recorded_date"><i class="fas fa-calendar-alt"></i> Date</label>
                <input type="date" class="form-control" id="recorded_date" name="recorded_date" 
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label for="symptom_name"><i class="fas fa-notes-medical"></i> Symptom</label>
                <input type="text" class="form-control" id="symptom_name" name="symptom_name" 
                       placeholder="Enter symptom name" required>
                <div class="symptom-suggestions" id="symptomSuggestions">
                    <?php foreach ($common_symptoms as $symptom): ?>
                        <span class="symptom-tag" onclick="document.getElementById('symptom_name').value = '<?php echo $symptom; ?>'">
                            <?php echo $symptom; ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-exclamation-triangle"></i> Severity</label>
                <div class="severity-options">
                    <div class="severity-option mild">
                        <input type="radio" name="severity" value="mild" id="severity_mild" required>
                        <label for="severity_mild">Mild</label>
                    </div>
                    <div class="severity-option moderate">
                        <input type="radio" name="severity" value="moderate" id="severity_moderate">
                        <label for="severity_moderate">Moderate</label>
                    </div>
                    <div class="severity-option severe">
                        <input type="radio" name="severity" value="severe" id="severity_severe">
                        <label for="severity_severe">Severe</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="duration"><i class="fas fa-clock"></i> Duration</label>
                <input type="text" class="form-control" id="duration" name="duration" 
                       placeholder="e.g., 2 days, 3 hours, ongoing">
            </div>

            <div class="form-group">
                <label for="body_part"><i class="fas fa-arrows-alt"></i> Body Part</label>
                <input type="text" class="form-control" id="body_part" name="body_part" 
                       placeholder="e.g., head, chest, lower back">
            </div>

            <div class="form-group">
                <label for="triggers"><i class="fas fa-bolt"></i> Triggers</label>
                <input type="text" class="form-control" id="triggers" name="triggers" 
                       placeholder="What makes it worse?">
            </div>

            <div class="form-group">
                <label for="relieved_by"><i class="fas fa-check-circle"></i> Relieved By</label>
                <input type="text" class="form-control" id="relieved_by" name="relieved_by" 
                       placeholder="What makes it better?">
            </div>

            <div class="form-group">
                <label for="notes"><i class="fas fa-sticky-note"></i> Additional Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3" 
                          placeholder="Any additional information..."></textarea>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                Log Symptom
            </button>
        </form>
    </div>
</div>

<script>
// Auto-suggest symptom names
document.getElementById('symptom_name').addEventListener('input', function() {
    const value = this.value.toLowerCase();
    const suggestions = document.querySelectorAll('.symptom-tag');
    
    suggestions.forEach(tag => {
        if (tag.textContent.toLowerCase().includes(value) || value === '') {
            tag.style.display = 'inline-block';
        } else {
            tag.style.display = 'none';
        }
    });
});
</script>

<?php include '../includes/patient-footer.php'; ?>