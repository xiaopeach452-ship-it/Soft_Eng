<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));

global $conn;

// Handle schedule creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_schedule') {
    $employee_id = $_POST['employee_id'] ?? '';
    $branch = $_POST['branch'] ?? '';
    $date = $_POST['date'] ?? '';
    $shift = $_POST['shift'] ?? '';
    
    if (!empty($employee_id) && !empty($branch) && !empty($date) && !empty($shift)) {
        // Check if employee is already scheduled in another branch on the same date
        $check_query = "SELECT COUNT(*) as count FROM schedules WHERE employee_id = '$employee_id' AND date = '$date' AND branch != '$branch'";
        $check_result = mysqli_query($conn, $check_query);
        $check_row = mysqli_fetch_assoc($check_result);
        
        if ($check_row['count'] > 0) {
            $_SESSION['error_msg'] = "ERROR: This employee is already scheduled in another branch on this date.";
        } else {
            // Check if already scheduled in the same branch on the same date
            $check_duplicate = "SELECT COUNT(*) as count FROM schedules WHERE employee_id = '$employee_id' AND date = '$date' AND branch = '$branch'";
            $check_dup_result = mysqli_query($conn, $check_duplicate);
            $check_dup_row = mysqli_fetch_assoc($check_dup_result);
            
            if ($check_dup_row['count'] > 0) {
                $_SESSION['error_msg'] = "ERROR: Employee is already scheduled for this date in this branch.";
            } else {
                // Get shift times
                $shift_times = getShiftTimes($shift);
                $shift_start = $shift_times['start'];
                $shift_end = $shift_times['end'];
                
                $employee_id = mysqli_real_escape_string($conn, $employee_id);
                $branch = mysqli_real_escape_string($conn, $branch);
                $date = mysqli_real_escape_string($conn, $date);
                $shift = mysqli_real_escape_string($conn, $shift);
                
                $insert_query = "INSERT INTO schedules (employee_id, branch, date, shift, shift_start, shift_end) 
                               VALUES ('$employee_id', '$branch', '$date', '$shift', '$shift_start', '$shift_end')";
                
                if (mysqli_query($conn, $insert_query)) {
                    $_SESSION['success_msg'] = "Schedule created successfully.";
                    header("Location: scheduling.php?branch=" . urlencode($branch));
                    exit();
                } else {
                    $_SESSION['error_msg'] = "Error creating schedule: " . mysqli_error($conn);
                }
            }
        }
    } else {
        $_SESSION['error_msg'] = "Please fill in all required fields.";
    }
}

// Handle schedule deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_schedule') {
    $schedule_id = $_POST['schedule_id'] ?? '';
    if (!empty($schedule_id)) {
        $delete_query = "DELETE FROM schedules WHERE id = '$schedule_id'";
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['success_msg'] = "Schedule deleted successfully.";
        } else {
            $_SESSION['error_msg'] = "Error deleting schedule: " . mysqli_error($conn);
        }
    }
}

// Define shift times
function getShiftTimes($shift) {
    $shifts = array(
        'Morning' => array('start' => '06:00', 'end' => '14:00', 'color' => '#ffc107'),
        'Afternoon' => array('start' => '14:00', 'end' => '22:00', 'color' => '#667eea'),
        'Night' => array('start' => '22:00', 'end' => '06:00', 'color' => '#28a745')
    );
    return $shifts[$shift] ?? array('start' => '00:00', 'end' => '00:00');
}

// Get all branches
$branches_query = "SELECT DISTINCT name FROM branches WHERE status = 'Active' ORDER BY name ASC";
$branches_result = mysqli_query($conn, $branches_query);
$branches = array();
if ($branches_result) {
    while ($row = mysqli_fetch_assoc($branches_result)) {
        $branches[] = $row['name'];
    }
} else {
    // Fallback to hardcoded branches
    $branches = array('LABAS', 'Macabling', 'Binan');
}

// Get selected branch (for filtering)
$selected_branch = $_GET['branch'] ?? $branches[0] ?? 'LABAS';
$selected_branch = mysqli_real_escape_string($conn, $selected_branch);

// Get active employees in selected branch (or not yet assigned)
$employees_query = "SELECT id, name, branch FROM employees WHERE status = 'Active' ORDER BY name ASC";
$employees_result = mysqli_query($conn, $employees_query);
$employees = array();
$branch_assigned = array(); // Track which employees are assigned to which branches

if ($employees_result) {
    while ($row = mysqli_fetch_assoc($employees_result)) {
        $employees[] = $row;
        if ($row['branch']) {
            $branch_assigned[$row['id']] = $row['branch'];
        }
    }
}

// Get schedules for selected branch
$month = $_GET['month'] ?? date('Y-m');
$employee_filter = $_GET['employee_id'] ?? '';

$schedules_query = "SELECT s.*, e.name, e.position, e.branch FROM schedules s 
                   LEFT JOIN employees e ON s.employee_id = e.id 
                   WHERE s.branch = '$selected_branch' AND DATE_FORMAT(s.date, '%Y-%m') = '$month'";

if ($employee_filter) {
    $employee_filter = mysqli_real_escape_string($conn, $employee_filter);
    $schedules_query .= " AND s.employee_id = '$employee_filter'";
}

$schedules_query .= " ORDER BY s.date ASC, s.shift_start ASC";
$schedules_result = mysqli_query($conn, $schedules_query);

// Get statistics for selected branch
$stats_query = "SELECT 
    COUNT(DISTINCT s.employee_id) as employees_scheduled,
    COUNT(*) as total_shifts,
    COUNT(CASE WHEN s.shift = 'Morning' THEN 1 END) as morning_shifts,
    COUNT(CASE WHEN s.shift = 'Afternoon' THEN 1 END) as afternoon_shifts,
    COUNT(CASE WHEN s.shift = 'Night' THEN 1 END) as night_shifts
    FROM schedules s
    WHERE s.branch = '$selected_branch' AND DATE_FORMAT(s.date, '%Y-%m') = '$month'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$shifts = array(
    'Morning' => array('start' => '06:00', 'end' => '14:00', 'color' => '#ffc107'),
    'Afternoon' => array('start' => '14:00', 'end' => '22:00', 'color' => '#667eea'),
    'Night' => array('start' => '22:00', 'end' => '06:00', 'color' => '#28a745')
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduling - Branch Based</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .branch-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .branch-tab {
            padding: 10px 20px;
            border: 2px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: bold;
        }
        
        .branch-tab:hover {
            border-color: #001a4d;
        }
        
        .branch-tab.active {
            background: #001a4d;
            color: white;
            border-color: #001a4d;
        }
        
        .schedule-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .alert-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        
        .alert-error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        
        .schedule-card {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .schedule-info {
            flex: 1;
        }
        
        .schedule-employee {
            font-size: 16px;
            font-weight: bold;
            color: #001a4d;
        }
        
        .schedule-details {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
        
        .schedule-branch {
            display: inline-block;
            background: #e3f2fd;
            color: #1976d2;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .shift-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            color: white;
            margin-left: 10px;
        }
        
        .shift-morning {
            background: #ffc107;
            color: #333;
        }
        
        .shift-afternoon {
            background: #667eea;
        }
        
        .shift-night {
            background: #28a745;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🍕 Branch Scheduling</h2>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="scheduling.php" class="active">Scheduling</a></li>
                    <li><a href="Leave.php">Leave Requests</a></li>
                    <li><a href="admins.php">Manage Admins</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Branch-Based Employee Scheduling</h1>
                <p style="color: #666; font-size: 14px;">Manage schedules per branch • Prevent multi-branch conflicts</p>
            </div>

            <!-- Status Messages -->
            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert-message alert-success">
                    ✓ <?php echo htmlspecialchars($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert-message alert-error">
                    ✗ <?php echo htmlspecialchars($_SESSION['error_msg']); unset($_SESSION['error_msg']); ?>
                </div>
            <?php endif; ?>

            <!-- Branch Tabs -->
            <div class="branch-tabs">
                <?php foreach ($branches as $branch): ?>
                    <button class="branch-tab <?php echo ($selected_branch == $branch) ? 'active' : ''; ?>" 
                            onclick="location.href='scheduling.php?branch=' + encodeURIComponent('<?php echo htmlspecialchars($branch); ?>')">
                        📍 <?php echo htmlspecialchars($branch); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Add Schedule Form -->
            <div class="schedule-form">
                <h3 style="margin-top: 0; color: #001a4d;">➕ Add New Schedule</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_schedule">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Branch:</label>
                            <input type="text" value="<?php echo htmlspecialchars($selected_branch); ?>" disabled style="background: #f0f0f0;">
                        </div>
                        
                        <div class="form-group">
                            <label>Employee:</label>
                            <select name="employee_id" required>
                                <option value="">-- Select Employee --</option>
                                <?php foreach ($employees as $emp): ?>
                                    <?php 
                                        $assigned_branch = $branch_assigned[$emp['id']] ?? '';
                                        $disabled = ($assigned_branch && $assigned_branch != $selected_branch) ? 'disabled' : '';
                                    ?>
                                    <option value="<?php echo htmlspecialchars($emp['id']); ?>" <?php echo $disabled; ?>>
                                        <?php echo htmlspecialchars($emp['name']); ?> 
                                        <?php if ($assigned_branch && $assigned_branch != $selected_branch): ?>
                                            - (Already in <?php echo htmlspecialchars($assigned_branch); ?>)
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Date:</label>
                            <input type="date" name="date" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Shift:</label>
                            <select name="shift" required>
                                <option value="">-- Select Shift --</option>
                                <?php foreach ($shifts as $shift_name => $shift_info): ?>
                                    <option value="<?php echo $shift_name; ?>"><?php echo $shift_name; ?> (<?php echo $shift_info['start']; ?> - <?php echo $shift_info['end']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn" style="width: auto; padding: 10px 30px;">Add Schedule</button>
                </form>
            </div>

            <!-- Statistics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="text-align: center; border-left: 4px solid #667eea;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Employees Scheduled</h3>
                    <div style="font-size: 28px; color: #667eea; font-weight: bold;">
                        <?php echo $stats['employees_scheduled'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #28a745;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Total Shifts</h3>
                    <div style="font-size: 28px; color: #28a745; font-weight: bold;">
                        <?php echo $stats['total_shifts'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #ffc107;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Morning</h3>
                    <div style="font-size: 28px; color: #ffc107; font-weight: bold;">
                        <?php echo $stats['morning_shifts'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #667eea;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Afternoon</h3>
                    <div style="font-size: 28px; color: #667eea; font-weight: bold;">
                        <?php echo $stats['afternoon_shifts'] ?? 0; ?>
                    </div>
                </div>
                <div class="card" style="text-align: center; border-left: 4px solid #28a745;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Night</h3>
                    <div style="font-size: 28px; color: #28a745; font-weight: bold;">
                        <?php echo $stats['night_shifts'] ?? 0; ?>
                    </div>
                </div>
            </div>

            <!-- Month Filter -->
            <div style="margin-bottom: 20px;">
                <label>Filter by Month:</label>
                <input type="month" id="monthFilter" value="<?php echo $month; ?>" 
                       onchange="location.href='scheduling.php?branch=<?php echo urlencode($selected_branch); ?>&month=' + this.value">
            </div>

            <!-- Schedules List -->
            <div class="card">
                <h2>📅 Schedules for <?php echo htmlspecialchars($selected_branch); ?> - <?php echo date('F Y', strtotime($month . '-01')); ?></h2>
                
                <?php if ($schedules_result && mysqli_num_rows($schedules_result) > 0): ?>
                    <div style="margin-top: 20px;">
                        <?php while ($schedule = mysqli_fetch_assoc($schedules_result)): ?>
                            <div class="schedule-card">
                                <div class="schedule-info">
                                    <div class="schedule-employee">
                                        <?php echo htmlspecialchars($schedule['name'] ?? 'Unknown'); ?>
                                        <span class="schedule-branch">📍 <?php echo htmlspecialchars($schedule['branch']); ?></span>
                                    </div>
                                    <div class="schedule-details">
                                        📅 <?php echo date('M d, Y (l)', strtotime($schedule['date'])); ?> 
                                        <span class="shift-badge shift-<?php echo strtolower($schedule['shift']); ?>">
                                            <?php echo $schedule['shift'] . ' ' . $schedule['shift_start'] . '-' . $schedule['shift_end']; ?>
                                        </span>
                                    </div>
                                </div>
                                <form method="POST" style="margin: 0;">
                                    <input type="hidden" name="action" value="delete_schedule">
                                    <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Delete this schedule?')">🗑️ Delete</button>
                                </form>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #999;">
                        <p style="font-size: 40px; margin-bottom: 10px;">📭</p>
                        <p>No schedules found for this branch and month.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Info Box -->
            <div style="background: #e3f2fd; border-left: 4px solid #1976d2; padding: 20px; border-radius: 5px; margin-top: 30px;">
                <h4 style="color: #1565c0; margin-top: 0;">ℹ️ Branch-Based Scheduling Rules</h4>
                <ul style="color: #333; margin: 10px 0; padding-left: 20px;">
                    <li>Each employee can only be scheduled in ONE branch per day</li>
                    <li>If an employee is assigned to another branch, they won't appear in this branch's employee list</li>
                    <li>Employees unassigned to any branch can be scheduled in any branch</li>
                    <li>System prevents scheduling conflicts automatically</li>
                    <li>Once an employee is scheduled, they appear in the branch's available list</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
