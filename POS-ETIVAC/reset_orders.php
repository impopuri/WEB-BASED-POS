<?php
require_once 'db/config.php';

// Security: Only allow if accessed directly (you can add password protection later)
$conn = getDBConnection();

// Check if confirmed
$confirmed = isset($_GET['confirm']) && $_GET['confirm'] === 'yes';

if ($confirmed) {
    // Disable foreign key checks temporarily
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");
    
    // Delete all order items (though CASCADE should handle this)
    $conn->query("DELETE FROM order_items");
    
    // Delete all orders
    $conn->query("DELETE FROM orders");
    
    // Reset AUTO_INCREMENT counters
    $conn->query("ALTER TABLE order_items AUTO_INCREMENT = 1");
    $conn->query("ALTER TABLE orders AUTO_INCREMENT = 1");
    
    // Re-enable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    
    $success = true;
    $message = "All orders data has been successfully reset!";
} else {
    $success = false;
    $message = "";
}

// Get current order count
$count_result = $conn->query("SELECT COUNT(*) as total FROM orders");
$order_count = $count_result->fetch_assoc()['total'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Orders Data - EtivacSilog POS</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #dc2626;
            margin-bottom: 20px;
        }
        .warning {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .info {
            background-color: #dbeafe;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .button-group {
            margin-top: 30px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-danger {
            background-color: #dc2626;
            color: white;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
        }
        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #4b5563;
        }
        .count {
            font-size: 24px;
            font-weight: bold;
            color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>⚠️ Reset Orders Data</h1>
        
        <?php if ($success): ?>
            <div class="info">
                <strong>✅ Success!</strong><br>
                <?php echo $message; ?>
            </div>
        <?php else: ?>
            <div class="warning">
                <strong>⚠️ Warning!</strong><br>
                This action will permanently delete ALL orders and order items from the database. This cannot be undone!
            </div>
            
            <div class="info">
                <strong>Current Status:</strong><br>
                Total orders in database: <span class="count"><?php echo $order_count; ?></span>
            </div>
            
            <div class="button-group">
                <a href="?confirm=yes" class="btn btn-danger" onclick="return confirm('Are you absolutely sure? This will delete ALL orders permanently!');">
                    Yes, Reset All Orders
                </a>
                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 30px;">
            <a href="index.php" class="btn btn-secondary">← Back to POS</a>
        </div>
    </div>
    
    <?php if ($success): ?>
    <script>
        Swal.fire({
            title: 'Success!',
            text: 'All orders data has been reset successfully.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>
    <?php endif; ?>
</body>
</html>

