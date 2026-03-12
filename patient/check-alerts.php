<?php
// This file is meant to be called by cron job or included in other pages
require_once '../functions.php';

function checkAllPatientAlerts() {
    global $conn;
    
    // Get all active patients
    $patients_sql = "SELECT id FROM users WHERE role = 'patient' AND is_active = 1";
    $patients_result = mysqli_query($conn, $patients_sql);
    
    while ($patient = mysqli_fetch_assoc($patients_result)) {
        checkPatientAlerts($patient['id'], $conn);
    }
}

function checkPatientAlerts($patient_id, $conn) {
    // Get latest readings
    $sql = "SELECT * FROM patient_progress 
            WHERE patient_id = $patient_id 
            ORDER BY recorded_date DESC LIMIT 3";
    $result = mysqli_query($conn, $sql);
    
    $readings = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $readings[] = $row;
    }
    
    if (empty($readings)) return;
    
    $latest = $readings[0];
    $today = date('Y-m-d');
    
    // Check for high blood pressure
    if ($latest['blood_pressure_systolic'] > 140) {
        $alert_msg = "Your blood pressure is high ({$latest['blood_pressure_systolic']}/{$latest['blood_pressure_diastolic']}). Please monitor and consult your doctor.";
        createAlert($patient_id, 'bp_high', $alert_msg, 'warning', $conn);
    }
    
    // Check for low blood pressure
    if ($latest['blood_pressure_systolic'] < 90) {
        $alert_msg = "Your blood pressure is low ({$latest['blood_pressure_systolic']}/{$latest['blood_pressure_diastolic']}). Please monitor and consult your doctor.";
        createAlert($patient_id, 'bp_low', $alert_msg, 'warning', $conn);
    }
    
    // Check for high heart rate
    if ($latest['heart_rate'] > 120) {
        $alert_msg = "Your heart rate is high ({$latest['heart_rate']} bpm). Please rest and monitor.";
        createAlert($patient_id, 'hr_high', $alert_msg, 'warning', $conn);
    }
    
    // Check for low heart rate
    if ($latest['heart_rate'] < 50 && $latest['heart_rate'] > 0) {
        $alert_msg = "Your heart rate is low ({$latest['heart_rate']} bpm). Please consult your doctor.";
        createAlert($patient_id, 'hr_low', $alert_msg, 'info', $conn);
    }
    
    // Check for rapid weight change
    if (count($readings) >= 2) {
        $weight_change = $readings[0]['weight'] - $readings[1]['weight'];
        if (abs($weight_change) > 2) {
            $trend = $weight_change > 0 ? 'gained' : 'lost';
            $alert_msg = "You've $trend " . abs($weight_change) . " kg since your last reading.";
            createAlert($patient_id, 'weight_' . ($weight_change > 0 ? 'gain' : 'loss'), $alert_msg, 'info', $conn);
        }
    }
    
    // Check for missed medications
    $med_sql = "SELECT COUNT(*) as missed FROM medication_tracker 
                WHERE patient_id = $patient_id 
                AND recorded_date = '$today' 
                AND taken = 0";
    $med_result = mysqli_query($conn, $med_sql);
    $med = mysqli_fetch_assoc($med_result);
    
    if ($med['missed'] > 0) {
        $alert_msg = "You have {$med['missed']} missed medication(s) today. Please take them as scheduled.";
        createAlert($patient_id, 'medication_missed', $alert_msg, 'info', $conn);
    }
    
    // Check for trending patterns
    if (count($readings) >= 3) {
        $bp_trend = true;
        for ($i = 0; $i < 2; $i++) {
            if ($readings[$i]['blood_pressure_systolic'] <= $readings[$i+1]['blood_pressure_systolic']) {
                $bp_trend = false;
                break;
            }
        }
        
        if ($bp_trend && $readings[0]['blood_pressure_systolic'] > 130) {
            $alert_msg = "Your blood pressure has been consistently rising. Consider consulting your doctor.";
            createAlert($patient_id, 'trend', $alert_msg, 'info', $conn);
        }
    }
}

function createAlert($patient_id, $type, $message, $severity, $conn) {
    // Check if similar alert was already sent in the last 24 hours
    $check_sql = "SELECT id FROM health_alerts 
                  WHERE patient_id = $patient_id 
                  AND alert_type = '$type' 
                  AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) == 0) {
        $sql = "INSERT INTO health_alerts (patient_id, alert_type, alert_message, alert_severity) 
                VALUES ($patient_id, '$type', '$message', '$severity')";
        mysqli_query($conn, $sql);
    }
}

// Run the checks
checkAllPatientAlerts();

echo "Alert checks completed at " . date('Y-m-d H:i:s');
?>