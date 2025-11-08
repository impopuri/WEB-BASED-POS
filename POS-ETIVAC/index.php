<?php
$page_title = 'POS';
require_once 'db/config.php';
require_once 'includes/header.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get products from database
$conn = getDBConnection();
$products_query = "SELECT * FROM products WHERE status = 'active' ORDER BY category, name";
$products_result = $conn->query($products_query);
$products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[$row['category']][] = $row;
}

$conn->close();

// Calculate totals
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['subtotal'];
}

// Calculate delivery fee based on distance
$delivery_distance = $_SESSION['delivery_distance'] ?? 0;
$delivery_fee = 0;
if ($delivery_distance > 0) {
    if ($delivery_distance <= 1) {
        $delivery_fee = 15; // First km = ₱15
    } else {
        $delivery_fee = 15 + (($delivery_distance - 1) * 10); // First km ₱15 + additional km ₱10
    }
}

$total = $subtotal + $delivery_fee;
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
    <!-- Left: Product Categories & Items -->
    <div class="lg:col-span-4 bg-white rounded-lg shadow-md p-4">
        <h2 class="text-xl font-bold mb-4">Menu</h2>
        
        <!-- Category Tabs -->
        <div class="flex space-x-2 mb-4 border-b flex-wrap">
            <button onclick="showCategory('MEAL')" id="tab-MEAL" class="category-tab px-4 py-2 font-semibold text-yellow-600 border-b-2 border-yellow-600">
                MEAL
            </button>
            <button onclick="showCategory('SNACKS')" id="tab-SNACKS" class="category-tab px-4 py-2 font-semibold text-gray-600 hover:text-yellow-600">
                SNACKS
            </button>
            <button onclick="showCategory('DRINKS')" id="tab-DRINKS" class="category-tab px-4 py-2 font-semibold text-gray-600 hover:text-yellow-600">
                DRINKS
            </button>
            <button onclick="showCategory('EXTRAS')" id="tab-EXTRAS" class="category-tab px-4 py-2 font-semibold text-gray-600 hover:text-yellow-600">
                EXTRAS
            </button>
        </div>
        
        <!-- Products by Category -->
        <div id="products-container" class="space-y-2 max-h-[600px] overflow-y-auto">
            <?php foreach (['MEAL', 'SNACKS', 'DRINKS', 'EXTRAS'] as $category): ?>
                <div id="category-<?php echo $category; ?>" class="category-products <?php echo $category === 'MEAL' ? '' : 'hidden'; ?>">
                    <?php if (isset($products[$category])): ?>
                        <?php foreach ($products[$category] as $product): ?>
                            <button onclick="addProduct(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>)"
                                    class="w-full text-left p-3 bg-gray-50 hover:bg-yellow-50 rounded-lg border border-gray-200 hover:border-yellow-300 transition mb-2">
                                <div class="flex justify-between items-center">
                                    <span class="font-medium"><?php echo htmlspecialchars($product['name']); ?></span>
                                    <span class="text-yellow-600 font-bold">₱<?php echo number_format($product['price'], 2); ?></span>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">No products in this category</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Custom Item Input -->
        <div class="mt-4 pt-4 border-t">
            <h3 class="font-semibold mb-3 text-gray-700">Custom Item</h3>
            <div class="flex flex-col sm:flex-row gap-3 mb-3">
                <input type="text" id="custom-item-name" placeholder="Item name" 
                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm font-medium transition">
                <input type="number" id="custom-item-price" placeholder="Price" step="0.01" min="0"
                       class="w-full sm:w-36 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm font-medium transition">
            </div>
            <button onclick="addCustomItem()" class="w-full px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold shadow-md hover:shadow-lg transition text-sm">
                <i class="fas fa-plus"></i> Add Item
            </button>
        </div>
    </div>
    
    <!-- Middle: Order Section -->
    <div class="lg:col-span-5 bg-white rounded-lg shadow-md p-4">
        <h2 class="text-xl font-bold mb-4">Current Order</h2>
        
        <!-- Customer Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Customer Name</label>
            <input type="text" id="customer-name" value="<?php echo htmlspecialchars($_SESSION['customer_name'] ?? ''); ?>" 
                   onchange="setCustomerName()"
                   placeholder="Enter customer name (optional)"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        
        <!-- Order Items -->
        <div class="mb-4 border rounded-lg p-3 max-h-[400px] overflow-y-auto">
            <div id="order-items">
                <?php if (empty($_SESSION['cart'])): ?>
                    <p class="text-gray-500 text-center py-4">No items in cart</p>
                <?php else: ?>
                    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                        <div class="order-item flex justify-between items-center p-2 border-b last:border-b-0" data-index="<?php echo $index; ?>">
                            <div class="flex-1">
                                <p class="font-medium"><?php echo htmlspecialchars($item['product_name']); ?></p>
                                <div class="flex items-center space-x-2 mt-1">
                                    <button onclick="updateQuantity(<?php echo $index; ?>, -1)" class="w-6 h-6 bg-gray-200 rounded hover:bg-gray-300">-</button>
                                    <span class="quantity"><?php echo $item['quantity']; ?></span>
                                    <button onclick="updateQuantity(<?php echo $index; ?>, 1)" class="w-6 h-6 bg-gray-200 rounded hover:bg-gray-300">+</button>
                                    <span class="text-gray-600">× ₱<?php echo number_format($item['price'], 2); ?></span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold">₱<?php echo number_format($item['subtotal'], 2); ?></p>
                                <button onclick="removeItem(<?php echo $index; ?>)" class="text-red-600 hover:text-red-800 text-sm mt-1">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="border-t pt-4 space-y-2">
            <div class="flex justify-between">
                <span>Subtotal:</span>
                <span class="font-semibold">₱<span id="subtotal"><?php echo number_format($subtotal, 2); ?></span></span>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <span>Delivery:</span>
                    <div class="flex items-center space-x-2">
                        <input type="text" id="delivery-location" placeholder="Location" 
                               value="<?php echo isset($_SESSION['delivery_location']) ? htmlspecialchars($_SESSION['delivery_location']) : ''; ?>"
                               class="w-32 px-2 py-1 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <input type="number" id="delivery-distance" step="0.1" min="0" placeholder="km" 
                               onchange="calculateDeliveryFee()" onkeyup="calculateDeliveryFee()" oninput="calculateDeliveryFee()"
                               value="<?php echo isset($_SESSION['delivery_distance']) ? $_SESSION['delivery_distance'] : ''; ?>"
                               class="w-20 px-2 py-1 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-600">Formula: 1st km = ₱15, Additional km = ₱10</span>
                    <span class="font-semibold text-yellow-600">Fee: ₱<span id="delivery-fee"><?php echo number_format($delivery_fee, 2); ?></span></span>
                </div>
            </div>
            <div class="flex justify-between text-xl font-bold border-t pt-2">
                <span>Total:</span>
                <span class="text-yellow-600">₱<span id="total"><?php echo number_format($total, 2); ?></span></span>
            </div>
        </div>
        
        <!-- Payment Section -->
        <div class="mt-4 space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                <select id="payment-method" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="Cash">Cash</option>
                    <option value="GCash">GCash</option>
                    <option value="Maya">Maya</option>
                    <option value="COD">COD</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount Received</label>
                <input type="number" id="amount-received" step="0.01" min="0" 
                       onchange="calculateChange()" onkeyup="calculateChange()"
                       placeholder="0.00"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div class="flex justify-between text-lg font-bold">
                <span>Change:</span>
                <span class="text-green-600">₱<span id="change-amount">0.00</span></span>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="mt-4 grid grid-cols-2 gap-2">
            <button onclick="clearDelivery()" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                <i class="fas fa-truck"></i> Clear Delivery
            </button>
            <button onclick="resetOrder()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                <i class="fas fa-redo"></i> Reset
            </button>
            <button onclick="processPayment()" class="col-span-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold text-lg">
                <i class="fas fa-money-bill-wave"></i> Pay
            </button>
        </div>
    </div>
    
    <!-- Right: Previous Orders -->
    <div class="lg:col-span-3 bg-white rounded-lg shadow-md p-4">
        <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
        <div id="recent-orders" class="space-y-2 max-h-[700px] overflow-y-auto">
            <?php
            $conn = getDBConnection();
            $recent_query = "SELECT o.*, u.username as cashier_name 
                           FROM orders o 
                           LEFT JOIN users u ON o.cashier_id = u.id 
                           WHERE o.status = 'completed' 
                           ORDER BY o.date DESC 
                           LIMIT 20";
            $recent_result = $conn->query($recent_query);
            
            if ($recent_result->num_rows > 0):
                while ($order = $recent_result->fetch_assoc()):
            ?>
                <div class="border rounded-lg p-3 hover:bg-gray-50 cursor-pointer" onclick="viewOrder(<?php echo $order['id']; ?>)">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold"><?php echo htmlspecialchars($order['order_number']); ?></p>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($order['customer_name'] ?: 'Walk-in'); ?></p>
                            <p class="text-xs text-gray-500"><?php echo date('M d, Y H:i', strtotime($order['date'])); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-yellow-600">₱<?php echo number_format($order['total'], 2); ?></p>
                            <p class="text-xs text-gray-500"><?php echo htmlspecialchars($order['payment_method']); ?></p>
                        </div>
                    </div>
                </div>
            <?php
                endwhile;
            else:
            ?>
                <p class="text-gray-500 text-center py-4">No recent orders</p>
            <?php endif; ?>
            <?php $conn->close(); ?>
        </div>
    </div>
</div>

<!-- Delivery Fee Info -->
<div class="mt-2 text-xs text-gray-600 bg-yellow-50 p-2 rounded">
    <p><strong>Delivery Fee:</strong> First km = ₱15, Additional km = ₱10</p>
    <p class="mt-1">Example: 2.5 km = ₱15 + (1.5 × ₱10) = ₱30</p>
</div>

<script src="assets/js/pos.js"></script>

<?php require_once 'includes/footer.php'; ?>

