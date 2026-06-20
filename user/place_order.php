<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/mail_helper.php';

// Set default response
header('Content-Type: application/json');

// Handle different actions
$action = isset($_GET['action']) ? $_GET['action'] : 'place';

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
        case 'place':
            placeOrder();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
    logError("Order error: " . $e->getMessage());
}

// Function to place an order
function placeOrder() {
    global $conn;

    // Check if cart is empty
    if (empty($_SESSION['cart'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Your cart is empty']);
        return;
    }

    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $instructions = isset($_POST['instructions']) ? trim($_POST['instructions']) : '';
    $paymentMethod = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : 'cash_on_delivery';

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        http_response_code(400);
        echo json_encode(['error' => 'Please fill in all required fields']);
        return;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Please enter a valid email address']);
        return;
    }

    // Calculate totals
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    $tax = $subtotal * 0.08; // 8% tax
    $deliveryFee = 2.99;
    $total = $subtotal + $tax + $deliveryFee;

    // Start transaction
    $conn->begin_transaction();

    try {
        // Get user ID if logged in
        $userId = null;
        if (isLoggedIn()) {
            $userId = getUserId();
        }

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, guest_name, guest_email, total, payment_method, payment_status, created_at) VALUES (?, ?, ?, ?, ?, 'unpaid', NOW())");
        $stmt->bind_param("issss", $userId, $name, $email, $total, $paymentMethod);
        $stmt->execute();
        $orderId = $conn->insert_id;

        // Insert order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");

        foreach ($_SESSION['cart'] as $item) {
            $stmt->bind_param("iiid", $orderId, $item['id'], $item['quantity'], $item['price']);
            $stmt->execute();
        }

        // Commit transaction
        $conn->commit();

        // Send order confirmation email
        sendOrderConfirmationEmail($email, $name, $orderId, $_SESSION['cart'], $total);

        // Clear cart
        $_SESSION['cart'] = [];

        // Return success response
        echo json_encode([
            'success' => true,
            'order_id' => $orderId,
            'message' => 'Order placed successfully!'
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();

        http_response_code(500);
        echo json_encode(['error' => 'Failed to place order']);
        logError("Order placement error: " . $e->getMessage());
    }
}
?>