<?php
$page_title = 'Admin Dashboard';
require_once 'db/config.php';
require_once 'includes/header.php';

// Check if admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$conn = getDBConnection();

// Get date range (default: today)
$date_range = $_GET['date_range'] ?? 'today';
$date_from = '';
$date_to = '';

switch ($date_range) {
    case 'today':
        $date_from = date('Y-m-d');
        $date_to = date('Y-m-d');
        break;
    case 'yesterday':
        $date_from = date('Y-m-d', strtotime('-1 day'));
        $date_to = date('Y-m-d', strtotime('-1 day'));
        break;
    case 'week':
        $date_from = date('Y-m-d', strtotime('-7 days'));
        $date_to = date('Y-m-d');
        break;
    case 'month':
        $date_from = date('Y-m-d', strtotime('-30 days'));
        $date_to = date('Y-m-d');
        break;
    case 'all':
        $date_from = '2000-01-01';
        $date_to = date('Y-m-d');
        break;
}

// Get sales statistics
$stats_query = "SELECT 
    COUNT(*) as total_orders,
    SUM(total) as total_revenue,
    SUM(subtotal) as total_subtotal,
    SUM(delivery_fee) as total_delivery,
    AVG(total) as avg_order
    FROM orders 
    WHERE status = 'completed' 
    AND DATE(date) BETWEEN ? AND ?";
$stats_stmt = $conn->prepare($stats_query);
$stats_stmt->bind_param("ss", $date_from, $date_to);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();
$stats_stmt->close();

// Get top selling products
$top_products_query = "SELECT 
    oi.product_name,
    SUM(oi.quantity) as total_quantity,
    SUM(oi.subtotal) as total_revenue
    FROM order_items oi
    INNER JOIN orders o ON oi.order_id = o.id
    WHERE o.status = 'completed'
    AND DATE(o.date) BETWEEN ? AND ?
    GROUP BY oi.product_name
    ORDER BY total_quantity DESC
    LIMIT 10";
$top_products_stmt = $conn->prepare($top_products_query);
$top_products_stmt->bind_param("ss", $date_from, $date_to);
$top_products_stmt->execute();
$top_products_result = $top_products_stmt->get_result();
$top_products = [];
while ($row = $top_products_result->fetch_assoc()) {
    $top_products[] = $row;
}
$top_products_stmt->close();

// Get sales by payment method
$payment_stats_query = "SELECT 
    payment_method,
    COUNT(*) as count,
    SUM(total) as revenue
    FROM orders
    WHERE status = 'completed'
    AND DATE(date) BETWEEN ? AND ?
    GROUP BY payment_method
    ORDER BY revenue DESC";
$payment_stats_stmt = $conn->prepare($payment_stats_query);
$payment_stats_stmt->bind_param("ss", $date_from, $date_to);
$payment_stats_stmt->execute();
$payment_stats_result = $payment_stats_stmt->get_result();
$payment_stats = [];
while ($row = $payment_stats_result->fetch_assoc()) {
    $payment_stats[] = $row;
}
$payment_stats_stmt->close();

// Get daily sales for chart (last 7 days)
$daily_sales_query = "SELECT 
    DATE(date) as sale_date,
    COUNT(*) as orders,
    SUM(total) as revenue
    FROM orders
    WHERE status = 'completed'
    AND DATE(date) BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND CURDATE()
    GROUP BY DATE(date)
    ORDER BY sale_date ASC";
$daily_sales_result = $conn->query($daily_sales_query);
$daily_sales = [];
while ($row = $daily_sales_result->fetch_assoc()) {
    $daily_sales[] = $row;
}

// Get expenses for the date range
$expenses_total = 0;
$expenses_today = 0;
$expenses_month = 0;

// Check if expenses table exists
$table_check = $conn->query("SHOW TABLES LIKE 'expenses'");
if ($table_check->num_rows > 0) {
    // Total expenses for date range
    $expenses_query = "SELECT SUM(amount) as total FROM expenses WHERE date BETWEEN ? AND ?";
    $expenses_stmt = $conn->prepare($expenses_query);
    $expenses_stmt->bind_param("ss", $date_from, $date_to);
    $expenses_stmt->execute();
    $expenses_result = $expenses_stmt->get_result();
    $expenses_total = $expenses_result->fetch_assoc()['total'] ?? 0;
    $expenses_stmt->close();
    
    // Today's expenses
    $today_expenses_query = "SELECT SUM(amount) as total FROM expenses WHERE date = CURDATE()";
    $today_expenses_result = $conn->query($today_expenses_query);
    $expenses_today = $today_expenses_result->fetch_assoc()['total'] ?? 0;
    
    // This month's expenses
    $month_expenses_query = "SELECT SUM(amount) as total FROM expenses WHERE DATE_FORMAT(date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
    $month_expenses_result = $conn->query($month_expenses_query);
    $expenses_month = $month_expenses_result->fetch_assoc()['total'] ?? 0;
}

$conn->close();
?>

<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Admin Dashboard</h1>
        <div>
            <select id="date-range" onchange="changeDateRange()" 
                    class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="today" <?php echo $date_range === 'today' ? 'selected' : ''; ?>>Today</option>
                <option value="yesterday" <?php echo $date_range === 'yesterday' ? 'selected' : ''; ?>>Yesterday</option>
                <option value="week" <?php echo $date_range === 'week' ? 'selected' : ''; ?>>Last 7 Days</option>
                <option value="month" <?php echo $date_range === 'month' ? 'selected' : ''; ?>>Last 30 Days</option>
                <option value="all" <?php echo $date_range === 'all' ? 'selected' : ''; ?>>All Time</option>
            </select>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Total Revenue</h3>
            <p class="text-3xl font-bold text-blue-600">₱<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Total Orders</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo $stats['total_orders'] ?? 0; ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Average Order</h3>
            <p class="text-3xl font-bold text-purple-600">₱<?php echo number_format($stats['avg_order'] ?? 0, 2); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Delivery Fees</h3>
            <p class="text-3xl font-bold text-orange-600">₱<?php echo number_format($stats['total_delivery'] ?? 0, 2); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Total Expenses</h3>
            <p class="text-3xl font-bold text-red-600">₱<?php echo number_format($expenses_total, 2); ?></p>
            <p class="text-xs text-gray-500 mt-1">
                Today: ₱<?php echo number_format($expenses_today, 2); ?> | 
                Month: ₱<?php echo number_format($expenses_month, 2); ?>
            </p>
        </div>
    </div>
    
    <!-- Net Profit Card -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-md p-6 mb-6 text-white">
        <h3 class="text-sm font-medium mb-2">Net Profit (Revenue - Expenses)</h3>
        <p class="text-4xl font-bold">₱<?php echo number_format(($stats['total_revenue'] ?? 0) - $expenses_total, 2); ?></p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Selling Products -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Top Selling Products</h2>
            <?php if (empty($top_products)): ?>
                <p class="text-gray-500 text-center py-4">No sales data available</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-2 text-left">Product</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Quantity</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_products as $product): ?>
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo htmlspecialchars($product['product_name']); ?></td>
                                    <td class="border border-gray-300 px-4 py-2 text-right"><?php echo $product['total_quantity']; ?></td>
                                    <td class="border border-gray-300 px-4 py-2 text-right">₱<?php echo number_format($product['total_revenue'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Payment Method Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Sales by Payment Method</h2>
            <?php if (empty($payment_stats)): ?>
                <p class="text-gray-500 text-center py-4">No sales data available</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php 
                    $total_payment_revenue = array_sum(array_column($payment_stats, 'revenue'));
                    foreach ($payment_stats as $payment): 
                        $percentage = $total_payment_revenue > 0 ? ($payment['revenue'] / $total_payment_revenue) * 100 : 0;
                    ?>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-medium"><?php echo htmlspecialchars($payment['payment_method']); ?></span>
                                <span class="text-sm text-gray-600">₱<?php echo number_format($payment['revenue'], 2); ?> (<?php echo $payment['count']; ?> orders)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Daily Sales Chart -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h2 class="text-xl font-bold mb-4">Daily Sales (Last 7 Days)</h2>
        <div class="h-64 flex items-end justify-between space-x-2">
            <?php
            $max_revenue = 0;
            foreach ($daily_sales as $day) {
                if ($day['revenue'] > $max_revenue) {
                    $max_revenue = $day['revenue'];
                }
            }
            for ($i = 6; $i >= 0; $i--):
                $date = date('Y-m-d', strtotime("-$i days"));
                $day_data = array_filter($daily_sales, function($d) use ($date) {
                    return $d['sale_date'] === $date;
                });
                $day_data = reset($day_data);
                $revenue = $day_data ? $day_data['revenue'] : 0;
                $height = $max_revenue > 0 ? ($revenue / $max_revenue) * 100 : 0;
            ?>
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-full bg-gray-200 rounded-t" style="height: 200px; position: relative;">
                        <div class="absolute bottom-0 w-full bg-blue-600 rounded-t" style="height: <?php echo $height; ?>%"></div>
                    </div>
                    <p class="text-xs text-gray-600 mt-2"><?php echo date('M d', strtotime($date)); ?></p>
                    <p class="text-xs font-bold text-blue-600 mt-1">₱<?php echo number_format($revenue, 0); ?></p>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<script>
function changeDateRange() {
    const dateRange = document.getElementById('date-range').value;
    window.location.href = 'dashboard.php?date_range=' + dateRange;
}
</script>

<?php require_once 'includes/footer.php'; ?>

