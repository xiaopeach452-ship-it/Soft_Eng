<?php
/**
 * Add Sample Payroll Data for Employee
 * Creates payroll records so employees can see their payroll info on dashboard
 */

require_once 'config.php';

echo "<h2>Adding Sample Payroll Data</h2>";
echo "<hr>";

// Get the employee ID (should be auto-incremented numeric ID, not 'EMP001')
$emp_query = "SELECT id FROM employees WHERE user_id = 'emp001' LIMIT 1";
$emp_result = mysqli_query($conn, $emp_query);
$emp_row = mysqli_fetch_assoc($emp_result);

if (!$emp_row) {
    echo "<p style='color:red;'>✗ Employee emp001 not found</p>";
    exit;
}

$employee_id = $emp_row['id'];
echo "<p>Found employee ID: <strong>$employee_id</strong></p>";

// Create sample payroll record
$payroll_data = array(
    'employee_id' => $employee_id,
    'payroll_period' => 'January 2026',
    'work_days' => 22,
    'total_hours' => 176,
    'hourly_rate' => 250,
    'gross_pay' => 44000,
    'created_date' => date('Y-m-d H:i:s')
);

// Insert payroll record
$columns = implode(', ', array_keys($payroll_data));
$values = implode(', ', array_map(function($val) use ($conn) {
    return "'" . mysqli_real_escape_string($conn, $val) . "'";
}, array_values($payroll_data)));

$payroll_query = "INSERT INTO payroll ($columns) VALUES ($values)";

if (mysqli_query($conn, $payroll_query)) {
    $payroll_id = mysqli_insert_id($conn);
    echo "<p style='color:green;'>✓ Payroll record created (ID: $payroll_id)</p>";
    
    // Add sample deductions
    $deductions = array(
        array('type' => 'SSS', 'amount' => 1275),
        array('type' => 'PhilHealth', 'amount' => 900),
        array('type' => 'PagIbig', 'amount' => 100),
        array('type' => 'Withholding Tax', 'amount' => 2000)
    );
    
    echo "<h3>Adding Deductions:</h3>";
    foreach ($deductions as $deduction) {
        $ded_query = "INSERT INTO deductions (payroll_id, type, amount) VALUES ('$payroll_id', '{$deduction['type']}', {$deduction['amount']})";
        if (mysqli_query($conn, $ded_query)) {
            echo "<p style='color:green;'>✓ {$deduction['type']}: ₱" . number_format($deduction['amount'], 2) . "</p>";
        }
    }
    
    // Calculate net pay
    $total_deductions = array_sum(array_column($deductions, 'amount'));
    $net_pay = $payroll_data['gross_pay'] - $total_deductions;
    
    echo "<hr>";
    echo "<h3>Payroll Summary:</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><td>Gross Pay</td><td>₱" . number_format($payroll_data['gross_pay'], 2) . "</td></tr>";
    echo "<tr><td>Total Deductions</td><td>-₱" . number_format($total_deductions, 2) . "</td></tr>";
    echo "<tr><td><strong>Net Pay</strong></td><td><strong>₱" . number_format($net_pay, 2) . "</strong></td></tr>";
    echo "</table>";
    
    echo "<hr>";
    echo "<h3 style='color:green;'>✓ Payroll data added successfully!</h3>";
    echo "<p>Employee emp001 can now see payroll information on their dashboard.</p>";
    echo "<p><a href='employee/dashboard.php' style='color:#0066cc;'>Go to Employee Dashboard</a></p>";
    
} else {
    echo "<p style='color:red;'>✗ Failed to create payroll: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial; margin: 40px; background: #f5f5f5; }
        h2, h3 { color: #333; }
        table { background: #fff; border-collapse: collapse; margin: 15px 0; }
        td { padding: 10px; }
        a { color: #0066cc; text-decoration: none; padding: 10px 20px; background: #fff; border-radius: 5px; display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>
</body>
</html>
