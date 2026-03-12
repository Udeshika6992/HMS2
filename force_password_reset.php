<?php
// FORCE PASSWORD RESET - Use this to fix all login issues
// Access: http://localhost/HMS2/force_password_reset.php
// DELETE THIS FILE AFTER USE!

require_once 'config.php';

// Connect to database
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Utility</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #007bff; color: white; }
        tr:hover { background: #f5f5f5; }
        .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .btn-danger { background: #dc3545; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
<div class='container'>";

echo "<h1>🔐 Emergency Password Reset Utility</h1>";

// Show current users before reset
$sql = "SELECT id, username, email, full_name, role FROM users";
$result = mysqli_query($conn, $sql);

echo "<h2>Current Users in Database:</h2>";
echo "<table>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Name</th><th>Role</th></tr>";

if ($result && mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['full_name'] . "</td>";
        echo "<td><strong>" . $row['role'] . "</strong></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No users found in database!</td></tr>";
}
echo "</table>";

// Check if reset is requested
if (isset($_GET['reset'])) {
    $reset_type = $_GET['reset'];
    
    echo "<div class='success'>";
    echo "<h3>✅ Password Reset Results:</h3>";
    
    if ($reset_type == 'all' || $reset_type == 'admin') {
        // Admin password: admin123
        $admin_password = 'admin123';
        $admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = '$admin_hash' WHERE role = 'admin'";
        if (mysqli_query($conn, $sql)) {
            $affected = mysqli_affected_rows($conn);
            echo "<p>✓ Admin password set to: <strong>$admin_password</strong> (Affected rows: $affected)</p>";
        } else {
            echo "<p>❌ Admin update failed: " . mysqli_error($conn) . "</p>";
        }
    }
    
    if ($reset_type == 'all' || $reset_type == 'doctor') {
        // Doctor password: doctor123
        $doctor_password = 'doctor123';
        $doctor_hash = password_hash($doctor_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = '$doctor_hash' WHERE role = 'doctor'";
        if (mysqli_query($conn, $sql)) {
            $affected = mysqli_affected_rows($conn);
            echo "<p>✓ All doctors password set to: <strong>$doctor_password</strong> (Affected rows: $affected)</p>";
        } else {
            echo "<p>❌ Doctors update failed: " . mysqli_error($conn) . "</p>";
        }
    }
    
    if ($reset_type == 'all' || $reset_type == 'patient') {
        // Patient password: patient123
        $patient_password = 'patient123';
        $patient_hash = password_hash($patient_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = '$patient_hash' WHERE role = 'patient'";
        if (mysqli_query($conn, $sql)) {
            $affected = mysqli_affected_rows($conn);
            echo "<p>✓ All patients password set to: <strong>$patient_password</strong> (Affected rows: $affected)</p>";
        } else {
            echo "<p>❌ Patients update failed: " . mysqli_error($conn) . "</p>";
        }
    }
    
    if ($reset_type == 'specific' && isset($_GET['user_id'])) {
        $user_id = (int)$_GET['user_id'];
        $new_password = $_GET['new_pass'] ?? 'password123';
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE users SET password = '$hash' WHERE id = $user_id";
        if (mysqli_query($conn, $sql)) {
            echo "<p>✓ User ID $user_id password set to: <strong>$new_password</strong></p>";
        } else {
            echo "<p>❌ Update failed: " . mysqli_error($conn) . "</p>";
        }
    }
    
    echo "</div>";
}

// Test password verification
echo "<h2>🔍 Test Password Verification:</h2>";

$test_users = [
    ['role' => 'admin', 'username' => 'admin', 'test_pass' => 'admin123'],
    ['role' => 'doctor', 'username' => 'dr_kumara', 'test_pass' => 'doctor123'],
    ['role' => 'patient', 'username' => 'saman_p', 'test_pass' => 'patient123']
];

echo "<table>";
echo "<tr><th>Role</th><th>Username</th><th>Test Password</th><th>Verification Result</th></tr>";

foreach ($test_users as $test) {
    $sql = "SELECT * FROM users WHERE username = '" . $test['username'] . "'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && $row = mysqli_fetch_assoc($result)) {
        $verify = password_verify($test['test_pass'], $row['password']);
        $result_text = $verify ? "✅ VERIFIED - Login will work!" : "❌ FAILED - Wrong password";
        $color = $verify ? "green" : "red";
        
        echo "<tr>";
        echo "<td><strong>" . $test['role'] . "</strong></td>";
        echo "<td>" . $test['username'] . "</td>";
        echo "<td><code>" . $test['test_pass'] . "</code></td>";
        echo "<td style='color: $color; font-weight: bold;'>" . $result_text . "</td>";
        echo "</tr>";
    }
}
echo "</table>";

// Action buttons
echo "<div style='margin: 30px 0;'>";
echo "<h2>🔄 Reset Options:</h2>";
echo "<a href='?reset=all' class='btn' style='background: #28a745;' onclick='return confirm(\"Reset ALL users passwords?\")'>🔁 Reset ALL Users (Recommended)</a> ";
echo "<a href='?reset=admin' class='btn' style='background: #007bff;' onclick='return confirm(\"Reset admin password?\")'>👤 Reset Admin Only</a> ";
echo "<a href='?reset=doctor' class='btn' style='background: #17a2b8;' onclick='return confirm(\"Reset all doctors passwords?\")'>👨‍⚕️ Reset Doctors Only</a> ";
echo "<a href='?reset=patient' class='btn' style='background: #ffc107; color: black;' onclick='return confirm(\"Reset all patients passwords?\")'>🧑 Reset Patients Only</a> ";
echo "</div>";

// Individual user reset
echo "<div style='margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 5px;'>";
echo "<h3>🎯 Reset Specific User:</h3>";
echo "<form method='get'>";
echo "<input type='hidden' name='reset' value='specific'>";
echo "<div style='margin: 10px 0;'>";
echo "<label>User ID: </label>";
echo "<input type='number' name='user_id' required style='padding: 5px;'> ";
echo "<label>New Password: </label>";
echo "<input type='text' name='new_pass' value='password123' style='padding: 5px;'> ";
echo "<button type='submit' class='btn' style='background: #6c757d;'>Reset Specific User</button>";
echo "</div>";
echo "</form>";
echo "</div>";

// Login credentials
echo "<h2>📋 Login Credentials (After Reset):</h2>";
echo "<table>";
echo "<tr><th>Role</th><th>Username</th><th>Email</th><th>Password</th></tr>";
echo "<tr><td>Admin</td><td>admin</td><td>admin@hospital.lk</td><td><code>admin123</code></td></tr>";
echo "<tr><td>Doctor</td><td>dr_kumara</td><td>dr.kumara@hospital.lk</td><td><code>doctor123</code></td></tr>";
echo "<tr><td>Doctor</td><td>dr_perera</td><td>dr.perera@hospital.lk</td><td><code>doctor123</code></td></tr>";
echo "<tr><td>Doctor</td><td>dr_fernando</td><td>dr.fernando@hospital.lk</td><td><code>doctor123</code></td></tr>";
echo "<tr><td>Patient</td><td>saman_p</td><td>saman.p@gmail.com</td><td><code>patient123</code></td></tr>";
echo "<tr><td>Patient</td><td>nimali_f</td><td>nimali.f@yahoo.com</td><td><code>patient123</code></td></tr>";
echo "</table>";

echo "<div class='warning'>";
echo "<strong>⚠️ IMPORTANT:</strong> Delete this file (<code>force_password_reset.php</code>) immediately after use!";
echo "</div>";

echo "</div></body></html>";

mysqli_close($conn);
?>