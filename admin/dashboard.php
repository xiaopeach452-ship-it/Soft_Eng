<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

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
    <title>Admin Dashboard - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container" style="background: #f6f8fc;">
        <!-- Sidebar -->
        <div class="sidebar" style="background: linear-gradient(135deg, #001a4d 0%, #003366 100%); min-height: 100vh;">
            <div class="sidebar-logo">
                <img src="../img/eldo.jpg" alt="El Dorados Pizza Logo" style="max-width: 100%; height: auto;">
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="add_employee.php">Add Employee</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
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
        <div class="main-content" style="background: #f6f8fc;">
            <div class="header" style="background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(102,126,234,0.08); display: flex; align-items: center; justify-content: space-between; padding: 32px 32px 24px 32px; margin-bottom: 32px;">
                <div>
                    <h1 style="font-size: 32px; color: #232326; margin-bottom: 8px;">Dashboard</h1>
                    <span style="color: #888; font-size: 16px;">Payroll & Employee Management</span>
                </div>
                <div class="user-info" style="text-align: right;">
                    <p style="font-size: 18px; color: #667eea; font-weight: bold; margin-bottom: 2px;">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></p>
                    <p style="color: #888; margin: 0; font-size: 14px;">Administrator</p>
                </div>
            </div>

            <!-- Dashboard Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 28px; margin-bottom: 36px;">
                <div class="card" style="border-left: 6px solid #001a4d; box-shadow: 0 2px 12px rgba(0,26,77,0.08);\">
                    <h3 style="color: #001a4d; font-size: 18px;\">Total Employees</h3>
                    <div style="font-size: 40px; font-weight: bold; margin: 18px 0; color: #001a4d;\">
                        <?php echo $total_employees; ?>
                    </div>
                    <p style="color: #888; margin: 0;">Active employees in system</p>
                </div>


                <div class="card" style="border-left: 6px solid #28a745; box-shadow: 0 2px 12px rgba(40,167,69,0.08);">
                    <h3 style="color: #28a745; font-size: 18px;">Payroll Count</h3>
                    <div style="font-size: 40px; font-weight: bold; margin: 18px 0; color: #28a745;">
                        <?php 
                            global $conn;
                            $payroll_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM payroll");
                            $payroll_count = mysqli_fetch_assoc($payroll_result);
                            echo $payroll_count['count'] ?? 0;
                        ?>
                    </div>
                    <p style="color: #888; margin: 0;">Total payroll records</p>
                </div>

                <div class="card" style="border-left: 6px solid #007bff; box-shadow: 0 2px 12px rgba(0,123,255,0.08);">
                    <h3 style="color: #007bff; font-size: 18px;">Present Today</h3>
                    <div style="font-size: 40px; font-weight: bold; margin: 18px 0; color: #007bff;">
                        <?php 
                            global $conn;
                            $today = date('Y-m-d');
                            $attendance_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM attendance WHERE date = '$today' AND status = 'Present'");
                            $attendance_count = mysqli_fetch_assoc($attendance_result);
                            echo $attendance_count['count'] ?? 0;
                        ?>
                    </div>
                    <p style="color: #888; margin: 0;">Employees present</p>
                </div>
            </div>


            <!-- Recent Employees -->
            <div class="card" style="box-shadow: 0 2px 12px rgba(102,126,234,0.08);">
                <h2 style="font-size: 22px; color: #232526; margin-bottom: 18px;">Recent Employees</h2>
                <div class="table-container" style="border-radius: 8px; overflow: hidden;">
                    <table style="background: #fff;">
                        <thead style="background: #f0f0f0;">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Hire Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($employees_result && mysqli_num_rows($employees_result) > 0):
                                    $count = 0;
                                    while ($employee = mysqli_fetch_assoc($employees_result)):
                                        if ($count >= 5) break;
                                        $count++;
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($employee['id']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['name']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['position']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['department']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($employee['hire_date'])); ?></td>
                                    <td style="color: #28a745; font-weight: bold;">
                                        <?php echo htmlspecialchars($employee['status'] ?? 'Active'); ?>
                                    </td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #666;">No employees found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 15px;">
                    <a href="employees.php" class="btn" style="display: inline-block; width: auto; padding: 10px 20px; background: #667eea;">View All Employees →</a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card" style="box-shadow: 0 2px 12px rgba(102,126,234,0.08);">
                <h2 style="font-size: 22px; color: #232526; margin-bottom: 18px;">Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px;">
                    <a href="add_employee.php" class="btn" style="text-align: center; text-decoration: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">➕ Add New Employee</a>
                    <a href="payroll.php" class="btn" style="text-align: center; text-decoration: none; background: linear-gradient(135deg, #28a745 0%, #43cea2 100%);">📊 Manage Payroll</a>
                    <a href="attendance.php" class="btn" style="text-align: center; text-decoration: none; background: linear-gradient(135deg, #007bff 0%, #43cea2 100%);">📋 Attendance</a>
                    <a href="scheduling.php" class="btn" style="text-align: center; text-decoration: none; background: linear-gradient(135deg, #ffc107 0%, #ff5e62 100%); color: #333;">📅 Schedule</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
