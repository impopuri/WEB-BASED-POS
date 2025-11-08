<?php
$page_title = 'Sales History';
require_once 'db/config.php';
require_once 'includes/header.php';

// Get filter parameters
$date_from = $_GET['date_from'] ?? date('Y-m-d');
$date_to = $_GET['date_to'] ?? date('Y-m-d');
$payment_method = $_GET['payment_method'] ?? '';
$cashier_id = $_GET['cashier_id'] ?? '';

$conn = getDBConnection();

// Build query
$where_conditions = ["o.status = 'completed'"];
$params = [];
$types = '';

if (!empty($date_from)) {
    $where_conditions[] = "DATE(o.date) >= ?";
    $params[] = $date_from;
    $types .= 's';
}

if (!empty($date_to)) {
    $where_conditions[] = "DATE(o.date) <= ?";
    $params[] = $date_to;
    $types .= 's';
}

if (!empty($payment_method)) {
    $where_conditions[] = "o.payment_method = ?";
    $params[] = $payment_method;
    $types .= 's';
}

if (!empty($cashier_id)) {
    $where_conditions[] = "o.cashier_id = ?";
    $params[] = $cashier_id;
    $types .= 'i';
}

$where_clause = implode(' AND ', $where_conditions);

$sales_query = "SELECT o.*, u.username as cashier_name 
                FROM orders o 
                LEFT JOIN users u ON o.cashier_id = u.id 
                WHERE $where_clause
                ORDER BY o.date DESC 
                LIMIT 500";

$stmt = $conn->prepare($sales_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$sales_result = $stmt->get_result();

// Calculate totals
$total_sales = 0;
$total_orders = 0;
$sales = [];
while ($row = $sales_result->fetch_assoc()) {
    $sales[] = $row;
    $total_sales += $row['total'];
    $total_orders++;
}

$stmt->close();

// Get cashiers for filter
$cashiers_query = "SELECT id, username FROM users WHERE role = 'cashier' ORDER BY username";
$cashiers_result = $conn->query($cashiers_query);
$cashiers = [];
while ($row = $cashiers_result->fetch_assoc()) {
    $cashiers[] = $row;
}

$conn->close();
?>

<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Sales History</h1>
    
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">Filters</h2>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                <select name="payment_method" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="">All</option>
                    <option value="Cash" <?php echo $payment_method === 'Cash' ? 'selected' : ''; ?>>Cash</option>
                    <option value="GCash" <?php echo $payment_method === 'GCash' ? 'selected' : ''; ?>>GCash</option>
                    <option value="Maya" <?php echo $payment_method === 'Maya' ? 'selected' : ''; ?>>Maya</option>
                    <option value="COD" <?php echo $payment_method === 'COD' ? 'selected' : ''; ?>>COD</option>
                    <option value="Bank Transfer" <?php echo $payment_method === 'Bank Transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                </select>
            </div>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cashier</label>
                <select name="cashier_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="">All</option>
                    <?php foreach ($cashiers as $cashier): ?>
                        <option value="<?php echo $cashier['id']; ?>" <?php echo $cashier_id == $cashier['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cashier['username']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Filter
                </button>
            </div>
        </form>
    </div>
    
    <!-- Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Total Sales</h3>
            <p class="text-3xl font-bold text-blue-600">₱<?php echo number_format($total_sales, 2); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Total Orders</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo $total_orders; ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-sm font-medium text-gray-600 mb-2">Average Order</h3>
            <p class="text-3xl font-bold text-purple-600">₱<?php echo $total_orders > 0 ? number_format($total_sales / $total_orders, 2) : '0.00'; ?></p>
        </div>
    </div>
    
    <!-- Sales Table -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Sales Records</h2>
            <button onclick="exportToCSV()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-download"></i> Export CSV
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse" id="sales-table">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left">Order #</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Date</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Customer</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Cashier</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Subtotal</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Delivery</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Total</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Payment</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="9" class="border border-gray-300 px-4 py-4 text-center text-gray-500">
                                No sales found for the selected filters
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 px-4 py-2"><?php echo htmlspecialchars($sale['order_number']); ?></td>
                                <td class="border border-gray-300 px-4 py-2"><?php echo date('M d, Y h:i A', strtotime($sale['date'])); ?></td>
                                <td class="border border-gray-300 px-4 py-2"><?php echo htmlspecialchars($sale['customer_name'] ?: 'Walk-in'); ?></td>
                                <td class="border border-gray-300 px-4 py-2"><?php echo htmlspecialchars($sale['cashier_name'] ?? 'N/A'); ?></td>
                                <td class="border border-gray-300 px-4 py-2 text-right">₱<?php echo number_format($sale['subtotal'], 2); ?></td>
                                <td class="border border-gray-300 px-4 py-2 text-right">₱<?php echo number_format($sale['delivery_fee'], 2); ?></td>
                                <td class="border border-gray-300 px-4 py-2 text-right font-bold">₱<?php echo number_format($sale['total'], 2); ?></td>
                                <td class="border border-gray-300 px-4 py-2"><?php echo htmlspecialchars($sale['payment_method']); ?></td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <a href="receipt.php?order_id=<?php echo $sale['id']; ?>" 
                                       class="text-blue-600 hover:text-blue-800 mr-2">
                                        <i class="fas fa-receipt"></i> Receipt
                                    </a>
                                    <?php if ($_SESSION['role'] === 'admin' && $sale['status'] === 'completed'): ?>
                                        <button onclick="voidOrder(<?php echo $sale['id']; ?>)" 
                                                class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-ban"></i> Void
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function exportToCSV() {
    const table = document.getElementById('sales-table');
    let csv = [];
    
    // Get headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Get rows
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach((td, index) => {
            if (index < headers.length - 1) { // Exclude Actions column
                row.push('"' + td.textContent.trim().replace(/"/g, '""') + '"');
            }
        });
        csv.push(row.join(','));
    });
    
    // Download
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'sales_' + new Date().toISOString().split('T')[0] + '.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function voidOrder(orderId) {
    Swal.fire({
        title: 'Void Order?',
        text: 'This action cannot be undone. Please provide a reason.',
        icon: 'warning',
        input: 'text',
        inputPlaceholder: 'Enter reason for voiding...',
        inputValidator: (value) => {
            if (!value) {
                return 'You need to provide a reason!';
            }
        },
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, void it'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('reason', result.value);
            
            fetch('void_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Voided!', data.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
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

