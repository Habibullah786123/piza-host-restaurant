<?php
require_once __DIR__ . '/config.php';

// Generate a new CSRF token
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Get CSRF token for form input
function csrf_input() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . escape($token) . '">';
}

// Validate CSRF token
function validateCsrfToken() {
    if (empty($_POST['csrf_token'])) {
        return false;
    }

    return isset($_SESSION['csrf_token']) && 
           hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// Regenerate CSRF token (should be done after successful form submission)
function regenerateCsrfToken() {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>