<?php
require_once 'db/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    
    $date = trim($_POST['date'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    
    // Validation
    if (empty($date)) {
        echo json_encode(['success' => false, 'message' => 'Date is required']);
        exit;
    }
    
    if (empty($category)) {
        echo json_encode(['success' => false, 'message' => 'Category is required']);
        exit;
    }
    
    if (empty($description)) {
        echo json_encode(['success' => false, 'message' => 'Description is required']);
        exit;
    }
    
    if ($amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Amount must be greater than 0']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Check if expenses table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'expenses'");
    if ($table_check->num_rows === 0) {
        $conn->close();
        echo json_encode(['success' => false, 'message' => 'Expenses table does not exist. Please run the migration from run_expenses_migration.php first.']);
        exit;
    }
    
    // Insert expense
    $insert_query = "INSERT INTO expenses (date, category, description, amount, created_by) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $created_by = $_SESSION['user_id'];
    $stmt->bind_param("sssdi", $date, $category, $description, $amount, $created_by);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Expense saved successfully', 'expense_id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save expense: ' . $conn->error]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

