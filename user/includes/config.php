<?php
// user/includes/config.php

// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database constants (define only if not defined)
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'wefeast_piza');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

// Database connection (only once)
if (!isset($conn) || !($conn instanceof mysqli)) {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
}

// Update BASE_URL for user panel
if (!defined('BASE_URL_USER')) define('BASE_URL_USER', 'http://localhost/piza%20host/');

// Define upload directory
if (!defined('UPLOAD_DIR')) define('UPLOAD_DIR', __DIR__ . '/../../uploads/');
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

// Define logs directory
if (!defined('LOG_DIR')) define('LOG_DIR', __DIR__ . '/../../logs/');
if (!file_exists(LOG_DIR)) {
    mkdir(LOG_DIR, 0777, true);
}

// Email configuration
if (!defined('SMTP_HOST')) define('SMTP_HOST', 'smtp.gmail.com');
if (!defined('SMTP_PORT')) define('SMTP_PORT', '587');
if (!defined('SMTP_USERNAME')) define('SMTP_USERNAME', 'your_email@gmail.com');
if (!defined('SMTP_PASSWORD')) define('SMTP_PASSWORD', 'your_app_password');
if (!defined('FROM_EMAIL')) define('FROM_EMAIL', 'noreply@wefeast.com');
if (!defined('FROM_NAME')) define('FROM_NAME', 'WeFeast Restaurant');

// Set default timezone
date_default_timezone_set('America/New_York');

// Error logging
function logError($message) {
    $logFile = LOG_DIR . 'error_' . date('Y-m-d') . '.log';
    $error = date('[Y-m-d H:i:s]') . ' ' . $message . PHP_EOL;
    file_put_contents($logFile, $error, FILE_APPEND);
}

// Function to escape output
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>