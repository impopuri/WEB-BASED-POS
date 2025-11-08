<?php
require_once 'db/config.php';
require_once 'includes/header.php';

$conn = getDBConnection();

// Get pending orders - check if 'pending' status exists first
$status_check = $conn->query("SHOW COLUMNS FROM orders WHERE Field = 'status'");
$status_info = $status_check->fetch_assoc();
$has_pending = false;
if ($status_info && isset($status_info['Type'])) {
    $has_pending = strpos($status_info['Type'], 'pending') !== false;
}

// Get pending orders
if ($has_pending) {
    $pending_query = "SELECT o.*, u.username as cashier_name 
                      FROM orders o 
                      LEFT JOIN users u ON o.cashier_id = u.id 
                      WHERE o.status = 'pending' AND o.void_reason IS NULL
                      ORDER BY o.date ASC";
} else {
    // Fallback: show recent orders that are not voided (if migration not run yet)
    $pending_query = "SELECT o.*, u.username as cashier_name 
                      FROM orders o 
                      LEFT JOIN users u ON o.cashier_id = u.id 
                      WHERE o.status = 'completed' AND o.void_reason IS NULL
                      AND o.date >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
                      ORDER BY o.date ASC";
}
$pending_result = $conn->query($pending_query);
$pending_orders = [];
while ($row = $pending_result->fetch_assoc()) {
    $pending_orders[] = $row;
}

// Get order items for each pending order
foreach ($pending_orders as &$order) {
    $items_query = "SELECT * FROM order_items WHERE order_id = ? ORDER BY id";
    $items_stmt = $conn->prepare($items_query);
    $items_stmt->bind_param("i", $order['id']);
    $items_stmt->execute();
    $items_result = $items_stmt->get_result();
    $order['items'] = [];
    while ($item = $items_result->fetch_assoc()) {
        $order['items'][] = $item;
    }
    $items_stmt->close();
}

$conn->close();
?>

<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🍳 Kitchen Display</h1>
        <div class="flex gap-3">
            <button onclick="location.reload()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <a href="index.php" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-semibold">
                <i class="fas fa-arrow-left"></i> Back to POS
            </a>
        </div>
    </div>

    <?php if (empty($pending_orders)): ?>
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">No Pending Orders</h2>
            <p class="text-gray-500">All orders are completed!</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($pending_orders as $order): ?>
                <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500 order-card" data-order-id="<?php echo $order['id']; ?>" data-order-date="<?php echo $order['date']; ?>">
                    <!-- Order Header -->
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($order['order_number']); ?></h3>
                            <p class="text-sm text-gray-500"><?php echo date('h:i A', strtotime($order['date'])); ?></p>
                        </div>
                        <div class="text-right">
                            <div id="timer-<?php echo $order['id']; ?>" class="text-lg font-bold timer-display">
                                <i class="fas fa-clock"></i> <span class="timer-text">00:00</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Time elapsed</p>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <?php if (!empty($order['customer_name'])): ?>
                        <div class="mb-3 pb-2 border-b">
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-user"></i> <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>
                            </p>
                        </div>
                    <?php endif; ?>

                    <!-- Order Items -->
                    <div class="mb-3">
                        <h4 class="font-semibold text-gray-700 mb-2">Items:</h4>
                        <ul class="space-y-1">
                            <?php foreach ($order['items'] as $item): ?>
                                <li class="text-sm text-gray-600 flex justify-between">
                                    <span><?php echo htmlspecialchars($item['product_name']); ?> x<?php echo $item['quantity']; ?></span>
                                    <span class="font-medium">₱<?php echo number_format($item['subtotal'], 2); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Order Total -->
                    <div class="mb-3 pt-2 border-t">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-gray-700">Total:</span>
                            <span class="text-lg font-bold text-green-600">₱<?php echo number_format($order['total'], 2); ?></span>
                        </div>
                        <?php if ($order['delivery_fee'] > 0): ?>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-truck"></i> Delivery: ₱<?php echo number_format($order['delivery_fee'], 2); ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-3">
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded">
                            <?php echo htmlspecialchars($order['payment_method']); ?>
                        </span>
                    </div>

                    <!-- Mark as Done Button -->
                    <button onclick="markOrderDone(<?php echo $order['id']; ?>)" 
                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold shadow-md hover:shadow-lg transition">
                        <i class="fas fa-check"></i> Mark as Done
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Timer functionality - 40 minutes target
const TIMER_TARGET_MINUTES = 40;

function updateTimers() {
    document.querySelectorAll('.order-card').forEach(card => {
        const orderId = card.getAttribute('data-order-id');
        const orderDate = card.getAttribute('data-order-date');
        const timerElement = document.getElementById('timer-' + orderId);
        const timerText = timerElement.querySelector('.timer-text');
        
        if (!orderDate) return;
        
        const orderTime = new Date(orderDate).getTime();
        const now = new Date().getTime();
        const elapsed = Math.floor((now - orderTime) / 1000); // seconds
        
        const minutes = Math.floor(elapsed / 60);
        const seconds = elapsed % 60;
        
        const displayMinutes = String(minutes).padStart(2, '0');
        const displaySeconds = String(seconds).padStart(2, '0');
        
        timerText.textContent = `${displayMinutes}:${displaySeconds}`;
        
        // Change color to red if over 40 minutes
        if (minutes >= TIMER_TARGET_MINUTES) {
            timerElement.classList.remove('text-blue-600', 'text-yellow-600');
            timerElement.classList.add('text-red-600');
            card.classList.remove('border-blue-500', 'border-yellow-500');
            card.classList.add('border-red-500');
        } else if (minutes >= TIMER_TARGET_MINUTES - 10) {
            // Yellow warning when 10 minutes before target
            timerElement.classList.remove('text-blue-600', 'text-red-600');
            timerElement.classList.add('text-yellow-600');
            card.classList.remove('border-blue-500', 'border-red-500');
            card.classList.add('border-yellow-500');
        } else {
            timerElement.classList.remove('text-yellow-600', 'text-red-600');
            timerElement.classList.add('text-blue-600');
            card.classList.remove('border-yellow-500', 'border-red-500');
            card.classList.add('border-blue-500');
        }
    });
}

// Update timers every second
setInterval(updateTimers, 1000);
updateTimers(); // Initial update

// Mark order as done
function markOrderDone(orderId) {
    Swal.fire({
        title: 'Mark Order as Done?',
        text: 'This will mark the order as completed.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Mark as Done',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('order_id', orderId);
            
            fetch('mark_order_done.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Order marked as done',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to mark order as done', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'An error occurred', 'error');
            });
        }
    });
}

// Auto-refresh every 30 seconds
setInterval(() => {
    location.reload();
}, 30000);
</script>

<style>
.order-card {
    transition: all 0.3s ease;
}

.timer-display {
    font-family: 'Courier New', monospace;
}

.border-red-500 {
    border-left-color: #ef4444 !important;
    animation: pulse-red 2s infinite;
}

.border-yellow-500 {
    border-left-color: #eab308 !important;
}

@keyframes pulse-red {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
    }
    50% {
        box-shadow: 0 0 0 8px rgba(239, 68, 68, 0);
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>

