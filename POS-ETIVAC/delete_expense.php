<?php
require_once 'db/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    
    // Only admin can delete expenses
    if ($_SESSION['role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Only admin can delete expenses']);
        exit;
    }
    
    $expense_id = intval($_POST['expense_id'] ?? 0);
    
    if ($expense_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid expense ID']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Check if expense exists
    $check_query = "SELECT id FROM expenses WHERE id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("i", $expense_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        $check_stmt->close();
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'Expense not found']);
        exit;
    }
    
    $check_stmt->close();
    
    // Delete expense
    $delete_query = "DELETE FROM expenses WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param("i", $expense_id);
    
    if ($delete_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Expense deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete expense: ' . $conn->error]);
    }
    
    $delete_stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

