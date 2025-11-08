<?php
$page_title = 'Expenses';
require_once 'db/config.php';
require_once 'includes/header.php';

$conn = getDBConnection();

// Check if expenses table exists
$table_check = $conn->query("SHOW TABLES LIKE 'expenses'");
$table_exists = $table_check->num_rows > 0;

// Get date filter
$filter_date = $_GET['date'] ?? date('Y-m-d');
$filter_month = $_GET['month'] ?? '';
$filter_category = $_GET['category'] ?? '';

// Build query
$where_conditions = [];
$params = [];
$param_types = '';

if ($filter_month) {
    $where_conditions[] = "DATE_FORMAT(date, '%Y-%m') = ?";
    $params[] = $filter_month;
    $param_types .= 's';
} elseif ($filter_date) {
    $where_conditions[] = "date = ?";
    $params[] = $filter_date;
    $param_types .= 's';
}

if ($filter_category) {
    $where_conditions[] = "category = ?";
    $params[] = $filter_category;
    $param_types .= 's';
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get expenses
$expenses = [];
$total_expenses = 0;

if ($table_exists) {
    $query = "SELECT e.*, u.username as created_by_name 
              FROM expenses e 
              LEFT JOIN users u ON e.created_by = u.id 
              $where_clause
              ORDER BY e.date DESC, e.created_at DESC 
              LIMIT 500";
    
    if (!empty($params)) {
        $stmt = $conn->prepare($query);
        $stmt->bind_param($param_types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query($query);
    }
    
    while ($row = $result->fetch_assoc()) {
        $expenses[] = $row;
        $total_expenses += $row['amount'];
    }
    
    if (isset($stmt)) {
        $stmt->close();
    }
    
    // Get total expenses for today
    $today_query = "SELECT SUM(amount) as total FROM expenses WHERE date = ?";
    $today_stmt = $conn->prepare($today_query);
    $today = date('Y-m-d');
    $today_stmt->bind_param("s", $today);
    $today_stmt->execute();
    $today_result = $today_stmt->get_result();
    $today_total = $today_result->fetch_assoc()['total'] ?? 0;
    $today_stmt->close();
    
    // Get total expenses for this month
    $month_query = "SELECT SUM(amount) as total FROM expenses WHERE DATE_FORMAT(date, '%Y-%m') = ?";
    $month_stmt = $conn->prepare($month_query);
    $current_month = date('Y-m');
    $month_stmt->bind_param("s", $current_month);
    $month_stmt->execute();
    $month_result = $month_stmt->get_result();
    $month_total = $month_result->fetch_assoc()['total'] ?? 0;
    $month_stmt->close();
    
    // Get categories for filter
    $categories_query = "SELECT DISTINCT category FROM expenses ORDER BY category";
    $categories_result = $conn->query($categories_query);
    $available_categories = [];
    while ($cat = $categories_result->fetch_assoc()) {
        $available_categories[] = $cat['category'];
    }
} else {
    $today_total = 0;
    $month_total = 0;
    $available_categories = [];
}

$conn->close();
?>

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">💰 Daily Expenses</h1>
        <a href="add_expense.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
            <i class="fas fa-plus"></i> Add Expense
        </a>
    </div>

    <?php if (!$table_exists): ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm text-yellow-700 mb-2">
                        <strong>Expenses table not found!</strong> Please run the migration first.
                    </p>
                    <a href="run_expenses_migration.php" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold text-sm">
                        <i class="fas fa-database"></i> Run Migration Now
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Today's Expenses</h3>
                <p class="text-3xl font-bold text-blue-600">₱<?php echo number_format($today_total, 2); ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-green-500">
                <h3 class="text-sm font-medium text-gray-600 mb-2">This Month</h3>
                <p class="text-3xl font-bold text-green-600">₱<?php echo number_format($month_total, 2); ?></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-purple-500">
                <h3 class="text-sm font-medium text-gray-600 mb-2">Filtered Total</h3>
                <p class="text-3xl font-bold text-purple-600">₱<?php echo number_format($total_expenses, 2); ?></p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <form method="GET" action="expenses.php" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Date</label>
                    <input type="date" name="date" value="<?php echo htmlspecialchars($filter_date); ?>" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Month</label>
                    <input type="month" name="month" value="<?php echo htmlspecialchars($filter_month); ?>" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filter by Category</label>
                    <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">All Categories</option>
                        <?php foreach ($available_categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $filter_category === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="expenses.php" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-semibold">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Expenses List -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recorded By</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($expenses)): ?>
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    No expenses found
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($expenses as $expense): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm"><?php echo date('M d, Y', strtotime($expense['date'])); ?></td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded">
                                            <?php echo htmlspecialchars($expense['category']); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($expense['description']); ?></td>
                                    <td class="px-4 py-3 text-sm text-right font-semibold text-red-600">
                                        ₱<?php echo number_format($expense['amount'], 2); ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <?php echo htmlspecialchars($expense['created_by_name'] ?? 'N/A'); ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <button onclick="deleteExpense(<?php echo $expense['id']; ?>)" 
                                                class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($expenses)): ?>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-sm font-semibold text-right">Total:</td>
                                <td class="px-4 py-3 text-sm font-bold text-red-600 text-right">
                                    ₱<?php echo number_format($total_expenses, 2); ?>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function deleteExpense(expenseId) {
    Swal.fire({
        title: 'Delete Expense?',
        text: 'This action cannot be undone',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('expense_id', expenseId);
            
            fetch('delete_expense.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', 'Expense has been deleted', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to delete expense', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'An error occurred', 'error');
            });
        }
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>

