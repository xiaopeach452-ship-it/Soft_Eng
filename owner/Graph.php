<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));
require_once '../config.php';

global $conn;

default_timezone_set('Asia/Manila');

// Get sales data for graph
$group = $_GET['group'] ?? 'day'; // day, month, year
$labels = [];
$data = [];

if ($group === 'year') {
    $query = "SELECT YEAR(date) as label, SUM(total_sales) as total FROM sales GROUP BY YEAR(date) ORDER BY YEAR(date)";
} elseif ($group === 'month') {
    $query = "SELECT DATE_FORMAT(date, '%Y-%m') as label, SUM(total_sales) as total FROM sales GROUP BY DATE_FORMAT(date, '%Y-%m') ORDER BY DATE_FORMAT(date, '%Y-%m')";
} else {
    $query = "SELECT DATE(date) as label, SUM(total_sales) as total FROM sales GROUP BY DATE(date) ORDER BY DATE(date)";
}

$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['label'];
    $data[] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Graph</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .container { max-width: 800px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 30px; }
        h1 { color: #001a4d; }
        .group-btns { margin-bottom: 20px; }
        .group-btns a { margin-right: 10px; padding: 8px 16px; background: #001a4d; color: #fff; border-radius: 4px; text-decoration: none; font-weight: bold; }
        .group-btns a.active { background: #ffc107; color: #001a4d; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sales Bar Graph</h1>
        <div class="group-btns">
            <a href="?group=day" class="<?php echo $group==='day'?'active':''; ?>">By Day</a>
            <a href="?group=month" class="<?php echo $group==='month'?'active':''; ?>">By Month</a>
            <a href="?group=year" class="<?php echo $group==='year'?'active':''; ?>">By Year</a>
        </div>
        <canvas id="salesChart" height="120"></canvas>
    </div>
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Total Sales (₱)',
                    data: <?php echo json_encode($data); ?>,
                    backgroundColor: '#001a4d',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: false }
                },
                scales: {
                    x: { title: { display: true, text: '<?php echo ucfirst($group); ?>' } },
                    y: { title: { display: true, text: 'Sales (₱)' }, beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>
