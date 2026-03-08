<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_EMPLOYEE));

global $conn;
$employee_id = $_SESSION['user_id'];

// Define shift times
$shifts = array(
    'Morning' => array('start' => '06:00', 'end' => '14:00', 'color' => '#ffc107'),
    'Afternoon' => array('start' => '14:00', 'end' => '22:00', 'color' => '#667eea'),
    'Night' => array('start' => '22:00', 'end' => '06:00', 'color' => '#28a745')
);

// Get month filter
$month = $_GET['month'] ?? date('Y-m');

// Get my schedules
$schedules_query = "SELECT * FROM schedules WHERE employee_id = '$employee_id' AND DATE_FORMAT(date, '%Y-%m') = '$month' ORDER BY date ASC";
$schedules_result = mysqli_query($conn, $schedules_query);

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_schedules,
    COUNT(CASE WHEN shift = 'Morning' THEN 1 END) as morning_shifts,
    COUNT(CASE WHEN shift = 'Afternoon' THEN 1 END) as afternoon_shifts,
    COUNT(CASE WHEN shift = 'Night' THEN 1 END) as night_shifts
    FROM schedules WHERE employee_id = '$employee_id' AND DATE_FORMAT(date, '%Y-%m') = '$month'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$current_page = 'scheduling';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule - Payroll System</title>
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
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="scheduling.php" class="active">My Schedule</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>My Work Schedule</h1>
            </div>

            <!-- Schedule Statistics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="text-align: center; border-left: 4px solid #667eea;">
                    <h3 style="color: #666; margin-bottom: 10px; font-size: 0.9rem;">Total Shifts</h3>
                    <div style="font-size: 28px; color: #667eea; font-weight: bold;">
                        <?php echo $stats['total_schedules'] ?? 0; ?>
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

            <div class="card">
                <h2>📅 Schedule for <?php echo date('F Y', strtotime($month . '-01')); ?></h2>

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
                                <th>Shift</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($schedules_result && mysqli_num_rows($schedules_result) > 0):
                                    while ($schedule = mysqli_fetch_assoc($schedules_result)):
                                        $start = strtotime($schedule['shift_start']);
                                        $end = strtotime($schedule['shift_end']);
                                        if ($end < $start) {
                                            $end += 86400; // Add 24 hours for night shift
                                        }
                                        $duration = floor(($end - $start) / 3600);
                            ?>
                                <tr>
                                    <td><strong><?php echo date('M d, Y', strtotime($schedule['date'])); ?></strong></td>
                                    <td><?php echo date('l', strtotime($schedule['date'])); ?></td>
                                    <td style="background: <?php echo $shifts[$schedule['shift']]['color'] ?? '#f0f0f0'; ?>; color: white; border-radius: 4px; padding: 8px; font-weight: bold; text-align: center;">
                                        <?php echo htmlspecialchars($schedule['shift']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($schedule['shift_start']); ?></td>
                                    <td><?php echo htmlspecialchars($schedule['shift_end']); ?></td>
                                    <td><?php echo $duration; ?> hours</td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #666; padding: 20px;">
                                        No schedules for <?php echo date('F Y', strtotime($month . '-01')); ?>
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
            window.location.href = 'scheduling.php?month=' + month;
        }
    </script>
</body>
</html>
