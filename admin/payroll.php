<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;

// Get all employees
$employees_query = "SELECT id, user_id, name, email, position, department, 0 AS rate_per_day FROM employees WHERE status = 'Active' ORDER BY name ASC";
$employees_result = mysqli_query($conn, $employees_query);
$employees = array();

if ($employees_result) {
    while ($row = mysqli_fetch_assoc($employees_result)) {
        $employees[] = $row;
    }
}

// Get selected employee data if requested
$selected_employee = null;
$payroll_summary = null;
$deductions = [
    'Pag-ibig' => 0,
    'SSS' => 0,
    'PhilHealth' => 0,
    'Late' => 0,
    'Advance Payment' => 0
];
$period = $_GET['period'] ?? date('Y-m');
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['employee_id'])) {
    $emp_id = mysqli_real_escape_string($conn, $_GET['employee_id']);
    $emp_query = "SELECT * FROM employees WHERE id = '$emp_id'";
    $emp_result = mysqli_query($conn, $emp_query);
    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
        $selected_employee = mysqli_fetch_assoc($emp_result);
        // Fetch attendance for the period
        $attendance_query = "SELECT * FROM attendance WHERE employee_id = '$emp_id' AND DATE_FORMAT(date, '%Y-%m') = '$period' ORDER BY date ASC";
        $attendance_result = mysqli_query($conn, $attendance_query);
        $total_hours = 0;
        $work_days = 0;
        $attendance_rows = [];
        while ($row = mysqli_fetch_assoc($attendance_result)) {
            if ($row['time_in'] && $row['time_out']) {
                $in = strtotime($row['date'] . ' ' . $row['time_in']);
                $out = strtotime($row['date'] . ' ' . $row['time_out']);
                $hours = ($out - $in) / 3600; // decimal hours
                $hours = max(0, $hours - 1); // minus 1hr break
                $total_hours += $hours;
                $work_days++;
                $attendance_rows[] = [
                    'date' => $row['date'],
                    'time_in' => $row['time_in'],
                    'time_out' => $row['time_out'],
                    'hours' => $hours
                ];
            }
        }
        $rate_per_day = $selected_employee['rate_per_day'] ?? 0;
        $hourly_rate = $rate_per_day / 8;
        $minute_rate = $hourly_rate / 60;
        $gross_pay = $total_hours * $hourly_rate;
        // Deductions from GET (simulate DB for now)
        foreach ($deductions as $key => $val) {
            if (isset($_GET[str_replace(' ', '_', strtolower($key))])) {
                $deductions[$key] = floatval($_GET[str_replace(' ', '_', strtolower($key))]);
            }
        }
        $total_deductions = array_sum($deductions);
        $net_pay = $gross_pay - $total_deductions;
        $payroll_summary = compact('attendance_rows','work_days','total_hours','rate_per_day','hourly_rate','minute_rate','gross_pay','deductions','total_deductions','net_pay');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Management - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-logo">
                <img src="../img/eldo.jpg" alt="El Dorados Pizza Logo" style="max-width: 100%; height: auto;">
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="add_employee.php">Add Employee</a></li>
                    <li><a href="payroll.php" class="active">Payroll</a></li>
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="history.php">History</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="scheduling.php">Scheduling</a></li>
                    
                    <li><a href="Award.php">Awards</a></li>
                    
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Payroll Management</h1>
            </div>

            <div class="card">
                <h2>D-PAYROLL (Distribute Payroll)</h2>
                <form method="get" style="margin-bottom: 20px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Payroll Period</label>
                            <input type="month" name="period" id="period" value="<?php echo htmlspecialchars($period); ?>">
                        </div>
                        <div class="form-group">
                            <label>Employee</label>
                            <select id="employeeSelect" name="employee_id" onchange="this.form.submit()">
                                <option value="">Select Employee</option>
                                <?php foreach ($employees as $emp): ?>
                                    <option value="<?php echo $emp['id']; ?>" <?php echo ($selected_employee && $selected_employee['id'] == $emp['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($emp['name']) . ' (' . htmlspecialchars($emp['position']) . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if ($selected_employee): ?>
                        <div class="form-group">
                            <label>Deduction Inputs</label>
                            <div style="display: flex; flex-direction: column; gap: 5px;">
                                <?php foreach ($deductions as $key => $val): ?>
                                    <label style="font-size: 13px; color: #666;"> <?php echo $key; ?>: <input type="number" step="0.01" name="<?php echo str_replace(' ', '_', strtolower($key)); ?>" value="<?php echo $val; ?>" style="width: 100px;"> </label>
                                <?php endforeach; ?>
                                <button type="submit" class="btn" style="margin-top: 8px;">Recalculate</button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </form>
                <!-- All Employees Table -->
                <div style="margin-top: 30px;">
                    <h3 style="color: #333; margin-bottom: 15px;">📋 All Active Employees</h3>
                    <div class="table-container">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f0f0f0; border-bottom: 2px solid #ddd;">
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Name</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Position</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Department</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Email</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($employees) > 0): ?>
                                    <?php foreach ($employees as $emp): ?>
                                        <tr style="border-bottom: 1px solid #ddd; transition: background 0.2s;">
                                            <td style="padding: 12px;"> <?php echo htmlspecialchars($emp['name']); ?> </td>
                                            <td style="padding: 12px;"> <?php echo htmlspecialchars($emp['position']); ?> </td>
                                            <td style="padding: 12px;"> <?php echo htmlspecialchars($emp['department']); ?> </td>
                                            <td style="padding: 12px;"> <?php echo htmlspecialchars($emp['email']); ?> </td>
                                            <td style="padding: 12px;">
                                                <a class="btn" href="?employee_id=<?php echo $emp['id']; ?>&period=<?php echo htmlspecialchars($period); ?>">💼 Select</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="padding: 20px; text-align: center; color: #999;">No active employees found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Payroll Summary Table -->
                <?php if ($payroll_summary): ?>
                <div style="margin-top: 30px; background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 4px solid #667eea;">
                    <h3 style="color: #333; margin-bottom: 15px;">Payroll Summary for <?php echo htmlspecialchars($selected_employee['name']); ?> (<?php echo htmlspecialchars($period); ?>)</h3>
                    <table style="width: 100%; margin-bottom: 20px;">
                        <tr><td>Work Days</td><td><?php echo $payroll_summary['work_days']; ?></td></tr>
                        <tr><td>Total Hours (minus break)</td><td><?php echo number_format($payroll_summary['total_hours'], 2); ?></td></tr>
                        <tr><td>Rate per Day</td><td>₱<?php echo number_format($payroll_summary['rate_per_day'], 2); ?></td></tr>
                        <tr><td>Hourly Rate</td><td>₱<?php echo number_format($payroll_summary['hourly_rate'], 2); ?></td></tr>
                        <tr><td>Minute Rate</td><td>₱<?php echo number_format($payroll_summary['minute_rate'], 2); ?></td></tr>
                        <tr><td>Gross Pay</td><td style="color: #28a745; font-weight: bold;">₱<?php echo number_format($payroll_summary['gross_pay'], 2); ?></td></tr>
                        <tr><td>Total Deductions</td><td style="color: #dc3545; font-weight: bold;">-₱<?php echo number_format($payroll_summary['total_deductions'], 2); ?></td></tr>
                        <tr><td>Net Pay</td><td style="color: #001a4d; font-weight: bold; font-size: 18px;">₱<?php echo number_format($payroll_summary['net_pay'], 2); ?></td></tr>
                    </table>
                    <h4>Attendance Details</h4>
                    <table style="width: 100%;">
                        <thead><tr><th>Date</th><th>Time In</th><th>Time Out</th><th>Hours Worked</th></tr></thead>
                        <tbody>
                        <?php foreach ($payroll_summary['attendance_rows'] as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['date']); ?></td>
                                <td><?php echo htmlspecialchars($row['time_in']); ?></td>
                                <td><?php echo htmlspecialchars($row['time_out']); ?></td>
                                <td><?php echo number_format($row['hours'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
