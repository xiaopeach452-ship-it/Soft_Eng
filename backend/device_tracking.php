<?php
require_once __DIR__ . '/../config.php';

/**
 * Generate unique device ID based on user agent and IP
 */
function get_device_id() {
    $device_info = $_SERVER['HTTP_USER_AGENT'] . '|' . $_SERVER['REMOTE_ADDR'];
    return md5($device_info);
}

/**
 * Track login attempt
 */
function track_login_attempt($employee_id, $status = 'Failed') {
    global $conn;
    
    $device_id = get_device_id();
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    $employee_id = mysqli_real_escape_string($conn, $employee_id);
    $device_id = mysqli_real_escape_string($conn, $device_id);
    $ip_address = mysqli_real_escape_string($conn, $ip_address);
    
    // Check if device exists
    $check_query = "SELECT * FROM login_attempts WHERE employee_id = '$employee_id' AND device_id = '$device_id'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $existing = mysqli_fetch_assoc($check_result);
        
        if ($status == 'Success') {
            // Reset failed attempts on successful login
            $update_query = "UPDATE login_attempts SET attempt_status = 'Success', failed_count = 0, is_locked = FALSE, locked_until = NULL, last_attempt = NOW() 
                           WHERE employee_id = '$employee_id' AND device_id = '$device_id'";
            mysqli_query($conn, $update_query);
        } else {
            // Increment failed attempts
            $new_failed_count = $existing['failed_count'] + 1;
            $is_locked = ($new_failed_count >= 5) ? 1 : 0;
            $locked_until = $is_locked ? date('Y-m-d H:i:s', strtotime('+30 minutes')) : NULL;
            
            $update_query = "UPDATE login_attempts SET attempt_status = 'Failed', failed_count = '$new_failed_count', is_locked = '$is_locked', locked_until = " . ($locked_until ? "'$locked_until'" : "NULL") . ", last_attempt = NOW() 
                           WHERE employee_id = '$employee_id' AND device_id = '$device_id'";
            mysqli_query($conn, $update_query);
            
            // Alert user about failed attempts on other devices
            if ($new_failed_count >= 3) {
                // Log security alert
                error_log("Multiple failed login attempts for employee ID: $employee_id on device: $device_id from IP: $ip_address");
            }
        }
    } else {
        // Create new device record
        $insert_query = "INSERT INTO login_attempts (employee_id, device_id, ip_address, attempt_status, failed_count, last_attempt) 
                        VALUES ('$employee_id', '$device_id', '$ip_address', '$status', " . ($status == 'Failed' ? '1' : '0') . ", NOW())";
        mysqli_query($conn, $insert_query);
    }
}

/**
 * Check if device/account is locked
 */
function is_device_locked($employee_id) {
    global $conn;
    
    $device_id = get_device_id();
    $device_id = mysqli_real_escape_string($conn, $device_id);
    $employee_id = mysqli_real_escape_string($conn, $employee_id);
    
    $query = "SELECT is_locked, locked_until FROM login_attempts WHERE employee_id = '$employee_id' AND device_id = '$device_id'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $attempt = mysqli_fetch_assoc($result);
        
        if ($attempt['is_locked'] == 1) {
            if ($attempt['locked_until'] && strtotime($attempt['locked_until']) > time()) {
                return true; // Still locked
            } else {
                // Unlock device
                $update_query = "UPDATE login_attempts SET is_locked = 0, locked_until = NULL WHERE employee_id = '$employee_id' AND device_id = '$device_id'";
                mysqli_query($conn, $update_query);
                return false;
            }
        }
    }
    
    return false;
}

/**
 * Get login attempts for an employee across all devices
 */
function get_login_attempts($employee_id) {
    global $conn;
    
    $employee_id = mysqli_real_escape_string($conn, $employee_id);
    $query = "SELECT * FROM login_attempts WHERE employee_id = '$employee_id' ORDER BY last_attempt DESC";
    
    return mysqli_query($conn, $query);
}

/**
 * Alert user about login activity
 */
function alert_suspicious_activity($employee_id) {
    global $conn;
    
    $employee = get_employee_details($employee_id);
    
    if ($employee && $employee['email']) {
        $subject = "Security Alert: Unusual Login Activity on Your Account";
        $body = "
        <h3>Security Alert</h3>
        <p>We detected multiple failed login attempts on your account from a new device.</p>
        <p>If this was not you, please change your password immediately and contact the administrator.</p>
        <p><a href='http://localhost/payrol/employee/dashboard.php'>Go to Dashboard</a></p>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: payroll@eldorados.com" . "\r\n";
        
        mail($employee['email'], $subject, $body, $headers);
    }
}
?>
