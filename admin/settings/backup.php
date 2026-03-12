<?php
$page_title = 'Database Backup';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$backup_dir = '../../backups/';
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0777, true);
}

// Get list of backups
$backups = glob($backup_dir . '*.sql');
usort($backups, function($a, $b) {
    return filemtime($b) - filemtime($a);
});

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create_backup'])) {
        // Create new backup
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $backup_dir . $filename;
        
        // Get all tables
        $tables = [];
        $tables_result = mysqli_query($conn, "SHOW TABLES");
        while ($row = mysqli_fetch_array($tables_result)) {
            $tables[] = $row[0];
        }
        
        $output = "-- Database Backup\n";
        $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $output .= "-- Database: hospital_db\n\n";
        
        foreach ($tables as $table) {
            // Get create table syntax
            $create = mysqli_query($conn, "SHOW CREATE TABLE $table");
            $create_row = mysqli_fetch_assoc($create);
            $output .= "\n\n" . $create_row['Create Table'] . ";\n\n";
            
            // Get table data
            $result = mysqli_query($conn, "SELECT * FROM $table");
            while ($row = mysqli_fetch_assoc($result)) {
                $output .= "INSERT INTO $table VALUES(";
                $values = [];
                foreach ($row as $value) {
                    $values[] = "'" . mysqli_real_escape_string($conn, $value) . "'";
                }
                $output .= implode(', ', $values);
                $output .= ");\n";
            }
        }
        
        if (file_put_contents($filepath, $output)) {
            logActivity($_SESSION['user_id'], "Created database backup: $filename");
            $_SESSION['success'] = 'Backup created successfully';
        } else {
            $_SESSION['error'] = 'Failed to create backup';
        }
        redirect('backup.php');
    }
    
    if (isset($_POST['delete_backup'])) {
        $backup_file = sanitize($_POST['backup_file']);
        $filepath = $backup_dir . $backup_file;
        
        if (file_exists($filepath) && unlink($filepath)) {
            logActivity($_SESSION['user_id'], "Deleted backup: $backup_file");
            $_SESSION['success'] = 'Backup deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete backup';
        }
        redirect('backup.php');
    }
}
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
                <h1 class="h2">Database Backup</h1>
                <a href="../dashboard.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Create New Backup</h5>
                        </div>
                        <div class="card-body text-center">
                            <i class="fas fa-database fa-4x text-primary mb-3"></i>
                            <p>Create a complete backup of your database including all tables and data.</p>
                            <form method="POST">
                                <button type="submit" name="create_backup" class="btn btn-primary">
                                    <i class="fas fa-download"></i> Create Backup Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>Available Backups</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($backups)): ?>
                                <p class="text-muted text-center">No backups available</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Filename</th>
                                                <th>Size</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($backups as $backup): 
                                                $filename = basename($backup);
                                                $size = filesize($backup);
                                                $date = date('Y-m-d H:i:s', filemtime($backup));
                                            ?>
                                                <tr>
                                                    <td><?php echo $filename; ?></td>
                                                    <td><?php echo round($size / 1024, 2); ?> KB</td>
                                                    <td><?php echo $date; ?></td>
                                                    <td>
                                                        <a href="../../backups/<?php echo $filename; ?>" class="btn btn-sm btn-success" download>
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="backup_file" value="<?php echo $filename; ?>">
                                                            <button type="submit" name="delete_backup" class="btn btn-sm btn-danger" 
                                                                    onclick="return confirm('Are you sure you want to delete this backup?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5>Backup Information</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6>Backup Tips:</h6>
                        <ul class="mb-0">
                            <li>Create regular backups to prevent data loss</li>
                            <li>Store backups in a safe location</li>
                            <li>Test your backups periodically</li>
                            <li>Keep at least the last 5 backups</li>
                            <li>Backup files are stored in the /backups directory</li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>