
<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));
require_once '../config.php';

// Save report to database
function save_report_log($type, $summary) {
    global $conn;
    $user_id = $_SESSION['user_id'] ?? 0;
    $stmt = $conn->prepare("INSERT INTO reports_log (report_type, generated_by, summary_data) VALUES (?, ?, ?)");
    $stmt->bind_param('sis', $type, $user_id, $summary);
    $stmt->execute();
    $stmt->close();
}

// Generate summaries for each report type
function generate_payroll_report() {
    global $conn;
    $result = mysqli_query($conn, "SELECT SUM(gross_pay) as total_payroll, COUNT(DISTINCT employee_id) as employees FROM payroll");
    $data = mysqli_fetch_assoc($result);
    $summary = json_encode($data);
    save_report_log('payroll', $summary);
    return $data;
}
function generate_employee_report() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COUNT(*) as total_employees, GROUP_CONCAT(name) as names FROM employees");
    $data = mysqli_fetch_assoc($result);
    $summary = json_encode($data);
    save_report_log('employee', $summary);
    return $data;
}
function generate_attendance_report() {
    global $conn;
    $result = mysqli_query($conn, "SELECT COUNT(*) as total_records, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as presents, SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) as absents, SUM(CASE WHEN status='Late' THEN 1 ELSE 0 END) as lates FROM attendance");
    $data = mysqli_fetch_assoc($result);
    $summary = json_encode($data);
    save_report_log('attendance', $summary);
    return $data;
}
function generate_financial_report() {
    global $conn;
    $result = mysqli_query($conn, "SELECT SUM(gross_pay) as total_payroll, (SELECT SUM(amount) FROM deductions) as total_deductions, (SELECT SUM(total_sales) FROM sales) as total_sales FROM payroll");
    $data = mysqli_fetch_assoc($result);
    $summary = json_encode($data);
    save_report_log('financial', $summary);
    return $data;
}

// Handle report generation
$report_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['payroll_report'])) {
        generate_payroll_report();
        $report_msg = 'Payroll report generated and saved!';
    } elseif (isset($_POST['employee_report'])) {
        generate_employee_report();
        $report_msg = 'Employee report generated and saved!';
    } elseif (isset($_POST['attendance_report'])) {
        generate_attendance_report();
        $report_msg = 'Attendance report generated and saved!';
    } elseif (isset($_POST['financial_report'])) {
        generate_financial_report();
        $report_msg = 'Financial report generated and saved!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Owner Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🍕 El' Dorados Pizza Owner</h2>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
                    <li><a href="reports.php" class="active">Reports</a></li>
                    <li><a href="settings.php">Settings</a></li>
                    <li><a href="admins.php">Manage Admins</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Reports & Analytics</h1>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card">
                    <h3 style="color: #667eea;">💰 Total Payroll</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #667eea; margin: 15px 0;">
                        <?php 
                            global $conn;
                            $result = mysqli_query($conn, "SELECT SUM(gross_pay) as total FROM payroll");
                            $data = mysqli_fetch_assoc($result);
                            echo '₱' . number_format($data['total'] ?? 0, 0);
                        ?>
                    </div>
                </div>

                <div class="card">
                    <h3 style="color: #28a745;">👥 Total Employees</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #28a745; margin: 15px 0;">
                        <?php 
                            global $conn;
                            $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM employees");
                            $data = mysqli_fetch_assoc($result);
                            echo $data['total'] ?? 0;
                        ?>
                    </div>
                </div>

                <div class="card">
                    <h3 style="color: #dc3545;">📉 Total Deductions</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #dc3545; margin: 15px 0;">
                        <?php 
                            global $conn;
                            $result = mysqli_query($conn, "SELECT SUM(amount) as total FROM deductions");
                            $data = mysqli_fetch_assoc($result);
                            echo '₱' . number_format($data['total'] ?? 0, 0);
                        ?>
                    </div>
                </div>
            </div>


            <div class="card">
                <h2>Generate Reports</h2>
                <?php if ($report_msg): ?>
                    <div class="alert-message alert-success" style="margin-bottom: 15px;">✓ <?php echo htmlspecialchars($report_msg); ?></div>
                <?php endif; ?>
                <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <button class="btn" name="payroll_report">📊 Payroll Report</button>
                    <button class="btn" name="employee_report" style="background: #28a745;">👥 Employee Report</button>
                    <button class="btn" name="attendance_report" style="background: #007bff;">📋 Attendance Report</button>
                    <button class="btn" name="financial_report" style="background: #ffc107; color: #333;">📈 Financial Report</button>
                </form>
            </div>

            <div class="action-buttons">
                <a href="dashboard.php" class="btn btn-back">← Back</a>
            </div>
        </div>
    </div>
</body>
</html>
