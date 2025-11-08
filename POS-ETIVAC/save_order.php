<?php
require_once 'db/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    
    if (empty($_SESSION['cart'])) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Generate order number
    $order_number = 'OR' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Check if order number exists, generate new one if needed
    $check_query = "SELECT id FROM orders WHERE order_number = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("s", $order_number);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    while ($check_result->num_rows > 0) {
        $order_number = 'OR' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $check_stmt->bind_param("s", $order_number);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
    }
    $check_stmt->close();
    
    // Get order data
    $customer_name = trim($_POST['customer_name'] ?? '');
    $subtotal = floatval($_POST['subtotal'] ?? 0);
    
    // Calculate delivery fee from distance if not provided
    $delivery_fee = floatval($_POST['delivery_fee'] ?? 0);
    $delivery_distance = $_SESSION['delivery_distance'] ?? 0;
    if ($delivery_fee == 0 && $delivery_distance > 0) {
        if ($delivery_distance <= 1) {
            $delivery_fee = 15;
        } else {
            $delivery_fee = 15 + (($delivery_distance - 1) * 10);
        }
    }
    
    $total = floatval($_POST['total'] ?? 0);
    $received = floatval($_POST['received'] ?? 0);
    $change_amount = floatval($_POST['change_amount'] ?? 0);
    $payment_method = trim($_POST['payment_method'] ?? 'Cash');
    $cashier_id = $_SESSION['user_id'];
    
    // Check if 'pending' status exists in the database, otherwise use 'completed'
    $status_check = $conn->query("SHOW COLUMNS FROM orders WHERE Field = 'status'");
    $status_info = $status_check->fetch_assoc();
    $has_pending = false;
    if ($status_info && isset($status_info['Type'])) {
        $has_pending = strpos($status_info['Type'], 'pending') !== false;
    }
    
    $order_status = $has_pending ? 'pending' : 'completed';
    
    // Insert order with status
    $order_query = "INSERT INTO orders (order_number, customer_name, subtotal, delivery_fee, total, received, change_amount, payment_method, cashier_id, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $order_stmt = $conn->prepare($order_query);
    $order_stmt->bind_param("ssdddddsis", $order_number, $customer_name, $subtotal, $delivery_fee, $total, $received, $change_amount, $payment_method, $cashier_id, $order_status);
    
    if ($order_stmt->execute()) {
        $order_id = $conn->insert_id;
        
        // Insert order items
        $item_query = "INSERT INTO order_items (order_id, product_name, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)";
        $item_stmt = $conn->prepare($item_query);
        
        foreach ($_SESSION['cart'] as $item) {
            $item_stmt->bind_param("isidd", $order_id, $item['product_name'], $item['quantity'], $item['price'], $item['subtotal']);
            if (!$item_stmt->execute()) {
                $item_stmt->close();
                $order_stmt->close();
                $conn->close();
                echo json_encode(['success' => false, 'message' => 'Failed to save order items: ' . $conn->error]);
                exit;
            }
        }
        
        $item_stmt->close();
        
        // Clear cart
        $_SESSION['cart'] = [];
        unset($_SESSION['delivery_fee']);
        unset($_SESSION['delivery_distance']);
        unset($_SESSION['delivery_location']);
        unset($_SESSION['customer_name']);
        
        echo json_encode(['success' => true, 'order_id' => $order_id, 'order_number' => $order_number, 'status' => $order_status]);
    } else {
        $error_msg = $conn->error;
        echo json_encode(['success' => false, 'message' => 'Failed to save order: ' . $error_msg, 'sql_error' => $error_msg]);
    }
    
    $order_stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

