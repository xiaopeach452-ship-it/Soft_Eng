<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));

$employees_result = get_all_employees();
$total_employees = 0;
if ($employees_result) {
    $total_employees = mysqli_num_rows($employees_result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🍕 El' Dorados Pizza Owner</h2>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="settings.php">Settings</a></li>
                    <li><a href="admins.php">Manage Admins</a></li>
                    <li><a href="scheduling.php">Schedules</a></li>
                    
                    <li><a href="Award.php">Awards</a></li>
                    <li><a href="sales.php">Daily Sales</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div>
                    <h1>Owner Dashboard</h1>
                    <p style="color: #666; margin-top: 5px;">System Administration & Reports</p>
                </div>
                <div class="user-info">
                    <p><strong>Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Owner'); ?></strong></p>
                    <p>Super Administrator</p>
                </div>
            </div>

            <!-- Dashboard Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="border-left: 4px solid #667eea;">
                    <h3 style="color: #667eea;">Total Employees</h3>
                    <div style="font-size: 36px; font-weight: bold; margin: 15px 0; color: #667eea;">
                        <?php echo $total_employees; ?>
                    </div>
                    <p style="color: #666; margin: 0;">Active employees</p>
                </div>

                <div class="card" style="border-left: 4px solid #28a745;">
                    <h3 style="color: #28a745;">Total Payroll</h3>
                    <div style="font-size: 36px; font-weight: bold; margin: 15px 0; color: #28a745;">
                        <?php 
                            global $conn;
                            $payroll_result = mysqli_query($conn, "SELECT SUM(gross_pay) as total FROM payroll");
                            $payroll_data = mysqli_fetch_assoc($payroll_result);
                            echo '₱' . number_format($payroll_data['total'] ?? 0, 0);
                        ?>
                    </div>
                    <p style="color: #666; margin: 0;">Total gross pay</p>
                </div>

                <div class="card" style="border-left: 4px solid #dc3545;">
                    <h3 style="color: #dc3545;">Total Deductions</h3>
                    <div style="font-size: 36px; font-weight: bold; margin: 15px 0; color: #dc3545;">
                        <?php 
                            global $conn;
                            $deduction_result = mysqli_query($conn, "SELECT SUM(amount) as total FROM deductions");
                            $deduction_data = mysqli_fetch_assoc($deduction_result);
                            echo '₱' . number_format($deduction_data['total'] ?? 0, 0);
                        ?>
                    </div>
                    <p style="color: #666; margin: 0;">Total deductions</p>
                </div>

                <div class="card" style="border-left: 4px solid #007bff;">
                    <h3 style="color: #007bff;">Net Payroll</h3>
                    <div style="font-size: 36px; font-weight: bold; margin: 15px 0; color: #007bff;">
                        <?php 
                            global $conn;
                            $payroll_result = mysqli_query($conn, "SELECT SUM(gross_pay) as total FROM payroll");
                            $deduction_result = mysqli_query($conn, "SELECT SUM(amount) as total FROM deductions");
                            $payroll_data = mysqli_fetch_assoc($payroll_result);
                            $deduction_data = mysqli_fetch_assoc($deduction_result);
                            $net = ($payroll_data['total'] ?? 0) - ($deduction_data['total'] ?? 0);
                            echo '₱' . number_format($net, 0);
                        ?>
                    </div>
                    <p style="color: #666; margin: 0;">Net payroll</p>
                </div>
            </div>

            <!-- Owner Controls -->
            <div class="card">
                <h2>System Management</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <a href="employees.php" class="btn" style="text-align: center; text-decoration: none;">👥 Manage Employees</a>
                    <a href="admins.php" class="btn" style="text-align: center; text-decoration: none; background: #ffc107; color: #333;">⚙️ Manage Admins</a>
                    <a href="payroll.php" class="btn" style="text-align: center; text-decoration: none; background: #28a745;">💰 Payroll Overview</a>
                    <a href="reports.php" class="btn" style="text-align: center; text-decoration: none; background: #007bff;">📊 Reports</a>
                    <a href="settings.php" class="btn" style="text-align: center; text-decoration: none; background: #6c757d;">⚙️ Settings</a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <h2>Recent Employees</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($employees_result && mysqli_num_rows($employees_result) > 0):
                                    $count = 0;
                                    while ($count < 8 && ($employee = mysqli_fetch_assoc($employees_result))):
                                        $count++;
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($employee['id']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['name']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['position']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['department']); ?></td>
                                    <td style="color: #28a745; font-weight: bold;">
                                        <?php echo htmlspecialchars($employee['status'] ?? 'Active'); ?>
                                    </td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: #666;">No employees found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
