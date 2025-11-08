<?php
require_once 'db/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id'] ?? 0);
    
    if ($order_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Check if order exists and is pending
    $check_query = "SELECT id, status FROM orders WHERE id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("i", $order_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        $check_stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    
    $order = $check_result->fetch_assoc();
    
    if ($order['status'] !== 'pending') {
        $check_stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'Order is not pending']);
        exit;
    }
    
    $check_stmt->close();
    
    // Update order status to completed
    $update_query = "UPDATE orders SET status = 'completed' WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("i", $order_id);
    
    if ($update_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Order marked as done']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update order: ' . $conn->error]);
    }
    
    $update_stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

