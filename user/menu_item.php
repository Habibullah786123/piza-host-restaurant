<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Set default response
header('Content-Type: application/json');

// Handle different actions
$action = isset($_GET['action']) ? $_GET['action'] : 'get';

try {
    switch ($action) {
        case 'get':
            getMenuItem();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
    logError("Menu item error: " . $e->getMessage());
}

// Function to get a single menu item
function getMenuItem() {
    global $conn;

    $itemId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if (!$itemId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid item ID']);
        return;
    }

    $stmt = $conn->prepare("SELECT mi.*, c.name as category_name 
                            FROM menu_items mi 
                            LEFT JOIN categories c ON mi.category_id = c.id 
                            WHERE mi.id = ? AND mi.is_available = 1");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        $menuItem = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'price' => $row['price'],
            'category' => $row['category_name'],
            'image' => $row['image'] ? BASE_URL_USER . 'uploads/' . $row['image'] : null,
            'is_available' => (bool)$row['is_available']
        ];

        echo json_encode([
            'success' => true,
            'data' => $menuItem
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Menu item not found']);
    }
}
?>