<?php
require_once '../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['employee_id'])) {
    global $conn;
    $employee_id = intval($_POST['employee_id']);
    $query = "UPDATE employees SET status = 'Archived' WHERE id = $employee_id";
    mysqli_query($conn, $query);
}
header('Location: employees.php');
exit;