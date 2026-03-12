<?php
$page_title = 'Restore Database';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$backup_dir = '../../backups/';
$error = '';
$success = '';

// Create backups directory if it doesn't exist
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0777, true);
}

// Handle restore request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['restore'])) {
    $backup_file = sanitize($_POST['backup_file']);
    $confirm = isset($_POST['confirm']) ? true : false;
    
    if (!$confirm) {
        $error = 'Please confirm that you want to restore the database';
    } elseif (empty($backup_file)) {
        $error = 'Please select a backup file';
    } else {
        $filepath = $backup_dir . $backup_file;
        
        if (!file_exists($filepath)) {
            $error = 'Backup file not found';
        } else {
            // Read SQL file
            $sql = file_get_contents($filepath);
            
            // Remove comments and split into individual queries
            $sql = preg_replace('/--.*\n/', '', $sql);
            $sql = preg_replace('/#.*\n/', '', $sql);
            $queries = explode(';', $sql);
            
            // Start transaction
            mysqli_begin_transaction($conn);
            
            $success_count = 0;
            $error_count = 0;
            $errors = [];
            
            // Disable foreign key checks temporarily
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");
            
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query)) {
                    if (mysqli_query($conn, $query)) {
                        $success_count++;
                    } else {
                        $error_count++;
                        $errors[] = mysqli_error($conn);
                    }
                }
            }
            
            // Re-enable foreign key checks
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
            
            if ($error_count == 0) {
                mysqli_commit($conn);
                logActivity($_SESSION['user_id'], "Restored database from backup: $backup_file");
                $_SESSION['success'] = "Database restored successfully! $success_count queries executed.";
            } else {
                mysqli_rollback($conn);
                $error = "Restore failed. $error_count errors occurred.";
                // Log first few errors
                if (!empty($errors)) {
                    $error .= " First error: " . $errors[0];
                }
            }
            redirect('restore.php');
        }
    }
}

// Handle file upload for restore
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_restore'])) {
    if (isset($_FILES['sql_file']) && $_FILES['sql_file']['error'] == 0) {
        $allowed = ['sql'];
        $filename = $_FILES['sql_file']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $error = 'Only SQL files are allowed';
        } elseif ($_FILES['sql_file']['size'] > 100 * 1024 * 1024) { // 100MB max
            $error = 'File size must be less than 100MB';
        } else {
            $new_filename = 'uploaded_' . date('Y-m-d_H-i-s') . '.sql';
            $upload_path = $backup_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['sql_file']['tmp_name'], $upload_path)) {
                logActivity($_SESSION['user_id'], "Uploaded backup file: $new_filename");
                $_SESSION['success'] = 'Backup file uploaded successfully';
                redirect('restore.php');
            } else {
                $error = 'Failed to upload file';
            }
        }
    } else {
        $error = 'Please select a file to upload';
    }
}

// Get list of backups
$backups = glob($backup_dir . '*.sql');
usort($backups, function($a, $b) {
    return filemtime($b) - filemtime($a);
});

// Get database info for preview
$db_size = 0;
$tables = [];
$tables_result = mysqli_query($conn, "SHOW TABLE STATUS");
while ($row = mysqli_fetch_assoc($tables_result)) {
    $tables[] = $row['Name'];
    $db_size += $row['Data_length'] + $row['Index_length'];
}
$db_size_mb = round($db_size / 1024 / 1024, 2);
$table_count = count($tables);
?>
<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<!-- Custom CSS -->
<style>
:root {
    --primary: #4361ee;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --dark: #1f2937;
}

.restore-container {
    padding: 20px;
}

/* Header */
.restore-header {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-title h1 {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--dark);
}

.header-title h1 i {
    color: var(--primary);
    margin-right: 10px;
}

.header-title p {
    margin: 5px 0 0;
    color: #6b7280;
    font-size: 0.95rem;
}

/* Alert Boxes */
.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid var(--danger);
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border-left: 4px solid var(--success);
}

.alert-warning {
    background: #ffedd5;
    color: #92400e;
    border-left: 4px solid var(--warning);
}

.alert i {
    font-size: 1.2rem;
}

/* Database Info Card */
.db-info-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    overflow: hidden;
}

.db-info-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
}

.db-info-header h5 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 500;
}

.db-info-header h5 i {
    margin-right: 8px;
}

.db-info-body {
    padding: 20px;
}

.db-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 20px;
}

.stat-item {
    text-align: center;
    padding: 15px;
    background: #f8fafc;
    border-radius: 10px;
}

.stat-item .label {
    color: #6b7280;
    font-size: 0.85rem;
    margin-bottom: 8px;
}

.stat-item .value {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--dark);
}

.stat-item .value small {
    font-size: 0.9rem;
    color: #6b7280;
}

.table-list {
    background: #f8fafc;
    border-radius: 8px;
    padding: 15px;
}

.table-list h6 {
    margin: 0 0 10px 0;
    color: var(--dark);
    font-size: 0.95rem;
}

.table-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.table-tag {
    background: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    color: var(--dark);
    border: 1px solid #e5e7eb;
}

/* Upload Card */
.upload-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.upload-card .card-header {
    padding: 15px 20px;
    border-bottom: 1px solid #e5e7eb;
}

.upload-card .card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark);
}

.upload-card .card-header h5 i {
    margin-right: 8px;
    color: var(--primary);
}

.upload-card .card-body {
    padding: 20px;
}

.upload-area {
    border: 2px dashed #d1d5db;
    border-radius: 10px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s;
    cursor: pointer;
}

.upload-area:hover {
    border-color: var(--primary);
    background: #f0f9ff;
}

.upload-area i {
    font-size: 2.5rem;
    color: #9ca3af;
    margin-bottom: 10px;
}

.upload-area h6 {
    color: var(--dark);
    margin-bottom: 5px;
}

.upload-area small {
    color: #6b7280;
}

.file-info {
    margin-top: 15px;
    padding: 10px;
    background: #f8fafc;
    border-radius: 8px;
    display: none;
}

.file-info.show {
    display: block;
}

/* Backups Table */
.backups-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    overflow: hidden;
}

.backups-card .card-header {
    padding: 15px 20px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.backups-card .card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark);
}

.backups-card .card-header h5 i {
    margin-right: 8px;
    color: var(--primary);
}

.backups-table {
    width: 100%;
}

.backups-table th {
    background: #f8fafc;
    padding: 12px 20px;
    text-align: left;
    font-size: 0.85rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.backups-table td {
    padding: 15px 20px;
    border-bottom: 1px solid #e5e7eb;
    vertical-align: middle;
}

.backups-table tr:last-child td {
    border-bottom: none;
}

.backup-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.backup-icon {
    width: 40px;
    height: 40px;
    background: #f0f9ff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
}

.backup-details h6 {
    margin: 0;
    font-size: 0.95rem;
    color: var(--dark);
}

.backup-details small {
    color: #6b7280;
    font-size: 0.8rem;
}

.backup-meta {
    display: flex;
    gap: 15px;
    color: #6b7280;
    font-size: 0.85rem;
}

.backup-meta i {
    margin-right: 4px;
    color: var(--primary);
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-restore {
    background: var(--warning);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-restore:hover {
    background: #d97706;
    transform: translateY(-2px);
}

.btn-download {
    background: var(--primary);
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-download:hover {
    background: var(--dark);
}

.btn-delete {
    background: var(--danger);
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-delete:hover {
    background: #b91c1c;
}

/* Modal */
.modal-content {
    border-radius: 12px;
    border: none;
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px 12px 0 0;
    padding: 15px 20px;
}

.modal-header .btn-close {
    filter: brightness(0) invert(1);
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 15px 20px;
    border-top: 1px solid #e5e7eb;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px;
}

.empty-state i {
    font-size: 3rem;
    color: #d1d5db;
    margin-bottom: 15px;
}

.empty-state h6 {
    color: var(--dark);
    margin-bottom: 5px;
}

.empty-state p {
    color: #6b7280;
    font-size: 0.9rem;
    margin-bottom: 15px;
}

/* Responsive */
@media (max-width: 768px) {
    .db-stats {
        grid-template-columns: 1fr;
    }
    
    .backups-table td {
        display: block;
        text-align: right;
    }
    
    .backups-table td:before {
        content: attr(data-label);
        float: left;
        font-weight: 600;
    }
    
    .action-buttons {
        justify-content: flex-end;
    }
}
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include '../../includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-0">
            <div class="restore-container">
                <!-- Header -->
                <div class="restore-header">
                    <div class="header-title">
                        <h1>
                            <i class="fas fa-undo-alt"></i>
                            Restore Database
                        </h1>
                        <p>Restore your database from backup files</p>
                    </div>
                    <div>
                        <a href="backup.php" class="btn btn-outline-primary me-2">
                            <i class="fas fa-database"></i> Back to Backup
                        </a>
                        <a href="../dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </div>
                </div>
                
                <!-- Alerts -->
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Warning:</strong> Restoring will overwrite your current database. 
                        This action cannot be undone. Please ensure you have a recent backup.
                    </div>
                </div>
                
                <!-- Database Info -->
                <div class="db-info-card">
                    <div class="db-info-header">
                        <h5>
                            <i class="fas fa-database"></i>
                            Current Database Information
                        </h5>
                    </div>
                    <div class="db-info-body">
                        <div class="db-stats">
                            <div class="stat-item">
                                <div class="label">Database Size</div>
                                <div class="value"><?php echo $db_size_mb; ?> <small>MB</small></div>
                            </div>
                            <div class="stat-item">
                                <div class="label">Total Tables</div>
                                <div class="value"><?php echo $table_count; ?></div>
                            </div>
                            <div class="stat-item">
                                <div class="label">Backups Available</div>
                                <div class="value"><?php echo count($backups); ?></div>
                            </div>
                        </div>
                        
                        <div class="table-list">
                            <h6><i class="fas fa-table me-2"></i>Tables in Database:</h6>
                            <div class="table-tags">
                                <?php foreach ($tables as $table): ?>
                                    <span class="table-tag"><?php echo $table; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Upload Backup -->
                <div class="upload-card">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-cloud-upload-alt"></i>
                            Upload Backup File
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" id="uploadForm">
                            <div class="upload-area" onclick="document.getElementById('sql_file').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <h6>Click to upload or drag and drop</h6>
                                <small>SQL files only (Max 100MB)</small>
                                <input type="file" id="sql_file" name="sql_file" accept=".sql" style="display: none;" onchange="showFileInfo(this)">
                            </div>
                            <div class="file-info" id="fileInfo">
                                <i class="fas fa-file-code me-2"></i>
                                <span id="fileName"></span>
                                <small class="text-muted ms-2" id="fileSize"></small>
                            </div>
                            <button type="submit" name="upload_restore" class="btn btn-primary mt-3" id="uploadBtn" disabled>
                                <i class="fas fa-upload"></i> Upload File
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Available Backups -->
                <div class="backups-card">
                    <div class="card-header">
                        <h5>
                            <i class="fas fa-history"></i>
                            Available Backups
                        </h5>
                        <span class="badge bg-primary"><?php echo count($backups); ?> files</span>
                    </div>
                    
                    <?php if (empty($backups)): ?>
                        <div class="empty-state">
                            <i class="fas fa-database"></i>
                            <h6>No Backups Found</h6>
                            <p>Create your first backup to see it here</p>
                            <a href="backup.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Backup
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="backups-table">
                                <thead>
                                    <tr>
                                        <th>Backup File</th>
                                        <th>Size</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($backups as $backup): 
                                        $filename = basename($backup);
                                        $size = filesize($backup);
                                        $size_mb = round($size / 1024 / 1024, 2);
                                        $date = date('Y-m-d H:i:s', filemtime($backup));
                                        $date_ago = timeAgo($backup);
                                    ?>
                                        <tr>
                                            <td>
                                                <div class="backup-info">
                                                    <div class="backup-icon">
                                                        <i class="fas fa-file-code"></i>
                                                    </div>
                                                    <div class="backup-details">
                                                        <h6><?php echo $filename; ?></h6>
                                                        <small>MySQL Dump</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Size"><?php echo $size_mb; ?> MB</td>
                                            <td data-label="Created">
                                                <div class="backup-meta">
                                                    <span><i class="far fa-calendar"></i> <?php echo date('d M Y', strtotime($date)); ?></span>
                                                    <span><i class="far fa-clock"></i> <?php echo date('H:i', strtotime($date)); ?></span>
                                                </div>
                                                <small class="text-muted"><?php echo $date_ago; ?></small>
                                            </td>
                                            <td data-label="Actions">
                                                <div class="action-buttons">
                                                    <!-- Restore Button with Modal -->
                                                    <button type="button" class="btn-restore" data-bs-toggle="modal" data-bs-target="#restoreModal<?php echo md5($filename); ?>">
                                                        <i class="fas fa-undo"></i> Restore
                                                    </button>
                                                    
                                                    <!-- Download Button -->
                                                    <a href="../../backups/<?php echo $filename; ?>" class="btn-download" download>
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    
                                                    <!-- Delete Form -->
                                                    <form method="POST" action="delete-backup.php" style="display: inline;" onsubmit="return confirm('Delete this backup?')">
                                                        <input type="hidden" name="backup_file" value="<?php echo $filename; ?>">
                                                        <button type="submit" class="btn-delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                                
                                                <!-- Restore Confirmation Modal -->
                                                <div class="modal fade" id="restoreModal<?php echo md5($filename); ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">
                                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                                    Confirm Restore
                                                                </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p><strong>Warning:</strong> You are about to restore the database from:</p>
                                                                <div class="alert alert-warning">
                                                                    <i class="fas fa-file-code me-2"></i>
                                                                    <?php echo $filename; ?>
                                                                </div>
                                                                <p>This will:</p>
                                                                <ul>
                                                                    <li>Overwrite all current data</li>
                                                                    <li>Replace all tables</li>
                                                                    <li>Remove any recent changes</li>
                                                                </ul>
                                                                <div class="form-check mt-3">
                                                                    <input class="form-check-input" type="checkbox" id="confirm<?php echo md5($filename); ?>" required>
                                                                    <label class="form-check-label" for="confirm<?php echo md5($filename); ?>">
                                                                        I understand that this action cannot be undone
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <form method="POST" style="display: inline;">
                                                                    <input type="hidden" name="backup_file" value="<?php echo $filename; ?>">
                                                                    <input type="hidden" name="confirm" value="1">
                                                                    <button type="submit" name="restore" class="btn btn-danger" id="restoreBtn<?php echo md5($filename); ?>" disabled>
                                                                        <i class="fas fa-undo"></i> Restore Database
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// File upload preview
function showFileInfo(input) {
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const uploadBtn = document.getElementById('uploadBtn');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        fileName.textContent = file.name;
        const size = (file.size / 1024 / 1024).toFixed(2);
        fileSize.textContent = `(${size} MB)`;
        fileInfo.classList.add('show');
        uploadBtn.disabled = false;
    } else {
        fileInfo.classList.remove('show');
        uploadBtn.disabled = true;
    }
}

// Enable restore button only when checkbox is checked
<?php foreach ($backups as $backup): 
    $filename = basename($backup);
?>
document.getElementById('confirm<?php echo md5($filename); ?>')?.addEventListener('change', function() {
    document.getElementById('restoreBtn<?php echo md5($filename); ?>').disabled = !this.checked;
});
<?php endforeach; ?>

// Drag and drop functionality
const uploadArea = document.querySelector('.upload-area');
const fileInput = document.getElementById('sql_file');

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#4361ee';
    uploadArea.style.background = '#f0f9ff';
});

uploadArea.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#d1d5db';
    uploadArea.style.background = 'white';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#d1d5db';
    uploadArea.style.background = 'white';
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        fileInput.files = files;
        showFileInfo(fileInput);
    }
});
</script>

<?php include '../../includes/footer.php'; ?>