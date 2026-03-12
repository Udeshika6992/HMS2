<?php
// Check for patients with abnormal readings
$doctor_id = $_SESSION['user_id'];
$alert_sql = "SELECT DISTINCT u.id, u.full_name, 
                     p.recorded_date, p.blood_pressure_systolic,
                     ha.alert_message, ha.alert_severity
              FROM users u
              JOIN appointments a ON u.id = a.patient_id
              JOIN patient_progress p ON u.id = p.patient_id
              JOIN health_alerts ha ON u.id = ha.patient_id
              WHERE a.doctor_id = $doctor_id
              AND ha.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
              AND ha.is_dismissed = 0
              ORDER BY ha.created_at DESC";
$alert_result = mysqli_query($conn, $alert_sql);
?>