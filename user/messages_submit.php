<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

// Set default response
header('Content-Type: application/json');

// Handle different actions
$action = isset($_GET['action']) ? $_GET['action'] : 'submit';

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
        case 'submit':
            submitMessage();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
    logError("Message error: " . $e->getMessage());
}

// Function to submit a message
function submitMessage() {
    global $conn;

    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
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

    // Get user ID if logged in
    $userId = null;
    if (isLoggedIn()) {
        $userId = getUserId();
    }

    // Insert message
    $stmt = $conn->prepare("INSERT INTO messages (user_id, name, email, subject, message, status, created_at) VALUES (?, ?, ?, ?, ?, 'new', NOW())");
    $stmt->bind_param("issss", $userId, $name, $email, $subject, $message);

    if ($stmt->execute()) {
        $messageId = $conn->insert_id;

        // Return success response
        echo json_encode([
            'success' => true,
            'message_id' => $messageId,
            'message' => 'Message submitted successfully! We will get back to you soon.'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to submit message']);
    }
}
?>