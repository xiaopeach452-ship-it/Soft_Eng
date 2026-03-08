<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_EMPLOYEE));

global $conn;
$employee_id = $_SESSION['user_id'];
$date = date('Y-m-d');
$time_out = date('H:i:s');

// Update time out for today's attendance for employee
$update = mysqli_query($conn, "UPDATE attendance SET time_out = '$time_out' WHERE employee_id = '$employee_id' AND date = '$date' AND time_out IS NULL");

// Update time out for admin
$admin_query = "SELECT id FROM admins";
$admin_result = mysqli_query($conn, $admin_query);
while ($admin_row = mysqli_fetch_assoc($admin_result)) {
    $admin_id = $admin_row['id'];
    mysqli_query($conn, "UPDATE attendance SET time_out = '$time_out' WHERE employee_id = '$admin_id' AND date = '$date' AND time_out IS NULL");
}

// Update time out for owner
$owner_query = "SELECT id FROM owners";
$owner_result = mysqli_query($conn, $owner_query);
while ($owner_row = mysqli_fetch_assoc($owner_result)) {
    $owner_id = $owner_row['id'];
    mysqli_query($conn, "UPDATE attendance SET time_out = '$time_out' WHERE employee_id = '$owner_id' AND date = '$date' AND time_out IS NULL");
}

logout();
?>
