<?php
require_once 'db/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    
    $order_id = intval($_POST['order_id'] ?? 0);
    $reason = trim($_POST['reason'] ?? '');
    
    if ($order_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid order ID']);
        exit;
    }
    
    if (empty($reason)) {
        echo json_encode(['success' => false, 'message' => 'Please provide a reason for voiding']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Check if order exists and is not already voided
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
    
    if ($order['status'] === 'void') {
        $check_stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'Order is already voided']);
        exit;
    }
    
    $check_stmt->close();
    
    // Void the order
    $void_query = "UPDATE orders SET status = 'void', void_reason = ?, voided_by = ?, voided_at = NOW() WHERE id = ?";
    $void_stmt = $conn->prepare($void_query);
    $voided_by = $_SESSION['user_id'];
    $void_stmt->bind_param("sii", $reason, $voided_by, $order_id);
    
    if ($void_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Order voided successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to void order: ' . $conn->error]);
    }
    
    $void_stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

