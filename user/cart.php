<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

// Set default response
header('Content-Type: application/json');

// Handle different actions
$action = isset($_GET['action']) ? $_GET['action'] : 'view';

try {
    // Validate CSRF token for POST requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!validateCsrfToken()) {
            http_response_code(403);
            echo json_encode(['error' => 'Invalid CSRF token']);
            exit;
        }
    }

    switch ($action) {
        case 'view':
            viewCart();
            break;
        case 'add':
            addToCart();
            break;
        case 'update':
            updateCartItem();
            break;
        case 'remove':
            removeFromCart();
            break;
        case 'clear':
            clearCart();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
    logError("Cart error: " . $e->getMessage());
}

// Function to view cart contents
function viewCart() {
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Calculate totals
    $totalItems = 0;
    $subtotal = 0;

    foreach ($_SESSION['cart'] as $item) {
        $totalItems += $item['quantity'];
        $subtotal += $item['price'] * $item['quantity'];
    }

    $tax = $subtotal * 0.08; // 8% tax
    $deliveryFee = 2.99;
    $total = $subtotal + $tax + $deliveryFee;

    echo json_encode([
        'success' => true,
        'cart' => $_SESSION['cart'],
        'totals' => [
            'items' => $totalItems,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'delivery_fee' => $deliveryFee,
            'total' => $total
        ]
    ]);
}

// Function to add item to cart
function addToCart() {
    global $conn;

    $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

    if (!$itemId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid item ID']);
        return;
    }

    // Get item details
    $stmt = $conn->prepare("SELECT id, title, price, image FROM menu_items WHERE id = ? AND is_available = 1");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $item = $result->fetch_assoc();

        // Check if item already in cart
        $found = false;
        foreach ($_SESSION['cart'] as &$cartItem) {
            if ($cartItem['id'] == $itemId) {
                $cartItem['quantity'] += $quantity;
                $found = true;
                break;
            }
        }

        // Add new item if not found
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $item['id'],
                'title' => $item['title'],
                'price' => $item['price'],
                'image' => $item['image'],
                'quantity' => $quantity
            ];
        }

        // Return updated cart
        viewCart();
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Menu item not found']);
    }
}

// Function to update cart item quantity
function updateCartItem() {
    $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

    if (!$itemId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid item ID']);
        return;
    }

    // Find and update item in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$cartItem) {
        if ($cartItem['id'] == $itemId) {
            $cartItem['quantity'] = $quantity;
            $found = true;
            break;
        }
    }

    if ($found) {
        viewCart();
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Item not found in cart']);
    }
}

// Function to remove item from cart
function removeFromCart() {
    $itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;

    if (!$itemId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid item ID']);
        return;
    }

    // Remove item from cart
    $found = false;
    foreach ($_SESSION['cart'] as $index => $cartItem) {
        if ($cartItem['id'] == $itemId) {
            unset($_SESSION['cart'][$index]);
            $found = true;
            break;
        }
    }

    // Reindex array
    if ($found) {
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        viewCart();
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Item not found in cart']);
    }
}

// Function to clear cart
function clearCart() {
    $_SESSION['cart'] = [];
    viewCart();
}
?>