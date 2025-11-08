<?php
require_once 'db/config.php';

$conn = getDBConnection();

// Check orders table structure
$columns_query = "SHOW COLUMNS FROM orders WHERE Field = 'status'";
$columns_result = $conn->query($columns_query);
$status_column = $columns_result->fetch_assoc();

// Check total orders
$count_query = "SELECT COUNT(*) as total FROM orders";
$count_result = $conn->query($count_query);
$total_orders = $count_result->fetch_assoc()['total'];

// Check orders by status
$status_query = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
$status_result = $conn->query($status_query);
$status_counts = [];
while ($row = $status_result->fetch_assoc()) {
    $status_counts[$row['status']] = $row['count'];
}

// Check recent orders
$recent_query = "SELECT id, order_number, status, date FROM orders ORDER BY date DESC LIMIT 5";
$recent_result = $conn->query($recent_query);
$recent_orders = [];
while ($row = $recent_result->fetch_assoc()) {
    $recent_orders[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Status Check</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Database Status Check</h1>
        
        <div class="space-y-4">
            <!-- Status Column Info -->
            <div class="border rounded-lg p-4">
                <h2 class="font-bold mb-2">Orders Table - Status Column</h2>
                <?php if ($status_column): ?>
                    <p class="text-sm"><strong>Type:</strong> <?php echo htmlspecialchars($status_column['Type']); ?></p>
                    <p class="text-sm"><strong>Null:</strong> <?php echo htmlspecialchars($status_column['Null']); ?></p>
                    <p class="text-sm"><strong>Default:</strong> <?php echo htmlspecialchars($status_column['Default'] ?? 'NULL'); ?></p>
                    
                    <?php if (strpos($status_column['Type'], 'pending') !== false): ?>
                        <p class="text-green-600 font-semibold mt-2">✅ 'pending' status is available</p>
                    <?php else: ?>
                        <p class="text-red-600 font-semibold mt-2">❌ 'pending' status is NOT available</p>
                        <p class="text-sm text-gray-600 mt-2">
                            <strong>Action needed:</strong> Run the migration SQL from <code>db/migration_add_pending_status.sql</code>
                        </p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-red-600">Status column not found!</p>
                <?php endif; ?>
            </div>
            
            <!-- Order Counts -->
            <div class="border rounded-lg p-4">
                <h2 class="font-bold mb-2">Order Statistics</h2>
                <p class="text-lg"><strong>Total Orders:</strong> <?php echo $total_orders; ?></p>
                <div class="mt-2">
                    <strong>Orders by Status:</strong>
                    <ul class="list-disc list-inside mt-1">
                        <?php foreach ($status_counts as $status => $count): ?>
                            <li><?php echo htmlspecialchars($status); ?>: <?php echo $count; ?></li>
                        <?php endforeach; ?>
                        <?php if (empty($status_counts)): ?>
                            <li class="text-gray-500">No orders found</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="border rounded-lg p-4">
                <h2 class="font-bold mb-2">Recent Orders (Last 5)</h2>
                <?php if (!empty($recent_orders)): ?>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left p-2">Order #</th>
                                <th class="text-left p-2">Status</th>
                                <th class="text-left p-2">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr class="border-b">
                                    <td class="p-2"><?php echo htmlspecialchars($order['order_number']); ?></td>
                                    <td class="p-2">
                                        <span class="px-2 py-1 rounded text-xs 
                                            <?php echo $order['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                       ($order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                            <?php echo htmlspecialchars($order['status']); ?>
                                        </span>
                                    </td>
                                    <td class="p-2"><?php echo date('Y-m-d H:i:s', strtotime($order['date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-gray-500">No orders found in database</p>
                <?php endif; ?>
            </div>
            
            <!-- Quick Migration -->
            <div class="border rounded-lg p-4 bg-yellow-50">
                <h2 class="font-bold mb-2">Quick Migration</h2>
                <p class="text-sm mb-3">If 'pending' status is not available, click the button below to add it:</p>
                <form method="POST" action="run_migration.php" onsubmit="return confirm('This will modify your database. Continue?');">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        <i class="fas fa-database"></i> Run Migration Now
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mt-6">
            <a href="index.php" class="text-blue-600 hover:underline">← Back to POS</a>
        </div>
    </div>
</body>
</html>

