<?php
$page_title = 'Product Management';
require_once 'db/config.php';
require_once 'includes/header.php';

// Check if admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category = $_POST['category'] ?? 'MEAL';
        $stock = intval($_POST['stock'] ?? 999);
        
        if (!empty($name) && $price > 0) {
            $conn = getDBConnection();
            $stmt = $conn->prepare("INSERT INTO products (name, price, category, stock) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sdsi", $name, $price, $category, $stock);
            
            if ($stmt->execute()) {
                $message = 'Product added successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error: ' . $conn->error;
                $message_type = 'error';
            }
            
            $stmt->close();
            $conn->close();
        } else {
            $message = 'Please fill in all required fields correctly.';
            $message_type = 'error';
        }
    }
    
    elseif ($action === 'update') {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category = $_POST['category'] ?? 'MEAL';
        $stock = intval($_POST['stock'] ?? 999);
        $status = $_POST['status'] ?? 'active';
        
        if ($id > 0 && !empty($name) && $price > 0) {
            $conn = getDBConnection();
            $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ?, stock = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sdsisi", $name, $price, $category, $stock, $status, $id);
            
            if ($stmt->execute()) {
                $message = 'Product updated successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error: ' . $conn->error;
                $message_type = 'error';
            }
            
            $stmt->close();
            $conn->close();
        }
    }
    
    elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        
        if ($id > 0) {
            $conn = getDBConnection();
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $message = 'Product deleted successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error: ' . $conn->error;
                $message_type = 'error';
            }
            
            $stmt->close();
            $conn->close();
        }
    }
}

// Get all products
$conn = getDBConnection();
$products_query = "SELECT * FROM products ORDER BY category, name";
$products_result = $conn->query($products_query);
$products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[$row['category']][] = $row;
}
$conn->close();
?>

<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Product Management</h1>
    
    <?php if ($message): ?>
        <div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <!-- Add New Product -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">Add New Product</h2>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                <input type="text" name="name" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₱)</label>
                <input type="number" name="price" step="0.01" min="0" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="MEAL">MEAL</option>
                    <option value="SNACKS">SNACKS</option>
                    <option value="DRINKS">DRINKS</option>
                    <option value="EXTRAS">EXTRAS</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                <input type="number" name="stock" min="0" value="999"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Add Product
                </button>
            </div>
        </form>
    </div>
    
    <!-- Products List by Category -->
    <?php foreach (['MEAL', 'SNACKS', 'DRINKS', 'EXTRAS'] as $category): ?>
        <?php if (isset($products[$category])): ?>
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4"><?php echo $category; ?></h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Price</th>
                                <th class="border border-gray-300 px-4 py-2 text-right">Stock</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products[$category] as $product): ?>
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <form method="POST" class="inline">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" 
                                                   class="w-full px-2 py-1 border border-gray-300 rounded">
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">
                                            <input type="number" name="price" value="<?php echo $product['price']; ?>" 
                                                   step="0.01" min="0" class="w-full px-2 py-1 border border-gray-300 rounded">
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">
                                            <input type="number" name="stock" value="<?php echo $product['stock']; ?>" 
                                                   min="0" class="w-full px-2 py-1 border border-gray-300 rounded">
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">
                                            <input type="hidden" name="category" value="<?php echo $product['category']; ?>">
                                            <select name="status" class="w-full px-2 py-1 border border-gray-300 rounded">
                                                <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                            </select>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">
                                            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                                Update
                                            </button>
                                        </form>
                                        <form method="POST" class="inline ml-2" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

