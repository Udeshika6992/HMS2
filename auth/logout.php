<?php
require_once '../functions.php';

// Log activity if user is logged in
if (isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], 'User logged out');
}

// Destroy session
session_destroy();

// Redirect to login page
redirect('login.php');
?>