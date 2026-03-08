<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN));

global $conn;

// Get current month/year for awards
$award_month = $_GET['month'] ?? date('Y-m-01');
$award_month_display = $_GET['month_display'] ?? date('Y-m');

// Calculate attendance statistics
$employees_query = "SELECT e.id, e.name, e.position, e.department, e.email FROM employees e WHERE e.status = 'Active' ORDER BY e.name ASC";
$employees_result = mysqli_query($conn, $employees_query);
$employees = array();

if ($employees_result) {
    while ($row = mysqli_fetch_assoc($employees_result)) {
        $employees[] = $row;
    }
}

// Get start and end date for the month
$start_date = date('Y-m-01', strtotime($award_month));
$end_date = date('Y-m-t', strtotime($award_month));

// Calculate statistics for each employee
$employee_stats = array();

foreach ($employees as $emp) {
    $emp_id = $emp['id'];
    
    // Count absences
    $absent_query = "SELECT COUNT(*) as count FROM attendance 
                    WHERE employee_id = '$emp_id' AND status = 'Absent' AND date BETWEEN '$start_date' AND '$end_date'";
    $absent_result = mysqli_query($conn, $absent_query);
    $absent_count = mysqli_fetch_assoc($absent_result)['count'] ?? 0;
    
    // Count lates
    $late_query = "SELECT COUNT(*) as count FROM attendance 
                  WHERE employee_id = '$emp_id' AND status = 'Late' AND date BETWEEN '$start_date' AND '$end_date'";
    $late_result = mysqli_query($conn, $late_query);
    $late_count = mysqli_fetch_assoc($late_result)['count'] ?? 0;
    
    // Get average earliest time (best performer on punctuality)
    $time_query = "SELECT AVG(TIME_TO_SEC(time_in)) as avg_seconds FROM attendance 
                  WHERE employee_id = '$emp_id' AND time_in IS NOT NULL AND status IN ('Present', 'Late') AND date BETWEEN '$start_date' AND '$end_date'";
    $time_result = mysqli_query($conn, $time_query);
    $time_data = mysqli_fetch_assoc($time_result);
    $avg_earliest_time = $time_data['avg_seconds'] ? gmdate('H:i:s', $time_data['avg_seconds']) : 'N/A';
    
    // Count present days
    $present_query = "SELECT COUNT(*) as count FROM attendance 
                    WHERE employee_id = '$emp_id' AND status = 'Present' AND date BETWEEN '$start_date' AND '$end_date'";
    $present_result = mysqli_query($conn, $present_query);
    $present_count = mysqli_fetch_assoc($present_result)['count'] ?? 0;
    
    // Calculate points (lower is better for lates/absences)
    $points = 0;
    $points += ($present_count * 10); // 10 points per present day
    $points -= ($late_count * 5); // -5 for each late
    $points -= ($absent_count * 10); // -10 for each absence
    
    $employee_stats[] = array(
        'id' => $emp['id'],
        'name' => $emp['name'],
        'position' => $emp['position'],
        'department' => $emp['department'],
        'email' => $emp['email'],
        'absent_count' => $absent_count,
        'late_count' => $late_count,
        'present_count' => $present_count,
        'avg_earliest_time' => $avg_earliest_time,
        'total_points' => $points
    );
}

// Sort by points (descending)
usort($employee_stats, function($a, $b) {
    return $b['total_points'] - $a['total_points'];
});

// Identify award categories
$no_absence_winners = array_filter($employee_stats, function($emp) {
    return $emp['absent_count'] == 0;
});

$no_late_winners = array_filter($employee_stats, function($emp) {
    return $emp['late_count'] == 0;
});

$earliest_bird_winners = array_filter($employee_stats, function($emp) {
    return $emp['avg_earliest_time'] != 'N/A';
});

// Sort earliest bird by time
usort($earliest_bird_winners, function($a, $b) {
    return strcmp($a['avg_earliest_time'], $b['avg_earliest_time']);
});

// Get top 3 best performers (unique by employee id)
$unique_performers = [];
foreach ($employee_stats as $stat) {
    if (!isset($unique_performers[$stat['id']])) {
        $unique_performers[$stat['id']] = $stat;
    }
}
$top_performers = array_slice(array_values($unique_performers), 0, 3);

// Handle award submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'award_employee') {
    $emp_id = $_POST['employee_id'] ?? '';
    $award_type = $_POST['award_type'] ?? '';
    $comments = $_POST['comments'] ?? '';
    
    if (!empty($emp_id) && !empty($award_type)) {
        $emp_id = mysqli_real_escape_string($conn, $emp_id);
        $award_type = mysqli_real_escape_string($conn, $award_type);
        $comments = mysqli_real_escape_string($conn, $comments);
        $admin_id = $_SESSION['user_id'];
        
        // Get employee stats
        $emp_data = array_filter($employee_stats, function($e) use ($emp_id) {
            return $e['id'] == $emp_id;
        });
        $emp_data = reset($emp_data);
        
        if ($emp_data) {
            $absent_count = $emp_data['absent_count'];
            $late_count = $emp_data['late_count'];
            $avg_time = $emp_data['avg_earliest_time'];
            $total_points = $emp_data['total_points'];
            
            $award_query = "INSERT INTO awards (employee_id, award_month, award_type, absent_count, late_count, avg_earliest_time, total_points, comments, awarded_by) 
                           VALUES ('$emp_id', '$start_date', '$award_type', '$absent_count', '$late_count', '$avg_time', '$total_points', '$comments', '$admin_id')
                           ON DUPLICATE KEY UPDATE 
                           award_type = '$award_type', 
                           comments = '$comments', 
                           awarded_by = '$admin_id',
                           awarded_date = NOW()";
            
            if (mysqli_query($conn, $award_query)) {
                $_SESSION['success_msg'] = "Award successfully granted to " . $emp_data['name'] . "!";
                
                // Get employee email and send notification
                if ($emp_data['email']) {
                    $subject = "🏆 Congratulations! You've Received an Award";
                    $body = "
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; background: #f6f8fc; }
                            .email-container { max-width: 600px; margin: 20px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                            .header { text-align: center; border-bottom: 3px solid #ffc107; padding-bottom: 20px; margin-bottom: 20px; }
                            .award-type { font-size: 24px; font-weight: bold; color: #ffc107; margin: 15px 0; }
                            .details { background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 20px 0; }
                            .detail-row { margin: 10px 0; }
                            .footer { color: #888; font-size: 12px; margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; }
                        </style>
                    </head>
                    <body>
                        <div class='email-container'>
                            <div class='header'>
                                <h1>🏆 Congratulations!</h1>
                                <p style='color: #666; margin: 0;'>You've been recognized for your excellence</p>
                            </div>
                            
                            <p>Dear <strong>" . htmlspecialchars($emp_data['name']) . "</strong>,</p>
                            
                            <p>We are pleased to inform you that you have been awarded:</p>
                            
                            <div class='award-type'>" . ucfirst(str_replace('_', ' ', $award_type)) . "</div>
                            
                            <div class='details'>
                                <div class='detail-row'><strong>Award Period:</strong> " . date('F Y', strtotime($award_month)) . "</div>
                                <div class='detail-row'><strong>Absences:</strong> " . $absent_count . "</div>
                                <div class='detail-row'><strong>Lates:</strong> " . $late_count . "</div>
                                <div class='detail-row'><strong>Total Points:</strong> " . $total_points . "</div>
                                " . (!empty($comments) ? "<div class='detail-row'><strong>Comments:</strong> " . htmlspecialchars($comments) . "</div>" : "") . "
                            </div>
                            
                            <p>Your dedication, professionalism, and commitment to excellence have not gone unnoticed. Keep up the outstanding work!</p>
                            
                            <p>Best regards,<br>Management Team<br>El' Dorados Pizza</p>
                            
                            <div class='footer'>
                                <p>This is an automated email from Payroll System. Please do not reply to this email.</p>
                                <p>© " . date('Y') . " El' Dorados Pizza - All Rights Reserved</p>
                            </div>
                        </div>
                    </body>
                    </html>";
                    
                    $headers = "MIME-Version: 1.0\r\n";
                    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                    $headers .= "From: payroll@eldorados.com\r\n";
                    
                    mail($emp_data['email'], $subject, $body, $headers);
                }
                
                header("Location: Award.php?month=" . urlencode($_GET['month'] ?? '') . "&month_display=" . urlencode($award_month_display));
                exit();
            } else {
                $_SESSION['error_msg'] = "Error granting award: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Awards - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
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
        
        .award-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-top: 4px solid #ffc107;
        }
        
        .award-card-title {
            font-size: 20px;
            font-weight: bold;
            color: #001a4d;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .award-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .award-item {
            padding: 12px;
            border-left: 4px solid #ffc107;
            background: #fffbf0;
            margin-bottom: 10px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .employee-name {
            font-weight: bold;
            color: #001a4d;
        }
        
        .employee-details {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .top-performers {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .performer-card {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3);
        }
        
        .rank {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .performer-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .performer-stats {
            font-size: 13px;
            margin-top: 15px;
            text-align: left;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 5px;
        }
        
        .stat-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .category-box {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-top: 4px solid;
        }
        
        .category-box h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .no-absence {
            border-top-color: #28a745;
        }
        
        .no-absence h3 {
            color: #28a745;
        }
        
        .no-late {
            border-top-color: #667eea;
        }
        
        .no-late h3 {
            color: #667eea;
        }
        
        .earliest-bird {
            border-top-color: #ffc107;
        }
        
        .earliest-bird h3 {
            color: #ffc107;
        }
        
        .award-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .btn-grant {
            background: #ffc107;
            color: #333;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .btn-grant:hover {
            background: #ff9800;
        }
        
        .month-filter {
            margin-bottom: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="dashboard-container" style="display: flex; min-height: 100vh; background: #f6f8fc;">
        <!-- Sidebar -->
        <aside style="width: 240px; background: #001a4d; box-shadow: 2px 0 8px rgba(0,0,0,0.04); display: flex; flex-direction: column; align-items: center; padding: 30px 0;">
            <div class="sidebar-logo" style="margin-bottom: 30px;">
                <img src="../img/eldo.jpg" alt="El Dorados Pizza Logo" style="max-width: 120px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); background: #fff; padding: 10px;">
            </div>
            <nav style="width: 100%;">
                <ul style="list-style: none; padding: 0; margin: 0; width: 100%;">
                    <li><a href="dashboard.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Dashboard</a></li>
                    <li><a href="employees.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Employees</a></li>
                    <li><a href="add_employee.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Add Employee</a></li>
                    <li><a href="payroll.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Payroll</a></li>
                    <li><a href="attendance.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Attendance</a></li>
                    <li><a href="history.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">History</a></li>
                    <li><a href="profile.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Profile</a></li>
                    <li><a href="scheduling.php" style="display: block; padding: 12px 30px; color: #fff; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Scheduling</a></li>
                    
                    <li><a href="Award.php" class="active" style="display: block; padding: 12px 30px; color: #001a4d; background: #fff; border-radius: 0 20px 20px 0; border-left: 4px solid #fff; font-weight: bold;">Awards</a></li>
                    
                    <li><a href="../includes/logout.php" class="logout-btn" style="display: block; padding: 12px 30px; color: #dc3545; background: transparent; text-decoration: none; border-left: 4px solid transparent;">Logout</a></li>
                </ul>
            </nav>
        </aside>
        <div class="main-content" style="flex: 1; padding: 40px 40px 40px 0;">
            <div class="header">
                <div>
                    <h1>🏆 Employee Awards & Recognition</h1>
                    <p style="color: #666; font-size: 14px;">Recognize outstanding performers</p>
                </div>
                <div class="user-info">
                    <p style="color: #667eea; font-weight: bold;">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'User'); ?></p>
                </div>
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

            <!-- Month Filter -->
            <div class="month-filter">
                <label style="font-weight: bold;">Filter by Month:</label>
                <input type="month" id="monthFilter" value="<?php echo $award_month_display; ?>" 
                       onchange="location.href='Award.php?month=' + new Date(this.value + '-01').toISOString().split('T')[0].replace(/-\d{2}$/, '-01') + '&month_display=' + this.value">
            </div>

            <!-- Top 3 Performers -->
            <?php if (!empty($top_performers)): ?>
                <div class="top-performers">
                    <?php foreach ($top_performers as $index => $performer): ?>
                        <div class="performer-card">
                            <div class="rank">
                                <?php 
                                    $medals = array('🥇', '🥈', '🥉');
                                    echo $medals[$index] ?? '⭐';
                                ?>
                            </div>
                            <div class="performer-name"><?php echo htmlspecialchars($performer['name']); ?></div>
                            <div style="font-size: 12px; opacity: 0.9;"><?php echo htmlspecialchars($performer['position']); ?></div>
                            <div class="performer-stats">
                                <div class="stat-row">
                                    <span>Present:</span>
                                    <strong><?php echo $performer['present_count']; ?> days</strong>
                                </div>
                                <div class="stat-row">
                                    <span>Absences:</span>
                                    <strong><?php echo $performer['absent_count']; ?></strong>
                                </div>
                                <div class="stat-row">
                                    <span>Lates:</span>
                                    <strong><?php echo $performer['late_count']; ?></strong>
                                </div>
                                <div class="stat-row">
                                    <span>Points:</span>
                                    <strong><?php echo $performer['total_points']; ?></strong>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Award Categories -->
            <div class="category-grid">
                <!-- No Absence Winners -->
                <div class="category-box no-absence">
                    <h3>✓ Perfect Attendance</h3>
                    <p style="color: #666; margin: 0 0 15px 0; font-size: 13px;">Employees with zero absences</p>
                    <?php if (!empty($no_absence_winners)): ?>
                        <ul class="award-list">
                            <?php foreach (array_slice($no_absence_winners, 0, 5) as $emp): ?>
                                <li class="award-item">
                                    <div>
                                        <div class="employee-name"><?php echo htmlspecialchars($emp['name']); ?></div>
                                        <div class="employee-details"><?php echo htmlspecialchars($emp['position']); ?></div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No employees with perfect attendance</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- No Late Winners -->
                <div class="category-box no-late">
                    <h3>⏰ Always On Time</h3>
                    <p style="color: #666; margin: 0 0 15px 0; font-size: 13px;">Employees with zero lates</p>
                    <?php if (!empty($no_late_winners)): ?>
                        <ul class="award-list">
                            <?php foreach (array_slice($no_late_winners, 0, 5) as $emp): ?>
                                <li class="award-item">
                                    <div>
                                        <div class="employee-name"><?php echo htmlspecialchars($emp['name']); ?></div>
                                        <div class="employee-details"><?php echo htmlspecialchars($emp['position']); ?></div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No employees with perfect punctuality</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Earliest Bird Winners (First 3 to Arrive) -->
                <div class="category-box earliest-bird">
                    <h3>🌅 Earliest Bird</h3>
                    <p style="color: #666; margin: 0 0 15px 0; font-size: 13px;">Employees who arrive earliest</p>
                    <?php if (!empty($earliest_bird_winners)): ?>
                        <ul class="award-list">
                            <?php foreach (array_slice($earliest_bird_winners, 0, 5) as $emp): ?>
                                <li class="award-item">
                                    <div>
                                        <div class="employee-name"><?php echo htmlspecialchars($emp['name']); ?></div>
                                        <div class="employee-details">Avg: <?php echo $emp['avg_earliest_time']; ?></div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No attendance data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Grant Award Form -->
            <div class="award-form">
                <h3 style="margin-top: 0; color: #001a4d;">Grant an Award</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="award_employee">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Select Employee:</label>
                            <select name="employee_id" required>
                                <option value="">-- Select Employee --</option>
                                <?php foreach ($employee_stats as $emp): ?>
                                    <option value="<?php echo htmlspecialchars($emp['id']); ?>">
                                        <?php echo htmlspecialchars($emp['name']); ?> - <?php echo htmlspecialchars($emp['position']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Award Type:</label>
                            <select name="award_type" required>
                                <option value="">-- Select Award --</option>
                                <option value="best_performer">🏆 Best Performer</option>
                                <option value="no_absences">✓ Perfect Attendance</option>
                                <option value="no_lates">⏰ Always On Time</option>
                                <option value="earliest_bird">🌅 Earliest Bird</option>
                                <option value="overall_winner">⭐ Overall Winner</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Comments (Optional):</label>
                        <textarea name="comments" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; min-height: 80px;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn-grant">🏆 Grant Award</button>
                </form>
            </div>

            <!-- All Employees Statistics -->
            <div class="card" style="margin-top: 30px;">
                <h2>📊 All Employees Statistics - <?php echo date('F Y', strtotime($award_month)); ?></h2>
                <div class="table-container">
                    <table style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Employee Name</th>
                                <th>Position</th>
                                <th>Present Days</th>
                                <th>Absences</th>
                                <th>Lates</th>
                                <th>Avg Arrival</th>
                                <th>Total Points</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employee_stats as $emp): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($emp['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($emp['position']); ?></td>
                                    <td style="text-align: center; color: #28a745; font-weight: bold;"><?php echo $emp['present_count']; ?></td>
                                    <td style="text-align: center; color: <?php echo ($emp['absent_count'] == 0) ? '#28a745' : '#dc3545'; ?>; font-weight: bold;"><?php echo $emp['absent_count']; ?></td>
                                    <td style="text-align: center; color: <?php echo ($emp['late_count'] == 0) ? '#28a745' : '#ffc107'; ?>; font-weight: bold;"><?php echo $emp['late_count']; ?></td>
                                    <td style="text-align: center;"><?php echo $emp['avg_earliest_time']; ?></td>
                                    <td style="text-align: center; font-weight: bold; color: #667eea;"><?php echo $emp['total_points']; ?></td>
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
