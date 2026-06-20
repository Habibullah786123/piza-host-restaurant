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
            getMenuItems();
            break;
        case 'detail':
            getMenuItemDetail();
            break;
        case 'category':
            getItemsByCategory();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
    logError("Menu error: " . $e->getMessage());
}

// Function to get all menu items
function getMenuItems() {
    global $conn;

    // Get pagination parameters
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(50, max(1, (int)$_GET['limit'])) : 12;
    $offset = ($page - 1) * $limit;

    // Get search parameter
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';

    // Get category parameter
    $category = isset($_GET['category']) ? (int)$_GET['category'] : null;

    // Build query
    $query = "SELECT mi.*, c.name as category_name 
              FROM menu_items mi 
              LEFT JOIN categories c ON mi.category_id = c.id 
              WHERE mi.is_available = 1";

    // Add search condition
    if (!empty($search)) {
        $query .= " AND (mi.title LIKE ? OR mi.description LIKE ?)";
    }

    // Add category filter
    if ($category) {
        $query .= " AND mi.category_id = ?";
    }

    $query .= " ORDER BY mi.created_at DESC LIMIT ? OFFSET ?";

    // Prepare and execute statement
    $stmt = $conn->prepare($query);

    if (!empty($search) && $category) {
        $searchParam = "%$search%";
        $stmt->bind_param("ssiii", $searchParam, $searchParam, $category, $limit, $offset);
    } elseif (!empty($search)) {
        $searchParam = "%$search%";
        $stmt->bind_param("sii", $searchParam, $searchParam, $limit, $offset);
    } elseif ($category) {
        $stmt->bind_param("ii", $category, $limit, $offset);
    } else {
        $stmt->bind_param("ii", $limit, $offset);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch menu items
    $menuItems = [];
    while ($row = $result->fetch_assoc()) {
        $menuItems[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'price' => $row['price'],
            'category' => $row['category_name'],
            'image' => $row['image'] ? BASE_URL_USER . 'uploads/' . $row['image'] : null,
            'is_available' => (bool)$row['is_available']
        ];
    }

    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as total FROM menu_items WHERE is_available = 1";

    if (!empty($search)) {
        $countQuery .= " AND (title LIKE ? OR description LIKE ?)";
    }

    if ($category) {
        $countQuery .= " AND category_id = ?";
    }

    $countStmt = $conn->prepare($countQuery);

    if (!empty($search) && $category) {
        $searchParam = "%$search%";
        $countStmt->bind_param("ssi", $searchParam, $searchParam, $category);
    } elseif (!empty($search)) {
        $searchParam = "%$search%";
        $countStmt->bind_param("ss", $searchParam, $searchParam);
    } elseif ($category) {
        $countStmt->bind_param("i", $category);
    }

    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = $countResult->fetch_assoc()['total'];
    $totalPages = ceil($total / $limit);

    // Return response
    echo json_encode([
        'success' => true,
        'data' => $menuItems,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_items' => $total,
            'items_per_page' => $limit
        ]
    ]);
}

// Function to get a single menu item detail
function getMenuItemDetail() {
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

// Function to get menu items by category
function getItemsByCategory() {
    global $conn;

    $categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if (!$categoryId) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid category ID']);
        return;
    }

    $stmt = $conn->prepare("SELECT mi.*, c.name as category_name 
                            FROM menu_items mi 
                            LEFT JOIN categories c ON mi.category_id = c.id 
                            WHERE mi.category_id = ? AND mi.is_available = 1 
                            ORDER BY mi.title ASC");
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();

    $menuItems = [];
    while ($row = $result->fetch_assoc()) {
        $menuItems[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'price' => $row['price'],
            'category' => $row['category_name'],
            'image' => $row['image'] ? BASE_URL_USER . 'uploads/' . $row['image'] : null,
            'is_available' => (bool)$row['is_available']
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $menuItems
    ]);
}
?>