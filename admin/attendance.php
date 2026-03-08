<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;

// Handle attendance actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $employee_id = $_POST['employee_id'] ?? '';
    
    if ($action === 'time_in') {
        $time_in = date('H:i:s');
        $date = date('Y-m-d');
        $check_query = "SELECT id FROM attendance WHERE employee_id = '$employee_id' AND date = '$date'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            // Already clocked in today
            $message = "Employee already clocked in today";
        } else {
            $insert_query = "INSERT INTO attendance (employee_id, date, time_in, status) VALUES ('$employee_id', '$date', '$time_in', 'Present')";
            if (mysqli_query($conn, $insert_query)) {
                $message = "✓ Time in recorded successfully";
            }
        }
    } elseif ($action === 'time_out') {
        $time_out = date('H:i:s');
        $date = date('Y-m-d');
        $update_query = "UPDATE attendance SET time_out = '$time_out' WHERE employee_id = '$employee_id' AND date = '$date'";
        if (mysqli_query($conn, $update_query)) {
            $message = "✓ Time out recorded successfully";
        }
    }
}

// Get filter parameters
$date_filter = $_GET['date'] ?? date('Y-m-d');
$employee_filter = $_GET['employee_id'] ?? '';

// Build query
$query = "SELECT a.*, e.name, e.position, e.department FROM attendance a LEFT JOIN employees e ON a.employee_id = e.id WHERE a.date = '$date_filter'";
if ($employee_filter) {
    $query .= " AND a.employee_id = '$employee_filter'";
}
$query .= " ORDER BY a.time_in DESC LIMIT 100";

$attendance_result = mysqli_query($conn, $query);

// Get all employees for filter dropdown
$employees_query = "SELECT id, name FROM employees WHERE status = 'Active' ORDER BY name ASC";
$employees_result = mysqli_query($conn, $employees_query);
$employees = array();
if ($employees_result) {
    while ($row = mysqli_fetch_assoc($employees_result)) {
        $employees[] = $row;
    }
}

// Get attendance statistics
$stats_query = "SELECT 
    COUNT(DISTINCT CASE WHEN status = 'Present' THEN employee_id END) as present_count,
    COUNT(DISTINCT CASE WHEN status = 'Absent' THEN employee_id END) as absent_count,
    COUNT(DISTINCT CASE WHEN status = 'Late' THEN employee_id END) as late_count
    FROM attendance WHERE date = '$date_filter'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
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
            <div class="sidebar-logo">
                <img src="../img/eldo.jpg" alt="El Dorados Pizza Logo" style="max-width: 100%; height: auto;">
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="add_employee.php">Add Employee</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
                    <li><a href="attendance.php" class="active">Attendance</a></li>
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
                <h1>Employee Attendance</h1>
            </div>

            <?php if (isset($message)): ?>
                <div class="success" style="margin-bottom: 20px;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Attendance Statistics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="text-align: center; border-left: 4px solid #28a745;">
                    <h3 style="color: #666; margin-bottom: 10px;">Present Today</h3>
                    <div style="font-size: 32px; color: #28a745; font-weight: bold;">
                        <?php echo $stats['present_count'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #ffc107;">
                    <h3 style="color: #666; margin-bottom: 10px;">Late</h3>
                    <div style="font-size: 32px; color: #ffc107; font-weight: bold;">
                        <?php echo $stats['late_count'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #dc3545;">
                    <h3 style="color: #666; margin-bottom: 10px;">Absent</h3>
                    <div style="font-size: 32px; color: #dc3545; font-weight: bold;">
                        <?php echo $stats['absent_count'] ?? 0; ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Attendance Records</h2>

                <!-- Filters -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; margin-bottom: 20px; align-items: end;">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" id="dateFilter" value="<?php echo $date_filter; ?>" onchange="applyFilter()">
                    </div>
                    <div class="form-group">
                        <label>Employee</label>
                        <select id="employeeFilter" onchange="applyFilter()">
                            <option value="">All Employees</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>" <?php echo ($employee_filter == $emp['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($emp['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div></div>
                    <button class="btn" style="padding: 12px 20px; width: auto;" onclick="window.print()">📄 Print</button>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee Name</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($attendance_result && mysqli_num_rows($attendance_result) > 0):
                                    while ($record = mysqli_fetch_assoc($attendance_result)):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($record['position'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($record['department'] ?? 'N/A'); ?></td>
                                    <td><?php echo $record['time_in'] ? date('H:i:s', strtotime($record['time_in'])) : '-'; ?></td>
                                    <td><?php echo $record['time_out'] ? date('H:i:s', strtotime($record['time_out'])) : '<em style="color: #999;">Pending</em>'; ?></td>
                                    <td style="color: <?php echo $record['status'] === 'Present' ? '#28a745' : ($record['status'] === 'Late' ? '#ffc107' : '#dc3545'); ?>; font-weight: bold;">
                                        <?php echo htmlspecialchars($record['status'] ?? 'Unknown'); ?>
                                    </td>
                                    <td>
                                        <?php if (!$record['time_out']): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="time_out">
                                                <input type="hidden" name="employee_id" value="<?php echo $record['employee_id']; ?>">
                                                <button type="submit" class="btn" style="padding: 6px 12px; font-size: 0.85rem; background: #28a745; border: none; border-radius: 4px; cursor: pointer; color: white;">
                                                    ✓ Clock Out
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #28a745; font-size: 0.9rem;">✓ Complete</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #666; padding: 20px;">
                                        No attendance records for selected date and filter
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="action-buttons" style="margin-top: 20px;">
                    <a href="dashboard.php" class="btn btn-back">← Back</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function applyFilter() {
            const date = document.getElementById('dateFilter').value;
            const employee = document.getElementById('employeeFilter').value;
            let url = 'attendance.php?date=' + date;
            if (employee) {
                url += '&employee_id=' + employee;
            }
            window.location.href = url;
        }
    </script>
    </div>
</body>
</html>
