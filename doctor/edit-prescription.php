<?php
$page_title = 'Edit Prescription';
require_once '../functions.php';

// Check if user is doctor
if (!isDoctor()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$doctor_id = $_SESSION['user_id'];
$prescription_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get prescription details
$sql = "SELECT p.*, u.full_name as patient_name, u.id as patient_id
        FROM prescriptions p
        JOIN users u ON p.patient_id = u.id
        WHERE p.id = $prescription_id AND p.doctor_id = $doctor_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Prescription not found';
    redirect('my-patients.php');
}

$prescription = mysqli_fetch_assoc($result);

// Get prescription items
$items_sql = "SELECT * FROM prescription_items WHERE prescription_id = $prescription_id ORDER BY id ASC";
$items_result = mysqli_query($conn, $items_sql);
$items = [];
while ($row = mysqli_fetch_assoc($items_result)) {
    $items[] = $row;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prescribed_date = sanitize($_POST['prescribed_date']);
    $diagnosis = sanitize($_POST['diagnosis']);
    $notes = sanitize($_POST['notes']);
    $valid_until = !empty($_POST['valid_until']) ? sanitize($_POST['valid_until']) : 'NULL';
    
    $medicine_names = $_POST['medicine_name'];
    $dosages = $_POST['dosage'];
    $frequencies = $_POST['frequency'];
    $durations = $_POST['duration'];
    $instructions = $_POST['instructions'];
    $item_ids = isset($_POST['item_id']) ? $_POST['item_id'] : [];
    
    if (empty($prescribed_date)) {
        $error = 'Please select a date';
    } elseif (empty($medicine_names) || empty($medicine_names[0])) {
        $error = 'Please add at least one medicine';
    } else {
        mysqli_begin_transaction($conn);
        
        try {
            // Update prescription
            $sql = "UPDATE prescriptions SET 
                    prescribed_date = '$prescribed_date',
                    diagnosis = '$diagnosis',
                    notes = '$notes',
                    valid_until = " . ($valid_until != 'NULL' ? "'$valid_until'" : "NULL") . "
                    WHERE id = $prescription_id";
            
            if (!mysqli_query($conn, $sql)) {
                throw new Exception('Failed to update prescription');
            }
            
            // Delete existing items that were removed
            $existing_ids = [];
            foreach ($item_ids as $id) {
                if (!empty($id)) {
                    $existing_ids[] = (int)$id;
                }
            }
            
            if (!empty($existing_ids)) {
                $delete_sql = "DELETE FROM prescription_items WHERE prescription_id = $prescription_id AND id NOT IN (" . implode(',', $existing_ids) . ")";
            } else {
                $delete_sql = "DELETE FROM prescription_items WHERE prescription_id = $prescription_id";
            }
            mysqli_query($conn, $delete_sql);
            
            // Update or insert items
            for ($i = 0; $i < count($medicine_names); $i++) {
                if (empty($medicine_names[$i])) continue;
                
                $medicine_name = sanitize($medicine_names[$i]);
                $dosage = sanitize($dosages[$i]);
                $frequency = sanitize($frequencies[$i]);
                $duration = sanitize($durations[$i]);
                $instruction = sanitize($instructions[$i]);
                $item_id = isset($item_ids[$i]) ? (int)$item_ids[$i] : 0;
                
                if ($item_id > 0) {
                    // Update existing item
                    $item_sql = "UPDATE prescription_items SET 
                                medicine_name = '$medicine_name',
                                dosage = '$dosage',
                                frequency = '$frequency',
                                duration = '$duration',
                                instructions = '$instruction'
                                WHERE id = $item_id AND prescription_id = $prescription_id";
                } else {
                    // Insert new item
                    $item_sql = "INSERT INTO prescription_items (prescription_id, medicine_name, dosage, frequency, duration, instructions) 
                                VALUES ($prescription_id, '$medicine_name', '$dosage', '$frequency', '$duration', '$instruction')";
                }
                
                if (!mysqli_query($conn, $item_sql)) {
                    throw new Exception('Failed to save medicine item');
                }
            }
            
            mysqli_commit($conn);
            
            logActivity($doctor_id, "Updated prescription #$prescription_id for patient: " . $prescription['patient_name']);
            
            $_SESSION['success'] = 'Prescription updated successfully';
            redirect('view-prescription.php?id=' . $prescription_id);
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    }
}
?>
<?php include '../includes/doctor-header.php'; ?>

<div class="edit-prescription-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-edit"></i>
            Edit Prescription
        </h1>
        <div class="header-actions">
            <a href="view-prescription.php?id=<?php echo $prescription_id; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Prescription
            </a>
        </div>
    </div>

    <!-- Patient Info Bar -->
    <div class="patient-info-bar">
        <div class="patient-avatar">
            <?php echo strtoupper(substr($prescription['patient_name'], 0, 1)); ?>
        </div>
        <div class="patient-details">
            <h3><?php echo $prescription['patient_name']; ?></h3>
            <p>Prescription #<?php echo str_pad($prescription_id, 6, '0', STR_PAD_LEFT); ?></p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="prescription-form" id="prescriptionForm">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="prescribed_date" class="required">Prescription Date</label>
                        <input type="date" class="form-control" id="prescribed_date" name="prescribed_date" 
                               value="<?php echo $prescription['prescribed_date']; ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="valid_until">Valid Until</label>
                        <input type="date" class="form-control" id="valid_until" name="valid_until" 
                               value="<?php echo $prescription['valid_until']; ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="diagnosis">Diagnosis</label>
                <textarea class="form-control" id="diagnosis" name="diagnosis" rows="2"><?php echo htmlspecialchars($prescription['diagnosis']); ?></textarea>
            </div>

            <div class="section-title">
                <h6><i class="fas fa-pills"></i> Prescribed Medicines</h6>
                <button type="button" class="btn-add-item" onclick="addMedicineRow()">
                    <i class="fas fa-plus"></i> Add Medicine
                </button>
            </div>

            <div id="medicines-container">
                <?php foreach ($items as $index => $item): ?>
                    <div class="medicine-row" id="medicine-row-<?php echo $index; ?>">
                        <input type="hidden" name="item_id[]" value="<?php echo $item['id']; ?>">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="medicine_name[]" 
                                       value="<?php echo htmlspecialchars($item['medicine_name']); ?>" 
                                       placeholder="Medicine Name *" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control" name="dosage[]" 
                                       value="<?php echo htmlspecialchars($item['dosage']); ?>" 
                                       placeholder="Dosage">
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control" name="frequency[]" 
                                       value="<?php echo htmlspecialchars($item['frequency']); ?>" 
                                       placeholder="Frequency">
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control" name="duration[]" 
                                       value="<?php echo htmlspecialchars($item['duration']); ?>" 
                                       placeholder="Duration">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn-remove-row" onclick="removeMedicineRow(<?php echo $index; ?>)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <input type="text" class="form-control" name="instructions[]" 
                                       value="<?php echo htmlspecialchars($item['instructions']); ?>" 
                                       placeholder="Special instructions">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="form-group mt-3">
                <label for="notes">Additional Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($prescription['notes']); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Prescription
                </button>
                <a href="view-prescription.php?id=<?php echo $prescription_id; ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.edit-prescription-page {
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

/* Patient Info Bar */
.patient-info-bar {
    background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    color: white;
}

.patient-avatar {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    font-weight: bold;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 30px;
}

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 20px 0 15px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #e9ecef;
}

.section-title h6 {
    margin: 0;
    color: #0d6efd;
    font-weight: 600;
}

.btn-add-item {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-add-item:hover {
    background: #0b5ed7;
}

.medicine-row {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 15px;
    position: relative;
}

.btn-remove-row {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #dc3545;
    color: white;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-remove-row:hover {
    background: #bb2d3b;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #495057;
}

.form-group label.required::after {
    content: ' *';
    color: #dc3545;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 0 3px rgba(13,110,253,0.1);
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.btn-primary {
    background: #0d6efd;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    text-decoration: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.alert-danger {
    background: #f8d7da;
    color: #842029;
    border-left: 4px solid #dc3545;
}
</style>

<script>
let rowCount = <?php echo count($items); ?>;

function addMedicineRow() {
    const container = document.getElementById('medicines-container');
    const newRow = document.createElement('div');
    newRow.className = 'medicine-row';
    newRow.id = `medicine-row-${rowCount}`;
    newRow.innerHTML = `
        <input type="hidden" name="item_id[]" value="0">
        <div class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="medicine_name[]" placeholder="Medicine Name *" required>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="dosage[]" placeholder="Dosage">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="frequency[]" placeholder="Frequency">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="duration[]" placeholder="Duration">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn-remove-row" onclick="removeMedicineRow(${rowCount})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-12">
                <input type="text" class="form-control" name="instructions[]" placeholder="Special instructions">
            </div>
        </div>
    `;
    
    container.appendChild(newRow);
    rowCount++;
}

function removeMedicineRow(rowId) {
    if (confirm('Remove this medicine from prescription?')) {
        const row = document.getElementById(`medicine-row-${rowId}`);
        if (row) {
            row.remove();
        }
    }
}
</script>

<?php include '../includes/doctor-footer.php'; ?>