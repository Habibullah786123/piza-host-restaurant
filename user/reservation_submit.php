<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/mail_helper.php';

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
            submitReservation();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
    logError("Reservation error: " . $e->getMessage());
}

// Function to submit a reservation
function submitReservation() {
    global $conn;

    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $partySize = isset($_POST['party_size']) ? (int)$_POST['party_size'] : 0;
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $time = isset($_POST['time']) ? trim($_POST['time']) : '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($partySize) || empty($date) || empty($time)) {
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

    // Validate party size
    if ($partySize < 1 || $partySize > 20) {
        http_response_code(400);
        echo json_encode(['error' => 'Party size must be between 1 and 20']);
        return;
    }

    // Validate date (not in the past)
    $reservationDate = date('Y-m-d', strtotime($date));
    $today = date('Y-m-d');

    if ($reservationDate < $today) {
        http_response_code(400);
        echo json_encode(['error' => 'Reservation date cannot be in the past']);
        return;
    }

    // Validate time (between 9 AM and 10 PM)
    $reservationTime = date('H:i', strtotime($time));
    $openingTime = '09:00';
    $closingTime = '22:00';

    if ($reservationTime < $openingTime || $reservationTime > $closingTime) {
        http_response_code(400);
        echo json_encode(['error' => 'Reservation time must be between 9 AM and 10 PM']);
        return;
    }

    // Get user ID if logged in
    $userId = null;
    if (isLoggedIn()) {
        $userId = getUserId();
    }

    // Insert reservation
    $stmt = $conn->prepare("INSERT INTO reservations (user_id, full_name, email, phone, party_size, reserve_date, reserve_time, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
    $stmt->bind_param("isssiss", $userId, $name, $email, $phone, $partySize, $reservationDate, $reservationTime);

    if ($stmt->execute()) {
        $reservationId = $conn->insert_id;

        // Send reservation confirmation email
        sendReservationConfirmationEmail($email, $name, $reservationId, $reservationDate, $reservationTime, $partySize);

        // Return success response
        echo json_encode([
            'success' => true,
            'reservation_id' => $reservationId,
            'message' => 'Reservation submitted successfully! You will receive a confirmation email shortly.'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to submit reservation']);
    }
}
?>