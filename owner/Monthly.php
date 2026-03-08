<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));
require_once '../config.php';

global $conn;

// Get all branches
default_timezone_set('Asia/Manila');
$branches_query = "SELECT DISTINCT branch FROM sales ORDER BY branch ASC";
$branches_result = mysqli_query($conn, $branches_query);
$branches = array();
while ($row = mysqli_fetch_assoc($branches_result)) {
    $branches[] = $row['branch'];
}

// Get selected month or default to current month
default_timezone_set('Asia/Manila');
$selected_month = $_GET['month'] ?? date('Y-m');
$start_date = $selected_month . '-01';
$end_date = date('Y-m-t', strtotime($start_date));

// Fetch total sales per branch for the month
$monthly_income = array();
foreach ($branches as $branch) {
    $query = "SELECT SUM(total_sales) as total FROM sales WHERE branch = '" . mysqli_real_escape_string($conn, $branch) . "' AND date BETWEEN '$start_date' AND '$end_date'";
    $result = mysqli_query($conn, $query);
    $total = mysqli_fetch_assoc($result)['total'] ?? 0;
    $monthly_income[$branch] = $total;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Income by Branch</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .container { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 30px; }
        h1 { color: #001a4d; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #001a4d; color: #fff; }
        tr:last-child td { border-bottom: none; }
        .month-filter { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Monthly Income by Branch</h1>
        <div class="month-filter">
            <form method="GET">
                <label for="month">Select Month:</label>
                <input type="month" id="month" name="month" value="<?php echo htmlspecialchars($selected_month); ?>">
                <button type="submit">Filter</button>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Total Income (₱)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($monthly_income as $branch => $total): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($branch); ?></td>
                        <td><strong>₱<?php echo number_format($total, 2); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
