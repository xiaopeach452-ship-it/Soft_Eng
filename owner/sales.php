<?php
// This file is deprecated. Daily sales functionality has been removed from the system.
exit('Daily sales functionality has been removed.');

?>
<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));

global $conn;

// Handle sales entry creation/update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add_sales') {
        $branch = $_POST['branch'] ?? '';
        $sales_date = $_POST['sales_date'] ?? '';
        $total_sales = $_POST['total_sales'] ?? 0;
        $cash_payment = $_POST['cash_payment'] ?? 0;
        $card_payment = $_POST['card_payment'] ?? 0;
        $online_payment = $_POST['online_payment'] ?? 0;
        $discounts = $_POST['discounts'] ?? 0;
        $expenses = $_POST['expenses'] ?? 0;
        $notes = $_POST['notes'] ?? '';
        
        // Validate
        if (empty($branch) || empty($sales_date) || $total_sales < 0) {
            $_SESSION['error_msg'] = "Invalid input data.";
        } else {
            // Calculate net sales and profit
            $net_sales = $total_sales - $discounts;
            $profit = $net_sales - $expenses;
            
            $branch = mysqli_real_escape_string($conn, $branch);
            $sales_date = mysqli_real_escape_string($conn, $sales_date);
            $notes = mysqli_real_escape_string($conn, $notes);
            $recorded_by = $_SESSION['user_id'];
            
            // Check if record exists for this date/branch
            $check_query = "SELECT id FROM sales WHERE branch = '$branch' AND sales_date = '$sales_date'";
            $check_result = mysqli_query($conn, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                // Update existing record
                $sales_id = mysqli_fetch_assoc($check_result)['id'];
                $update_query = "UPDATE sales SET 
                                total_sales = '$total_sales',
                                cash_payment = '$cash_payment',
                                card_payment = '$card_payment',
                                online_payment = '$online_payment',
                                discounts = '$discounts',
                                net_sales = '$net_sales',
                                expenses = '$expenses',
                                profit = '$profit',
                                notes = '$notes',
                                recorded_by = '$recorded_by',
                                updated_at = NOW()
                                WHERE id = '$sales_id'";
                
                if (mysqli_query($conn, $update_query)) {
                    $_SESSION['success_msg'] = "Sales record updated successfully for $branch on $sales_date.";
                } else {
                    $_SESSION['error_msg'] = "Error updating sales: " . mysqli_error($conn);
                }
            } else {
                // Insert new record
                $insert_query = "INSERT INTO sales 
                               (branch, sales_date, total_sales, cash_payment, card_payment, online_payment, discounts, net_sales, expenses, profit, notes, recorded_by)
                               VALUES ('$branch', '$sales_date', '$total_sales', '$cash_payment', '$card_payment', '$online_payment', '$discounts', '$net_sales', '$expenses', '$profit', '$notes', '$recorded_by')";
                
                if (mysqli_query($conn, $insert_query)) {
                    $_SESSION['success_msg'] = "Sales record added successfully for $branch on $sales_date.";
                } else {
                    $_SESSION['error_msg'] = "Error adding sales: " . mysqli_error($conn);
                }
            }
            
            header("Location: sales.php?branch=" . urlencode($_POST['branch'] ?? ''));
            exit();
        }
    } elseif ($_POST['action'] == 'delete_sales') {
        $sales_id = $_POST['sales_id'] ?? '';
        if (!empty($sales_id)) {
            $delete_query = "DELETE FROM sales WHERE id = '$sales_id'";
            if (mysqli_query($conn, $delete_query)) {
                $_SESSION['success_msg'] = "Sales record deleted successfully.";
            } else {
                $_SESSION['error_msg'] = "Error deleting sales: " . mysqli_error($conn);
            }
        }
    }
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
    $branches = array('LABAS', 'Macabling', 'Binan');
}

// Get selected branch
$selected_branch = $_GET['branch'] ?? $branches[0] ?? 'LABAS';
$selected_branch = mysqli_real_escape_string($conn, $selected_branch);

// Get date filters
$from_date = $_GET['from_date'] ?? date('Y-m-01');
$to_date = $_GET['to_date'] ?? date('Y-m-d');

// Get sales for selected branch and date range
$sales_query = "SELECT * FROM sales WHERE branch = '$selected_branch' AND sales_date BETWEEN '$from_date' AND '$to_date' ORDER BY sales_date DESC";
$sales_result = mysqli_query($conn, $sales_query);
$sales_records = array();
if ($sales_result) {
    while ($row = mysqli_fetch_assoc($sales_result)) {
        $sales_records[] = $row;
    }
}

// Get statistics for selected branch
$stats_query = "SELECT 
    COUNT(*) as total_records,
    SUM(total_sales) as total_sales,
    SUM(net_sales) as net_sales,
    SUM(expenses) as total_expenses,
    SUM(profit) as total_profit,
    AVG(profit) as avg_profit,
    MAX(profit) as max_profit,
    MIN(profit) as min_profit
    FROM sales WHERE branch = '$selected_branch' AND sales_date BETWEEN '$from_date' AND '$to_date'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Get all branches stats for comparison
$all_branches_stats = array();
foreach ($branches as $branch) {
    $branch_escaped = mysqli_real_escape_string($conn, $branch);
    $branch_stats_query = "SELECT 
        '$branch' as branch_name,
        COUNT(*) as records,
        SUM(total_sales) as total,
        SUM(profit) as profit
        FROM sales WHERE branch = '$branch_escaped' AND sales_date BETWEEN '$from_date' AND '$to_date'";
    
    $branch_stats_result = mysqli_query($conn, $branch_stats_query);
    $all_branches_stats[] = mysqli_fetch_assoc($branch_stats_result);
}

// Check for today's data
$today = date('Y-m-d');
$today_query = "SELECT * FROM sales WHERE sales_date = '$today' AND branch = '$selected_branch'";
$today_result = mysqli_query($conn, $today_query);
$today_data = mysqli_fetch_assoc($today_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Sales - Payroll System</title>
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
        
        .sales-form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .stat-label {
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #001a4d;
        }
        
        .stat-card-success {
            border-left: 4px solid #28a745;
        }
        
        .stat-card-primary {
            border-left: 4px solid #667eea;
        }
        
        .stat-card-warning {
            border-left: 4px solid #ffc107;
        }
        
        .stat-card-danger {
            border-left: 4px solid #dc3545;
        }
        
        .sale-record {
            background: white;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .sale-record-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        
        .sale-date {
            font-size: 18px;
            font-weight: bold;
            color: #001a4d;
        }
        
        .sale-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
            margin: 10px 0;
        }
        
        .sale-detail-item {
            background: #f9f9f9;
            padding: 8px;
            border-radius: 4px;
            font-size: 13px;
        }
        
        .sale-detail-label {
            color: #666;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
        }
        
        .sale-detail-value {
            font-size: 14px;
            font-weight: bold;
            color: #001a4d;
            margin-top: 3px;
        }
        
        .profit-positive {
            color: #28a745;
        }
        
        .profit-negative {
            color: #dc3545;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .branches-comparison {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
            margin-bottom: 30px;
        }
        
        .branch-summary {
            background: linear-gradient(135deg, #667eea 0%, #667eea 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .branch-summary-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .branch-summary-stat {
            margin: 8px 0;
            font-size: 13px;
            opacity: 0.9;
        }
        
        .branch-summary-value {
            font-size: 18px;
            font-weight: bold;
        }
        
        .filter-section {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .no-records {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-logo">
                <h2>💰 Sales Tracker</h2>
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="sales.php" class="active">Sales</a></li>
                    <li><a href="scheduling.php">Scheduling</a></li>
                    <li><a href="Leave.php">Leave Requests</a></li>
                    <li><a href="Award.php">Awards</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div>
                    <h1>💰 Daily Sales Tracker</h1>
                    <p style="color: #666; font-size: 14px;">Manage sales across all branches with auto-calculations</p>
                </div>
                <div class="user-info">
                    <p style="color: #667eea; font-weight: bold;">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Owner'); ?></p>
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

            <!-- Branch Tabs -->
            <div class="branch-tabs">
                <?php foreach ($branches as $branch): ?>
                    <button class="branch-tab <?php echo ($selected_branch == $branch) ? 'active' : ''; ?>" 
                            onclick="location.href='sales.php?branch=' + encodeURIComponent('<?php echo htmlspecialchars($branch); ?>')">
                        📍 <?php echo htmlspecialchars($branch); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Add/Update Sales Form -->
            <div class="sales-form">
                <h3 style="margin-top: 0; color: #001a4d;">
                    <?php echo $today_data ? '📝 Update Today\'s Sales' : '➕ Add New Sales Record'; ?>
                </h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_sales">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Branch:</label>
                            <input type="text" value="<?php echo htmlspecialchars($selected_branch); ?>" disabled style="background: #f0f0f0;">
                        </div>
                        
                        <div class="form-group">
                            <label>Date:</label>
                            <input type="date" name="sales_date" value="<?php echo $today_data ? $today_data['sales_date'] : date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Total Sales (₱):</label>
                            <input type="number" name="total_sales" value="<?php echo $today_data ? $today_data['total_sales'] : ''; ?>" step="0.01" required>
                        </div>
                    </div>
                    
                    <h4 style="color: #001a4d; margin: 20px 0 10px 0;">Payment Breakdown</h4>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Cash Payment (₱):</label>
                            <input type="number" name="cash_payment" value="<?php echo $today_data ? $today_data['cash_payment'] : ''; ?>" step="0.01">
                        </div>
                        
                        <div class="form-group">
                            <label>Card Payment (₱):</label>
                            <input type="number" name="card_payment" value="<?php echo $today_data ? $today_data['card_payment'] : ''; ?>" step="0.01">
                        </div>
                        
                        <div class="form-group">
                            <label>Online Payment (₱):</label>
                            <input type="number" name="online_payment" value="<?php echo $today_data ? $today_data['online_payment'] : ''; ?>" step="0.01">
                        </div>
                    </div>
                    
                    <h4 style="color: #001a4d; margin: 20px 0 10px 0;">Deductions & Costs</h4>
                    <div class="form-row-2">
                        <div class="form-group">
                            <label>Discounts (₱):</label>
                            <input type="number" name="discounts" value="<?php echo $today_data ? $today_data['discounts'] : ''; ?>" step="0.01">
                        </div>
                        
                        <div class="form-group">
                            <label>Expenses (₱):</label>
                            <input type="number" name="expenses" value="<?php echo $today_data ? $today_data['expenses'] : ''; ?>" step="0.01">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Notes:</label>
                        <input type="hidden" name="branch" value="<?php echo htmlspecialchars($selected_branch); ?>">
                        <textarea name="notes" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; min-height: 60px;"><?php echo $today_data ? htmlspecialchars($today_data['notes']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn" style="width: auto; padding: 10px 30px; background: #28a745;">💾 Save Sales Record</button>
                </form>
                <p style="color: #666; font-size: 12px; margin-top: 10px;">
                    ℹ️ Net Sales = Total Sales - Discounts | Profit = Net Sales - Expenses (Auto-calculated)
                </p>
            </div>

            <!-- Statistics for Selected Branch -->
            <?php if ($stats['total_records'] > 0): ?>
                <div class="stats-grid">
                    <div class="stat-card stat-card-primary">
                        <div class="stat-label">Total Sales</div>
                        <div class="stat-value">₱<?php echo number_format($stats['total_sales'] ?? 0, 2); ?></div>
                    </div>
                    <div class="stat-card stat-card-primary">
                        <div class="stat-label">Net Sales</div>
                        <div class="stat-value">₱<?php echo number_format($stats['net_sales'] ?? 0, 2); ?></div>
                    </div>
                    <div class="stat-card stat-card-warning">
                        <div class="stat-label">Total Expenses</div>
                        <div class="stat-value">₱<?php echo number_format($stats['total_expenses'] ?? 0, 2); ?></div>
                    </div>
                    <div class="stat-card stat-card-success">
                        <div class="stat-label">Total Profit</div>
                        <div class="stat-value <?php echo ($stats['total_profit'] >= 0) ? 'profit-positive' : 'profit-negative'; ?>">
                            ₱<?php echo number_format($stats['total_profit'] ?? 0, 2); ?>
                        </div>
                    </div>
                    <div class="stat-card stat-card-success">
                        <div class="stat-label">Average Profit</div>
                        <div class="stat-value <?php echo ($stats['avg_profit'] >= 0) ? 'profit-positive' : 'profit-negative'; ?>">
                            ₱<?php echo number_format($stats['avg_profit'] ?? 0, 2); ?>
                        </div>
                    </div>
                    <div class="stat-card stat-card-danger">
                        <div class="stat-label">Records</div>
                        <div class="stat-value"><?php echo $stats['total_records']; ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Date Range Filter -->
            <div class="filter-section">
                <div class="form-group">
                    <label>From Date:</label>
                    <input type="date" id="fromDate" value="<?php echo $from_date; ?>" onchange="applyFilter()">
                </div>
                <div class="form-group">
                    <label>To Date:</label>
                    <input type="date" id="toDate" value="<?php echo $to_date; ?>" onchange="applyFilter()">
                </div>
                <div></div>
                <button onclick="window.print()" class="btn" style="width: auto;">📄 Print</button>
            </div>

            <!-- Sales Records -->
            <div class="card">
                <h2>📊 Sales Records - <?php echo htmlspecialchars($selected_branch); ?></h2>
                
                <?php if (!empty($sales_records)): ?>
                    <div style="margin-top: 20px;">
                        <?php foreach ($sales_records as $sale): ?>
                            <div class="sale-record">
                                <div class="sale-record-header">
                                    <div class="sale-date">
                                        📅 <?php echo date('M d, Y (l)', strtotime($sale['sales_date'])); ?>
                                    </div>
                                    <form method="POST" style="margin: 0;">
                                        <input type="hidden" name="action" value="delete_sales">
                                        <input type="hidden" name="sales_id" value="<?php echo $sale['id']; ?>">
                                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this record?')">🗑️ Delete</button>
                                    </form>
                                </div>
                                
                                <div class="sale-details">
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Total Sales</div>
                                        <div class="sale-detail-value">₱<?php echo number_format($sale['total_sales'], 2); ?></div>
                                    </div>
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Cash</div>
                                        <div class="sale-detail-value">₱<?php echo number_format($sale['cash_payment'], 2); ?></div>
                                    </div>
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Card</div>
                                        <div class="sale-detail-value">₱<?php echo number_format($sale['card_payment'], 2); ?></div>
                                    </div>
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Online</div>
                                        <div class="sale-detail-value">₱<?php echo number_format($sale['online_payment'], 2); ?></div>
                                    </div>
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Discounts</div>
                                        <div class="sale-detail-value">-₱<?php echo number_format($sale['discounts'], 2); ?></div>
                                    </div>
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Net Sales</div>
                                        <div class="sale-detail-value">₱<?php echo number_format($sale['net_sales'], 2); ?></div>
                                    </div>
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Expenses</div>
                                        <div class="sale-detail-value">₱<?php echo number_format($sale['expenses'], 2); ?></div>
                                    </div>
                                    <div class="sale-detail-item">
                                        <div class="sale-detail-label">Profit</div>
                                        <div class="sale-detail-value <?php echo ($sale['profit'] >= 0) ? 'profit-positive' : 'profit-negative'; ?>">
                                            ₱<?php echo number_format($sale['profit'], 2); ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if (!empty($sale['notes'])): ?>
                                    <div style="background: #f9f9f9; padding: 10px; border-radius: 4px; margin-top: 10px; font-size: 12px; color: #666;">
                                        <strong>Notes:</strong> <?php echo htmlspecialchars($sale['notes']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-records">
                        <p style="font-size: 40px; margin-bottom: 10px;">📭</p>
                        <p>No sales records found for this period and branch.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Branches Comparison -->
            <div style="margin-top: 30px;">
                <h2>📊 All Branches Comparison</h2>
                <div class="branches-comparison">
                    <?php foreach ($all_branches_stats as $branch_stat): ?>
                        <?php if ($branch_stat['records'] > 0): ?>
                            <div class="branch-summary" style="background: linear-gradient(135deg, #667eea 0%, #667eea 100%);">
                                <div class="branch-summary-name"><?php echo htmlspecialchars($branch_stat['branch_name']); ?></div>
                                <div class="branch-summary-stat">Total: <span class="branch-summary-value">₱<?php echo number_format($branch_stat['total'] ?? 0, 2); ?></span></div>
                                <div class="branch-summary-stat" style="<?php echo ($branch_stat['profit'] >= 0) ? 'color: #28a745;' : 'color: #ff9800;'; ?>">
                                    Profit: <span class="branch-summary-value">₱<?php echo number_format($branch_stat['profit'] ?? 0, 2); ?></span>
                                </div>
                                <div class="branch-summary-stat">Records: <span class="branch-summary-value"><?php echo $branch_stat['records']; ?></span></div>
                            </div>
                        <?php else: ?>
                            <div class="branch-summary" style="background: linear-gradient(135deg, #ccc 0%, #999 100%); opacity: 0.6;">
                                <div class="branch-summary-name"><?php echo htmlspecialchars($branch_stat['branch_name']); ?></div>
                                <div class="branch-summary-stat">No data available</div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Info Box -->
            <div style="background: #e3f2fd; border-left: 4px solid #1976d2; padding: 20px; border-radius: 5px; margin-top: 30px;">
                <h4 style="color: #1565c0; margin-top: 0;">ℹ️ Sales System Features</h4>
                <ul style="color: #333; margin: 10px 0; padding-left: 20px;">
                    <li>Track daily sales for each branch separately</li>
                    <li>Automatic calculation of Net Sales (Total Sales - Discounts)</li>
                    <li>Automatic calculation of Profit (Net Sales - Expenses)</li>
                    <li>Support for multiple payment methods (Cash, Card, Online)</li>
                    <li>Payment breakdown tracking</li>
                    <li>Add notes for each sales record</li>
                    <li>Update existing records for the same date/branch</li>
                    <li>View all branches comparison summary</li>
                    <li>Filter by date range</li>
                    <li>Print functionality for reports</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function applyFilter() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const branch = '<?php echo htmlspecialchars($selected_branch); ?>';
            
            let url = 'sales.php?branch=' + encodeURIComponent(branch) + '&from_date=' + fromDate + '&to_date=' + toDate;
            window.location.href = url;
        }
    </script>
</body>
</html>
