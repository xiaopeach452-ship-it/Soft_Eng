<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_EMPLOYEE));

$employee_id = $_SESSION['user_id'];
$employee = get_employee_details($employee_id);
$period = $_GET['period'] ?? date('Y-m');

// Fetch attendance for the period
$attendance_query = "SELECT * FROM attendance WHERE employee_id = '$employee_id' AND DATE_FORMAT(date, '%Y-%m') = '$period' ORDER BY date ASC";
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
$rate_per_day = $employee['rate_per_day'] ?? 0;
$hourly_rate = $rate_per_day / 8;
$minute_rate = $hourly_rate / 60;
$gross_pay = $total_hours * $hourly_rate;
// Simulate deductions (should be fetched from DB in real app)
$deductions = [
    'Pag-ibig' => 0,
    'SSS' => 0,
    'PhilHealth' => 0,
    'Late' => 0,
    'Advance Payment' => 0
];
$total_deductions = array_sum($deductions);
$net_pay = $gross_pay - $total_deductions;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Payroll - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🍕 El' Dorados Pizza</h2>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="payroll.php" class="active">My Payroll</a></li>
                    <li><a href="details.php">My Details</a></li>
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="scheduling.php">My Schedule</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div>
                    <h1>My Payroll Details</h1>
                </div>
                <div class="user-info">
                    <p><strong><?php echo htmlspecialchars($_SESSION['name'] ?? 'Employee'); ?></strong></p>
                </div>
            </div>
            <div class="card">
                <form method="get" style="margin-bottom: 20px;">
                    <label>Payroll Period: <input type="month" name="period" value="<?php echo htmlspecialchars($period); ?>" onchange="this.form.submit()"></label>
                </form>
                <div class="payroll-details">
                    <div class="payroll-section">
                        <h3>📋 Payroll Summary</h3>
                        <div class="payroll-item"><label>Employee Name:</label><value><?php echo htmlspecialchars($employee['name'] ?? 'N/A'); ?></value></div>
                        <div class="payroll-item"><label>Employee ID:</label><value><?php echo htmlspecialchars($employee['id'] ?? 'N/A'); ?></value></div>
                        <div class="payroll-item"><label>Position:</label><value><?php echo htmlspecialchars($employee['position'] ?? 'N/A'); ?></value></div>
                        <div class="payroll-item"><label>Department:</label><value><?php echo htmlspecialchars($employee['department'] ?? 'N/A'); ?></value></div>
                    </div>
                    <div class="payroll-section">
                        <h3>💰 Earnings</h3>
                        <div class="payroll-item"><label>Work Days:</label><value><?php echo $work_days; ?></value></div>
                        <div class="payroll-item"><label>Total Hours (minus break):</label><value><?php echo number_format($total_hours, 2); ?></value></div>
                        <div class="payroll-item"><label>Rate per Day:</label><value>₱<?php echo number_format($rate_per_day, 2); ?></value></div>
                        <div class="payroll-item"><label>Hourly Rate:</label><value>₱<?php echo number_format($hourly_rate, 2); ?></value></div>
                        <div class="payroll-item"><label>Minute Rate:</label><value>₱<?php echo number_format($minute_rate, 2); ?></value></div>
                        <div class="payroll-item"><label>Gross Pay:</label><value style="color: #28a745; font-weight: bold;">₱<?php echo number_format($gross_pay, 2); ?></value></div>
                    </div>
                </div>
                <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 4px solid #dc3545; margin-top: 20px;">
                    <h3 style="color: #dc3545; margin-bottom: 15px;">📉 Deductions</h3>
                    <table>
                        <thead><tr><th>Deduction Type</th><th style="text-align: right;">Amount</th></tr></thead>
                        <tbody>
                        <?php foreach ($deductions as $key => $val): ?>
                            <tr><td><?php echo $key; ?></td><td style="text-align: right;">-₱<?php echo number_format($val, 2); ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot><tr style="background: #e8e8e8; font-weight: bold;"><td>Total Deductions:</td><td style="text-align: right;">-₱<?php echo number_format($total_deductions, 2); ?></td></tr></tfoot>
                    </table>
                </div>
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin-top: 20px; text-align: center;">
                    <p style="font-size: 14px; margin-bottom: 10px;">NET PAY (Take Home)</p>
                    <h2 style="font-size: 36px; margin: 0;">₱<?php echo number_format($net_pay, 2); ?></h2>
                </div>
                <div style="margin-top: 30px;">
                    <h4>Attendance Details</h4>
                    <table style="width: 100%;">
                        <thead><tr><th>Date</th><th>Time In</th><th>Time Out</th><th>Hours Worked</th></tr></thead>
                        <tbody>
                        <?php foreach ($attendance_rows as $row): ?>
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
            </div>
        </div>
    </div>
</body>
</html>
