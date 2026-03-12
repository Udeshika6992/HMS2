<?php
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$backup_dir = '../../backups/';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['backup_file'])) {
    $backup_file = sanitize($_POST['backup_file']);
    $filepath = $backup_dir . $backup_file;
    
    if (file_exists($filepath)) {
        if (unlink($filepath)) {
            logActivity($_SESSION['user_id'], "Deleted backup: $backup_file");
            $_SESSION['success'] = 'Backup deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete backup';
        }
    } else {
        $_SESSION['error'] = 'Backup file not found';
    }
}

redirect('restore.php');
?>