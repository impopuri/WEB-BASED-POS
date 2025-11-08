<?php
require_once 'db/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_item') {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        $product_id = intval($_POST['product_id'] ?? 0);
        $product_name = trim($_POST['product_name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        
        if ($product_id > 0 || !empty($product_name)) {
            // Check if item already in cart
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if (($product_id > 0 && $item['product_id'] == $product_id) || 
                    ($product_id == 0 && $item['product_name'] === $product_name)) {
                    $item['quantity'] += $quantity;
                    $item['subtotal'] = $item['quantity'] * $item['price'];
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $_SESSION['cart'][] = [
                    'product_id' => $product_id,
                    'product_name' => $product_name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $price * $quantity
                ];
            }
            
            echo json_encode(['success' => true, 'cart_count' => count($_SESSION['cart'])]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid product data']);
        }
    }
    
    elseif ($action === 'update_quantity') {
        $index = intval($_POST['index'] ?? -1);
        $quantity = intval($_POST['quantity'] ?? 1);
        
        if ($index >= 0 && isset($_SESSION['cart'][$index])) {
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$index]);
                $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
            } else {
                $_SESSION['cart'][$index]['quantity'] = $quantity;
                $_SESSION['cart'][$index]['subtotal'] = $_SESSION['cart'][$index]['price'] * $quantity;
            }
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid item index']);
        }
    }
    
    elseif ($action === 'remove_item') {
        $index = intval($_POST['index'] ?? -1);
        
        if ($index >= 0 && isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid item index']);
        }
    }
    
    elseif ($action === 'clear_cart') {
        $_SESSION['cart'] = [];
        unset($_SESSION['delivery_fee']);
        unset($_SESSION['delivery_distance']);
        unset($_SESSION['delivery_location']);
        unset($_SESSION['customer_name']);
        echo json_encode(['success' => true]);
    }
    
    elseif ($action === 'set_delivery') {
        $fee = floatval($_POST['fee'] ?? 0);
        $_SESSION['delivery_fee'] = $fee;
        echo json_encode(['success' => true, 'fee' => $fee]);
    }
    
    elseif ($action === 'set_delivery_distance') {
        $distance = floatval($_POST['distance'] ?? 0);
        $location = trim($_POST['location'] ?? '');
        $_SESSION['delivery_distance'] = $distance;
        $_SESSION['delivery_location'] = $location;
        
        // Calculate fee based on distance
        $fee = 0;
        if ($distance > 0) {
            if ($distance <= 1) {
                $fee = 15; // First km = ₱15
            } else {
                $fee = 15 + (($distance - 1) * 10); // First km ₱15 + additional km ₱10
            }
        }
        
        $_SESSION['delivery_fee'] = $fee;
        echo json_encode(['success' => true, 'fee' => $fee, 'distance' => $distance, 'location' => $location]);
    }
    
    elseif ($action === 'set_customer') {
        $name = trim($_POST['name'] ?? '');
        $_SESSION['customer_name'] = $name;
        echo json_encode(['success' => true]);
    }
    
    else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

