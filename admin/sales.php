<?php
// This file is deprecated. Daily sales functionality has been removed from the system.
exit('Daily sales functionality has been removed.');
?>
<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN));

global $conn;

// Get all branches

$branches_query = "SELECT branch FROM sales GROUP BY branch ORDER BY branch ASC";
$branches_result = mysqli_query($conn, $branches_query);
$branches = array();

if ($branches_result) {
    while ($row = mysqli_fetch_assoc($branches_result)) {
        $branches[] = $row['branch'];
    }
}

// If no branches from sales table, use default
if (empty($branches)) {
    $branches = array('LABAS', 'Macabling', 'Binan');
}

// Get selected branch (default to first branch)
$selected_branch = $_GET['branch'] ?? $branches[0] ?? 'LABAS';

// Get date range filter
$from_date = $_GET['from_date'] ?? date('Y-m-01');
$to_date = $_GET['to_date'] ?? date('Y-m-d');

// Handle add/update sales
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save_sales') {
    $branch = mysqli_real_escape_string($conn, $_POST['branch'] ?? $selected_branch);
    $sales_date = mysqli_real_escape_string($conn, $_POST['sales_date'] ?? date('Y-m-d'));
    $total_sales = floatval($_POST['total_sales'] ?? 0);
    $cash_payment = floatval($_POST['cash_payment'] ?? 0);
    $card_payment = floatval($_POST['card_payment'] ?? 0);
    $online_payment = floatval($_POST['online_payment'] ?? 0);
    $discounts = floatval($_POST['discounts'] ?? 0);
    $expenses = floatval($_POST['expenses'] ?? 0);
    
    // Calculate net sales and profit
    $net_sales = $total_sales - $discounts;
    $profit = $net_sales - $expenses;
    
    // Check if record exists
    $check_query = "SELECT id FROM sales WHERE branch = '$branch' AND sales_date = '$sales_date'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Update existing record
        $row = mysqli_fetch_assoc($check_result);
        $id = $row['id'];
        
        // Log the change
        $log_query = "INSERT INTO sales_log (sales_id, action, field, old_value, new_value) 
                     VALUES ('$id', 'UPDATE', 'total_sales', '', '$total_sales')";
        mysqli_query($conn, $log_query);
        
        $update_query = "UPDATE sales SET 
                        total_sales = '$total_sales',
                        cash_payment = '$cash_payment',
                        card_payment = '$card_payment',
                        online_payment = '$online_payment',
                        discounts = '$discounts',
                        net_sales = '$net_sales',
                        expenses = '$expenses',
                        profit = '$profit',
                        updated_date = NOW()
                        WHERE id = '$id'";
        
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['success_msg'] = "Sales record updated successfully!";
        } else {
            $_SESSION['error_msg'] = "Error updating sales: " . mysqli_error($conn);
        }
    } else {
        // Insert new record
        $insert_query = "INSERT INTO sales (branch, sales_date, total_sales, cash_payment, card_payment, online_payment, discounts, net_sales, expenses, profit, created_date) 
                        VALUES ('$branch', '$sales_date', '$total_sales', '$cash_payment', '$card_payment', '$online_payment', '$discounts', '$net_sales', '$expenses', '$profit', NOW())";
        
        if (mysqli_query($conn, $insert_query)) {
            $_SESSION['success_msg'] = "Sales record added successfully!";
        } else {
            $_SESSION['error_msg'] = "Error adding sales: " . mysqli_error($conn);
        }
    }
    
    header("Location: sales.php?branch=" . urlencode($branch) . "&from_date=" . urlencode($from_date) . "&to_date=" . urlencode($to_date));
    exit();
}

// Handle delete sales
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_sales') {
    $sales_id = mysqli_real_escape_string($conn, $_POST['sales_id'] ?? '');
    
    if (!empty($sales_id)) {
        $delete_query = "DELETE FROM sales WHERE id = '$sales_id'";
        
        if (mysqli_query($conn, $delete_query)) {
            // Log the deletion
            $log_query = "INSERT INTO sales_log (sales_id, action, field, old_value, new_value) 
                         VALUES ('$sales_id', 'DELETE', 'record', '', '')";
            mysqli_query($conn, $log_query);
            
            $_SESSION['success_msg'] = "Sales record deleted successfully!";
        } else {
            $_SESSION['error_msg'] = "Error deleting sales: " . mysqli_error($conn);
        }
    }
    
    header("Location: sales.php?branch=" . urlencode($selected_branch) . "&from_date=" . urlencode($from_date) . "&to_date=" . urlencode($to_date));
    exit();
}

// Get sales for selected branch and date range
$sales_query = "SELECT * FROM sales WHERE branch = '$selected_branch' AND sales_date BETWEEN '$from_date' AND '$to_date' ORDER BY sales_date DESC, created_date DESC";
$sales_result = mysqli_query($conn, $sales_query);
$branch_sales = array();

if ($sales_result) {
    while ($row = mysqli_fetch_assoc($sales_result)) {
        $branch_sales[] = $row;
    }
}

// Calculate statistics for selected branch
$stats_query = "SELECT 
                COUNT(*) as total_records,
                SUM(total_sales) as sum_total_sales,
                SUM(net_sales) as sum_net_sales,
                SUM(expenses) as sum_expenses,
                SUM(profit) as sum_profit,
                AVG(profit) as avg_profit,
                MAX(profit) as max_profit,
                MIN(profit) as min_profit
                FROM sales 
                WHERE branch = '$selected_branch' AND sales_date BETWEEN '$from_date' AND '$to_date'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Get all branches statistics
$all_branches_stats = array();
foreach ($branches as $branch) {
    $branch_esc = mysqli_real_escape_string($conn, $branch);
    $branch_stats_query = "SELECT 
                    SUM(total_sales) as total_sales,
                    SUM(net_sales) as net_sales,
                    SUM(expenses) as expenses,
                    SUM(profit) as profit,
                    COUNT(*) as records
                    FROM sales 
                    WHERE branch = '$branch_esc' AND sales_date BETWEEN '$from_date' AND '$to_date'";
    $branch_stats_result = mysqli_query($conn, $branch_stats_query);
    $branch_stats_data = mysqli_fetch_assoc($branch_stats_result);
    
    $all_branches_stats[$branch] = array(
        'total_sales' => $branch_stats_data['total_sales'] ?? 0,
        'net_sales' => $branch_stats_data['net_sales'] ?? 0,
        'expenses' => $branch_stats_data['expenses'] ?? 0,
        'profit' => $branch_stats_data['profit'] ?? 0,
        'records' => $branch_stats_data['records'] ?? 0
    );
}

// Get today's sales for the selected branch (for pre-fill form)
$today_query = "SELECT * FROM sales WHERE branch = '$selected_branch' AND sales_date = '" . date('Y-m-d') . "' LIMIT 1";
$today_result = mysqli_query($conn, $today_query);
$today_sales = mysqli_fetch_assoc($today_result);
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
            border-bottom: 2px solid #eee;
        }
        
        .branch-tab {
            padding: 12px 20px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .branch-tab:hover {
            color: #667eea;
        }
        
        .branch-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid;
        }
        
        .stat-card.sales {
            border-left-color: #667eea;
        }
        
        .stat-card.net {
            border-left-color: #28a745;
        }
        
        .stat-card.expenses {
            border-left-color: #dc3545;
        }
        
        .stat-card.profit {
            border-left-color: #ffc107;
        }
        
        .stat-label {
            color: #999;
            font-size: 13px;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-weight: bold;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #001a4d;
        }
        
        .sales-form {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-top: 4px solid #667eea;
            margin-bottom: 30px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        .form-section-title {
            color: #667eea;
            font-weight: bold;
            font-size: 14px;
            margin-top: 20px;
            margin-bottom: 15px;
            text-transform: uppercase;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .btn-submit {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .btn-submit:hover {
            background: #5568d3;
        }
        
        .sales-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-top: 30px;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
            border-bottom: 2px solid #ddd;
        }
        
        th {
            padding: 15px;
            text-align: left;
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        tbody tr:hover {
            background: #f9f9f9;
        }
        
        .profit-positive {
            color: #28a745;
            font-weight: bold;
        }
        
        .profit-negative {
            color: #dc3545;
            font-weight: bold;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .filter-section {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 5px;
        }
        
        .filter-group input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .btn-filter {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .btn-filter:hover {
            background: #5568d3;
        }
        
        .comparison-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
        
        .comparison-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .comparison-card h3 {
            margin: 0 0 15px 0;
            color: #667eea;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .comparison-stat {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .comparison-stat span:first-child {
            color: #666;
            font-size: 13px;
        }
        
        .comparison-stat span:last-child {
            font-weight: bold;
            color: #001a4d;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }
        
        .modal.show {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 400px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #001a4d;
        }
        
        .modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }
        
        .btn-cancel {
            background: #ddd;
            color: #333;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-confirm {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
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
                    <li><a href="scheduling.php">Scheduling</a></li>
                    
                    <li><a href="Award.php">Awards</a></li>
                    <li><a href="sales.php" class="active">Daily Sales</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        <div class="main-content">
            <div class="header">
                <div>
                    <h1>💰 Daily Sales Management</h1>
                    <p style="color: #666; font-size: 14px;">Track and manage daily sales across branches</p>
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

            <!-- Branch Tabs -->
            <div class="branch-tabs">
                <?php foreach ($branches as $branch): ?>
                    <button class="branch-tab <?php echo ($branch === $selected_branch) ? 'active' : ''; ?>" 
                            onclick="location.href='sales.php?branch=<?php echo urlencode($branch); ?>&from_date=<?php echo urlencode($from_date); ?>&to_date=<?php echo urlencode($to_date); ?>'">
                        📍 <?php echo htmlspecialchars($branch); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label>From Date:</label>
                    <input type="date" id="fromDate" value="<?php echo htmlspecialchars($from_date); ?>">
                </div>
                <div class="filter-group">
                    <label>To Date:</label>
                    <input type="date" id="toDate" value="<?php echo htmlspecialchars($to_date); ?>">
                </div>
                <button class="btn-filter" onclick="applyFilter()">🔍 Filter</button>
            </div>

            <!-- Statistics for Selected Branch -->
            <div class="stats-grid">
                <div class="stat-card sales">
                    <div class="stat-label">Total Sales</div>
                    <div class="stat-value">₱<?php echo number_format($stats['sum_total_sales'] ?? 0, 2); ?></div>
                </div>
                <div class="stat-card net">
                    <div class="stat-label">Net Sales</div>
                    <div class="stat-value">₱<?php echo number_format($stats['sum_net_sales'] ?? 0, 2); ?></div>
                </div>
                <div class="stat-card expenses">
                    <div class="stat-label">Total Expenses</div>
                    <div class="stat-value">₱<?php echo number_format($stats['sum_expenses'] ?? 0, 2); ?></div>
                </div>
                <div class="stat-card profit">
                    <div class="stat-label">Total Profit</div>
                    <div class="stat-value <?php echo (($stats['sum_profit'] ?? 0) >= 0) ? 'profit-positive' : 'profit-negative'; ?>">
                        ₱<?php echo number_format($stats['sum_profit'] ?? 0, 2); ?>
                    </div>
                </div>
            </div>

            <!-- Add/Update Sales Form -->
            <div class="sales-form">
                <h2 style="margin-top: 0; color: #001a4d;">Enter Sales for <?php echo htmlspecialchars($selected_branch); ?> - <?php echo date('Y-m-d'); ?></h2>
                <form method="POST">
                    <input type="hidden" name="action" value="save_sales">
                    <input type="hidden" name="branch" value="<?php echo htmlspecialchars($selected_branch); ?>">
                    <input type="hidden" name="sales_date" value="<?php echo date('Y-m-d'); ?>">
                    
                    <div class="form-section-title">Sales Information</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Total Sales (₱):</label>
                            <input type="number" name="total_sales" step="0.01" value="<?php echo htmlspecialchars($today_sales['total_sales'] ?? '0.00'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Discounts (₱):</label>
                            <input type="number" name="discounts" step="0.01" value="<?php echo htmlspecialchars($today_sales['discounts'] ?? '0.00'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Expenses (₱):</label>
                            <input type="number" name="expenses" step="0.01" value="<?php echo htmlspecialchars($today_sales['expenses'] ?? '0.00'); ?>">
                        </div>
                    </div>
                    
                    <div class="form-section-title">Payment Breakdown</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Cash Payment (₱):</label>
                            <input type="number" name="cash_payment" step="0.01" value="<?php echo htmlspecialchars($today_sales['cash_payment'] ?? '0.00'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Card Payment (₱):</label>
                            <input type="number" name="card_payment" step="0.01" value="<?php echo htmlspecialchars($today_sales['card_payment'] ?? '0.00'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Online Payment (₱):</label>
                            <input type="number" name="online_payment" step="0.01" value="<?php echo htmlspecialchars($today_sales['online_payment'] ?? '0.00'); ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">💾 Save Sales Record</button>
                </form>
            </div>

            <!-- Sales History for Selected Branch -->
            <div class="sales-table">
                <div style="padding: 20px; background: #f8f9fa; border-bottom: 1px solid #ddd;">
                    <h2 style="margin: 0; color: #001a4d;">Sales History - <?php echo htmlspecialchars($selected_branch); ?></h2>
                </div>
                <div class="table-container">
                    <?php if (!empty($branch_sales)): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Total Sales</th>
                                    <th>Discounts</th>
                                    <th>Net Sales</th>
                                    <th>Expenses</th>
                                    <th>Profit</th>
                                    <th>Cash</th>
                                    <th>Card</th>
                                    <th>Online</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($branch_sales as $sale): ?>
                                    <tr>
                                        <td><strong><?php echo date('M d, Y', strtotime($sale['sales_date'])); ?></strong></td>
                                        <td>₱<?php echo number_format($sale['total_sales'], 2); ?></td>
                                        <td>₱<?php echo number_format($sale['discounts'], 2); ?></td>
                                        <td>₱<?php echo number_format($sale['net_sales'], 2); ?></td>
                                        <td>₱<?php echo number_format($sale['expenses'], 2); ?></td>
                                        <td class="<?php echo ($sale['profit'] >= 0) ? 'profit-positive' : 'profit-negative'; ?>">
                                            ₱<?php echo number_format($sale['profit'], 2); ?>
                                        </td>
                                        <td>₱<?php echo number_format($sale['cash_payment'], 2); ?></td>
                                        <td>₱<?php echo number_format($sale['card_payment'], 2); ?></td>
                                        <td>₱<?php echo number_format($sale['online_payment'], 2); ?></td>
                                        <td>
                                            <button class="btn-delete" onclick="deleteConfirm(<?php echo htmlspecialchars($sale['id']); ?>)">🗑️ Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div style="padding: 40px; text-align: center; color: #999;">
                            <p>No sales records found for <?php echo htmlspecialchars($selected_branch); ?> in the selected date range.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- All Branches Comparison -->
            <h2 style="margin-top: 40px; margin-bottom: 20px; color: #001a4d;">📊 All Branches Comparison</h2>
            <div class="comparison-grid">
                <?php foreach ($all_branches_stats as $branch => $branch_data): ?>
                    <div class="comparison-card">
                        <h3>📍 <?php echo htmlspecialchars($branch); ?></h3>
                        <div class="comparison-stat">
                            <span>Total Sales:</span>
                            <span>₱<?php echo number_format($branch_data['total_sales'], 2); ?></span>
                        </div>
                        <div class="comparison-stat">
                            <span>Net Sales:</span>
                            <span>₱<?php echo number_format($branch_data['net_sales'], 2); ?></span>
                        </div>
                        <div class="comparison-stat">
                            <span>Expenses:</span>
                            <span>₱<?php echo number_format($branch_data['expenses'], 2); ?></span>
                        </div>
                        <div class="comparison-stat">
                            <span>Total Profit:</span>
                            <span class="<?php echo ($branch_data['profit'] >= 0) ? 'profit-positive' : 'profit-negative'; ?>">
                                ₱<?php echo number_format($branch_data['profit'], 2); ?>
                            </span>
                        </div>
                        <div class="comparison-stat">
                            <span>Records:</span>
                            <span><?php echo $branch_data['records']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">Confirm Delete</div>
            <p>Are you sure you want to delete this sales record? This action cannot be undone.</p>
            <div class="modal-buttons">
                <button class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button class="btn-confirm" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>

    <script>
        let deleteId = null;
        
        function deleteConfirm(id) {
            deleteId = id;
            document.getElementById('deleteModal').classList.add('show');
        }
        
        function closeModal() {
            document.getElementById('deleteModal').classList.remove('show');
        }
        
        function confirmDelete() {
            if (deleteId) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete_sales"><input type="hidden" name="sales_id" value="' + deleteId + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function applyFilter() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const branch = '<?php echo urlencode($selected_branch); ?>';
            window.location.href =`sales.php?branch=${branch}&from_date=${fromDate}&to_date=${toDate}`;
        }
    </script>
</body>
</html>
