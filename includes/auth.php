<?php
require_once __DIR__ . '/../config.php';

// Login function
function login($user_id, $password, $role) {
    global $conn;
    
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $password = mysqli_real_escape_string($conn, $password);
    
    $role_mapping = array(1 => 'employee', 2 => 'admin', 3 => 'owner');
    $table = $role_mapping[$role] . 's';
    
    $query = "SELECT * FROM $table WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_login_id'] = $user['user_id'];
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $user['name'] ?? $user['username'] ?? '';
            return true;
        }
    }
    return false;
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Check user role
function check_role($required_role) {
    return isset($_SESSION['role']) && $_SESSION['role'] == $required_role;
}

// Protect page - redirect if not logged in
function protect_page($allowed_roles = array()) {
    if (!is_logged_in()) {
        header("Location: /payrol/index.php");
        exit;
    }
    
    if (!empty($allowed_roles) && !in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: /payrol/index.php");
        exit;
    }
}

// Logout function
function logout() {
    session_destroy();
    header("Location: /payrol/index.php");
    exit;
}

// Get employee details by ID
function get_employee_details($employee_id) {
    global $conn;
    $employee_id = mysqli_real_escape_string($conn, $employee_id);
    $query = "SELECT * FROM employees WHERE id = '$employee_id'";
    return mysqli_fetch_assoc(mysqli_query($conn, $query));
}

// Get payroll details
function get_payroll_details($payroll_id) {
    global $conn;
    $payroll_id = mysqli_real_escape_string($conn, $payroll_id);
    $query = "SELECT * FROM payroll WHERE id = '$payroll_id'";
    return mysqli_fetch_assoc(mysqli_query($conn, $query));
}

// Get payroll by employee
function get_employee_payroll($employee_id) {
    global $conn;
    $employee_id = mysqli_real_escape_string($conn, $employee_id);
    $query = "SELECT * FROM payroll WHERE employee_id = '$employee_id' ORDER BY created_date DESC LIMIT 1";
    return mysqli_fetch_assoc(mysqli_query($conn, $query));
}

// Get all employees
function get_all_employees() {
    global $conn;
    $status = isset($_GET['show_archived']) && $_GET['show_archived'] == '1' ? 'Archived' : 'Active';
    $query = "SELECT * FROM employees WHERE status = '$status' ORDER BY name ASC";
    return mysqli_query($conn, $query);
}

// Get deductions
function get_deductions($payroll_id) {
    global $conn;
    $payroll_id = mysqli_real_escape_string($conn, $payroll_id);
    $query = "SELECT * FROM deductions WHERE payroll_id = '$payroll_id'";
    return mysqli_query($conn, $query);
}
?>
