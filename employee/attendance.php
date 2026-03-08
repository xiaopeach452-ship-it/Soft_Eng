<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_EMPLOYEE));

global $conn;
$employee_id = $_SESSION['user_id'];
$employee = get_employee_details($employee_id);

// Get attendance records for this employee
$month = $_GET['month'] ?? date('Y-m');
$attendance_query = "SELECT * FROM attendance WHERE employee_id = '$employee_id' AND DATE_FORMAT(date, '%Y-%m') = '$month' ORDER BY date DESC";
$attendance_result = mysqli_query($conn, $attendance_query);

// Get attendance statistics for the month
$stats_query = "SELECT 
    COUNT(*) as total_days,
    COUNT(CASE WHEN status = 'Present' THEN 1 END) as present_days,
    COUNT(CASE WHEN status = 'Late' THEN 1 END) as late_days,
    COUNT(CASE WHEN status = 'Absent' THEN 1 END) as absent_days,
    SUM(CASE WHEN time_out IS NOT NULL THEN 1 ELSE 0 END) as completed_days
    FROM attendance WHERE employee_id = '$employee_id' AND DATE_FORMAT(date, '%Y-%m') = '$month'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$current_page = 'attendance';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Payroll System</title>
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
                    <li><a href="payroll.php">My Payroll</a></li>
                    <li><a href="details.php">My Details</a></li>
                    <li><a href="attendance.php" class="active">Attendance</a></li>
                    <li><a href="scheduling.php">My Schedule</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>My Attendance Records</h1>
            </div>

            <!-- Attendance Statistics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="text-align: center; border-left: 4px solid #667eea;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Total Days</h3>
                    <div style="font-size: 28px; color: #667eea; font-weight: bold;">
                        <?php echo $stats['total_days'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #28a745;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Present</h3>
                    <div style="font-size: 28px; color: #28a745; font-weight: bold;">
                        <?php echo $stats['present_days'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #ffc107;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Late</h3>
                    <div style="font-size: 28px; color: #ffc107; font-weight: bold;">
                        <?php echo $stats['late_days'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #dc3545;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Absent</h3>
                    <div style="font-size: 28px; color: #dc3545; font-weight: bold;">
                        <?php echo $stats['absent_days'] ?? 0; ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Attendance History</h2>

                <!-- Month Filter -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px;">
                    <div>
                        <input type="month" id="monthFilter" value="<?php echo $month; ?>" onchange="changeMonth()">
                    </div>
                    <button class="btn" style="padding: 10px 20px; width: auto;" onclick="window.print()">📄 Print</button>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Hours Worked</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($attendance_result && mysqli_num_rows($attendance_result) > 0):
                                    while ($record = mysqli_fetch_assoc($attendance_result)):
                                        $time_in = strtotime($record['time_in']);
                                        $time_out = $record['time_out'] ? strtotime($record['time_out']) : null;
                                        $hours_worked = $time_out ? round(($time_out - $time_in) / 3600, 2) : '-';
                            ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                    <td><?php echo date('l', strtotime($record['date'])); ?></td>
                                    <td><?php echo date('H:i:s', $time_in); ?></td>
                                    <td><?php echo $time_out ? date('H:i:s', $time_out) : '<em style="color: #999;">Not yet clocked out</em>'; ?></td>
                                    <td style="color: <?php 
                                        $status_color = '#667eea';
                                        if ($record['status'] === 'Present') $status_color = '#28a745';
                                        elseif ($record['status'] === 'Late') $status_color = '#ffc107';
                                        elseif ($record['status'] === 'Absent') $status_color = '#dc3545';
                                        echo $status_color;
                                    ?>; font-weight: bold;">
                                        <?php echo htmlspecialchars($record['status'] ?? 'Unknown'); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($hours_worked); ?> hrs</td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #666; padding: 20px;">
                                        No attendance records for <?php echo date('F Y', strtotime($month . '-01')); ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="action-buttons" style="margin-top: 20px;">
                    <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function changeMonth() {
            const month = document.getElementById('monthFilter').value;
            window.location.href = 'attendance.php?month=' + month;
        }
    </script>
</body>
</html>
