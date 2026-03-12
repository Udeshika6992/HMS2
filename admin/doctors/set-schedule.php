<?php
$page_title = 'Set Doctor Schedule';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctor = getDoctorDetails($user_id);

if (!$doctor) {
    $_SESSION['error'] = 'Doctor not found';
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $available_days = isset($_POST['available_days']) ? implode(',', $_POST['available_days']) : '';
    $available_time_start = sanitize($_POST['available_time_start']);
    $available_time_end = sanitize($_POST['available_time_end']);
    
    $sql = "UPDATE doctors SET available_days = '$available_days', 
             available_time_start = '$available_time_start', 
             available_time_end = '$available_time_end' 
             WHERE user_id = $user_id";
    
    if (mysqli_query($conn, $sql)) {
        logActivity($_SESSION['user_id'], "Updated schedule for doctor: " . $doctor['full_name']);
        $_SESSION['success'] = 'Schedule updated successfully';
        redirect('index.php');
    } else {
        $error = 'Failed to update schedule: ' . mysqli_error($conn);
    }
}

// Get current schedule
$current_days = $doctor['available_days'] ? explode(',', $doctor['available_days']) : [];
$days_of_week = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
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
                <h1 class="h2">Set Schedule: <?php echo $doctor['full_name']; ?></h1>
                <a href="index.php" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Available Days</label>
                                    <div class="row">
                                        <?php foreach($days_of_week as $day): ?>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="available_days[]" 
                                                           value="<?php echo $day; ?>" id="day_<?php echo $day; ?>"
                                                           <?php echo in_array($day, $current_days) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="day_<?php echo $day; ?>">
                                                        <?php 
                                                        $full_days = ['Mon'=>'Monday', 'Tue'=>'Tuesday', 'Wed'=>'Wednesday', 
                                                                      'Thu'=>'Thursday', 'Fri'=>'Friday', 'Sat'=>'Saturday', 'Sun'=>'Sunday'];
                                                        echo $full_days[$day];
                                                        ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Start Time</label>
                                        <input type="time" class="form-control" name="available_time_start" 
                                               value="<?php echo $doctor['available_time_start'] ?? '09:00:00'; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">End Time</label>
                                        <input type="time" class="form-control" name="available_time_end" 
                                               value="<?php echo $doctor['available_time_end'] ?? '17:00:00'; ?>">
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Schedule
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>