<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Set default response
header('Content-Type: application/json');

// Handle different actions
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

try {
    switch ($action) {
        case 'list':
            getOrderHistory();
            break;
        case 'view':
            getOrderDetails();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
    logError("Orders error: " . $e->getMessage());
}

// Function to get order history
function getOrderHistory() {
    global $conn;

    // Check if user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Please login to view your orders']);
        return;
    }

    $userId = getUserId();

    // Get pagination parameters
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(50, max(1, (int)$_GET['limit'])) : 10;
    $offset = ($page - 1) * $limit;

    // Get orders for the user
    $stmt = $conn->prepare("SELECT id, total, status, payment_method, payment_status, created_at 
                            FROM orders 
                            WHERE user_id = ? 
                            ORDER BY created_at DESC 
                            LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $userId, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch orders
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = [
            'id' => $row['id'],
            'total' => $row['total'],
            'status' => $row['status'],
            'payment_method' => $row['payment_method'],
            'payment_status' => $row['payment_status'],
            'created_at' => $row['created_at']
        ];
    }

    // Get total count for pagination
    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
    $countStmt->bind_param("i", $userId);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = $countResult->fetch_assoc()['total'];
    $totalPages = ceil($total / $limit);

    // Return response
    echo json_encode([
        'success' => true,
        'data' => $orders,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_items' => $total,
            'items_per_page' => $limit
        ]
    ]);
}

// Function to get order details
function getOrderDetails() {
    global $conn;

    // Check if user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['error' => 'Please login to view your orders']);
        return;
    }

    $userId = getUserId();
    $orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if (!$orderId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid order ID']);
        return;
    }

    // Get order details
    $stmt = $conn->prepare("SELECT id, total, status, payment_method, payment_status, created_at 
                            FROM orders 
                            WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $orderId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $order = $result->fetch_assoc();

        // Get order items
        $itemsStmt = $conn->prepare("SELECT mi.title, mi.image, oi.quantity, oi.price 
                                    FROM order_items oi 
                                    JOIN menu_items mi ON oi.menu_item_id = mi.id 
                                    WHERE oi.order_id = ?");
        $itemsStmt->bind_param("i", $orderId);
        $itemsStmt->execute();
        $itemsResult = $itemsStmt->get_result();

        $items = [];
        while ($row = $itemsResult->fetch_assoc()) {
            $items[] = [
                'title' => $row['title'],
                'image' => $row['image'] ? BASE_URL_USER . 'uploads/' . $row['image'] : null,
                'quantity' => $row['quantity'],
                'price' => $row['price']
            ];
        }

        // Return order details
        echo json_encode([
            'success' => true,
            'order' => $order,
            'items' => $items
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Order not found']);
    }
}
?>