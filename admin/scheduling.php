<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;


// Define shift times
$shifts = array(
    'Morning' => array('start' => '06:00', 'end' => '14:00'),
    'Afternoon' => array('start' => '14:00', 'end' => '22:00'),
    'Night' => array('start' => '22:00', 'end' => '06:00')
);

// Handle schedule creation
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_schedule') {
        $employee_id = mysqli_real_escape_string($conn, $_POST['employee_id'] ?? '');
        $schedule_date = mysqli_real_escape_string($conn, $_POST['schedule_date'] ?? '');
        $shift = mysqli_real_escape_string($conn, $_POST['shift'] ?? '');
        
        if ($employee_id && $schedule_date && $shift && isset($shifts[$shift])) {
            $shift_start = $shifts[$shift]['start'];
            $shift_end = $shifts[$shift]['end'];
            
            $check_query = "SELECT id FROM schedules WHERE employee_id = '$employee_id' AND date = '$schedule_date'";
            $check_result = mysqli_query($conn, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                $message = "Schedule already exists for this date";
            } else {
                $insert_query = "INSERT INTO schedules (employee_id, date, shift, shift_start, shift_end) VALUES ('$employee_id', '$schedule_date', '$shift', '$shift_start', '$shift_end')";
                if (mysqli_query($conn, $insert_query)) {
                    $message = "✓ Schedule added successfully";
                } else {
                    $message = "Error adding schedule: " . mysqli_error($conn);
                }
            }
        } else {
            $message = "Please fill all fields";
        }
    } elseif ($_POST['action'] === 'delete_schedule') {
        $schedule_id = mysqli_real_escape_string($conn, $_POST['schedule_id'] ?? '');
        $delete_query = "DELETE FROM schedules WHERE id = '$schedule_id'";
        if (mysqli_query($conn, $delete_query)) {
            $message = "✓ Schedule deleted successfully";
        }
    }
}

// Get all active employees
$employees_query = "SELECT id, name FROM employees WHERE status = 'Active' ORDER BY name ASC";
$employees_result = mysqli_query($conn, $employees_query);
$employees = array();
if ($employees_result) {
    while ($row = mysqli_fetch_assoc($employees_result)) {
        $employees[] = $row;
    }
}

// Get filters
$date_filter = $_GET['date'] ?? '';
$employee_filter = $_GET['employee_id'] ?? '';
$month_filter = $_GET['month'] ?? date('Y-m');

// Build schedules query
$schedules_query = "SELECT s.*, e.name, e.position, e.department FROM schedules s 
                   LEFT JOIN employees e ON s.employee_id = e.id 
                   WHERE DATE_FORMAT(s.date, '%Y-%m') = '$month_filter'";
if ($employee_filter) {
    $schedules_query .= " AND s.employee_id = '$employee_filter'";
}
$schedules_query .= " ORDER BY s.date ASC, s.shift_start ASC";
$schedules_result = mysqli_query($conn, $schedules_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Scheduling - Payroll System</title>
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
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="history.php">History</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="scheduling.php" class="active">Scheduling</a></li>
                    <li><a href="Award.php">Awards</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Employee Scheduling</h1>
            </div>

            <?php if ($message): ?>
                <div class="<?php echo strpos($message, '✓') !== false ? 'success' : 'error'; ?>" style="margin-bottom: 20px;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <h2>📅 Add Work Schedule</h2>
                <p style="color: #666; margin-bottom: 20px;">Create and manage employee work schedules.</p>

                <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; margin-bottom: 30px; align-items: end;">
                    <input type="hidden" name="action" value="add_schedule">
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Employee</label>
                        <select name="employee_id" required>
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>">
                                    <?php echo htmlspecialchars($emp['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Date</label>
                        <input type="date" name="schedule_date" required>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Shift</label>
                        <select name="shift" required>
                            <option value="">Select Shift</option>
                            <?php foreach ($shifts as $shift_name => $times): ?>
                                <option value="<?php echo $shift_name; ?>">
                                    <?php echo $shift_name; ?> (<?php echo $times['start']; ?> - <?php echo $times['end']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn" style="padding: 12px 20px; width: auto;">➕ Add Schedule</button>
                </form>
            </div>

            <div class="card">
                <h2>📋 Schedule List</h2>

                <!-- Filters -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; margin-bottom: 20px; align-items: end;">
                    <div class="form-group">
                        <label>Month</label>
                        <input type="month" id="monthFilter" value="<?php echo $month_filter; ?>" onchange="applyScheduleFilter()">
                    </div>
                    <div class="form-group">
                        <label>Employee</label>
                        <select id="employeeFilter" onchange="applyScheduleFilter()">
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
                                <th>Date</th>
                                <th>Day</th>
                                <th>Employee</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Shift</th>
                                <th>Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($schedules_result && mysqli_num_rows($schedules_result) > 0):
                                    while ($schedule = mysqli_fetch_assoc($schedules_result)):
                            ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($schedule['date'])); ?></td>
                                    <td><?php echo date('l', strtotime($schedule['date'])); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['position'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['department'] ?? 'N/A'); ?></td>
                                    <td style="font-weight: bold; color: #667eea;">
                                        <?php echo htmlspecialchars($schedule['shift']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($schedule['shift_start']); ?> - <?php echo htmlspecialchars($schedule['shift_end']); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this schedule?')">
                                            <input type="hidden" name="action" value="delete_schedule">
                                            <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                                            <button type="submit" class="btn" style="padding: 6px 12px; font-size: 0.85rem; background: #dc3545; border: none; border-radius: 4px; cursor: pointer; color: white;">
                                                🗑 Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; color: #666; padding: 20px;">
                                        No schedules for <?php echo date('F Y', strtotime($month_filter . '-01')); ?>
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
        function applyScheduleFilter() {
            const month = document.getElementById('monthFilter').value;
            const employee = document.getElementById('employeeFilter').value;
            let url = 'scheduling.php?month=' + month;
            if (employee) {
                url += '&employee_id=' + employee;
            }
            window.location.href = url;
        }
    </script>
    </div>
</body>
</html>
