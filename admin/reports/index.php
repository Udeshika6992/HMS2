<?php
$page_title = 'Reports Dashboard';
require_once '../../functions.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../../login.php');
}

// Get summary statistics
$today = date('Y-m-d');
$first_day_month = date('Y-m-01');
$last_day_month = date('Y-m-t');

// Today's stats
$today_sql = "SELECT 
                COUNT(*) as total_appointments,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending
              FROM appointments WHERE appointment_date = '$today'";
$today_result = mysqli_query($conn, $today_sql);
$today_stats = mysqli_fetch_assoc($today_result);

// Monthly stats
$month_sql = "SELECT 
                COUNT(*) as total_appointments,
                COUNT(DISTINCT patient_id) as unique_patients,
                COUNT(DISTINCT doctor_id) as active_doctors
              FROM appointments WHERE appointment_date BETWEEN '$first_day_month' AND '$last_day_month'";
$month_result = mysqli_query($conn, $month_sql);
$month_stats = mysqli_fetch_assoc($month_result);

// New patients this month
$new_patients_sql = "SELECT COUNT(*) as count FROM users 
                     WHERE role = 'patient' AND created_at BETWEEN '$first_day_month' AND '$last_day_month'";
$new_patients_result = mysqli_query($conn, $new_patients_sql);
$new_patients = mysqli_fetch_assoc($new_patients_result);

// Revenue stats (if you have payment system)
// $revenue_sql = "SELECT SUM(amount) as total FROM payments WHERE payment_date BETWEEN '$first_day_month' AND '$last_day_month'";
// $revenue_result = mysqli_query($conn, $revenue_sql);
// $revenue = mysqli_fetch_assoc($revenue_result);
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
                <h1 class="h2">Reports Dashboard</h1>
            </div>
            
            <!-- Quick Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Today's Appointments</h6>
                            <h3><?php echo $today_stats['total_appointments'] ?? 0; ?></h3>
                            <small>Completed: <?php echo $today_stats['completed'] ?? 0; ?> | Pending: <?php echo $today_stats['pending'] ?? 0; ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>This Month</h6>
                            <h3><?php echo $month_stats['total_appointments'] ?? 0; ?></h3>
                            <small>Total Appointments</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Unique Patients</h6>
                            <h3><?php echo $month_stats['unique_patients'] ?? 0; ?></h3>
                            <small>This Month</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6>New Patients</h6>
                            <h3><?php echo $new_patients['count'] ?? 0; ?></h3>
                            <small>This Month</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Report Types -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-check fa-4x text-primary mb-3"></i>
                            <h5>Appointment Reports</h5>
                            <p>Generate detailed appointment reports by date, doctor, or status</p>
                            <a href="appointments.php" class="btn btn-primary">
                                <i class="fas fa-chart-line"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-4x text-success mb-3"></i>
                            <h5>Patient Reports</h5>
                            <p>View patient statistics, demographics, and visit history</p>
                            <a href="patients.php" class="btn btn-success">
                                <i class="fas fa-chart-line"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-user-md fa-4x text-info mb-3"></i>
                            <h5>Doctor Reports</h5>
                            <p>Analyze doctor performance, appointments, and ratings</p>
                            <a href="doctors.php" class="btn btn-info">
                                <i class="fas fa-chart-line"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-building fa-4x text-warning mb-3"></i>
                            <h5>Department Reports</h5>
                            <p>Department-wise statistics and performance analysis</p>
                            <a href="departments.php" class="btn btn-warning">
                                <i class="fas fa-chart-line"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-alt fa-4x text-secondary mb-3"></i>
                            <h5>Monthly Reports</h5>
                            <p>Comprehensive monthly reports with all statistics</p>
                            <a href="monthly.php" class="btn btn-secondary">
                                <i class="fas fa-chart-line"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar fa-4x text-danger mb-3"></i>
                            <h5>Yearly Reports</h5>
                            <p>Annual reports with year-over-year comparisons</p>
                            <a href="yearly.php" class="btn btn-danger">
                                <i class="fas fa-chart-line"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Report Form -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5>Quick Report Generator</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="export-pdf.php" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Report Type</label>
                            <select class="form-select" name="type" required>
                                <option value="">Select Type</option>
                                <option value="appointments">Appointments</option>
                                <option value="patients">Patients</option>
                                <option value="doctors">Doctors</option>
                                <option value="departments">Departments</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">From Date</label>
                            <input type="date" class="form-control" name="from_date" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">To Date</label>
                            <input type="date" class="form-control" name="to_date" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Format</label>
                            <select class="form-select" name="format">
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                                <option value="csv">CSV</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-download"></i> Generate Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>