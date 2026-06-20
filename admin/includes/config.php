<?php
// admin/includes/config.php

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
    $conn->set_charset("utf8");
}

// Base URL define only once
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/dishes/admin/');
?>
