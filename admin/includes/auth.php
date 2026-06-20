<?php
require_once __DIR__ . '/config.php';

// example auth check function (if you have one)
function checkAuth() {
    if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

// Admin login function
function adminLogin($username, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM admins WHERE username = ? AND status = 'active'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            
            // Update last login
            $update_stmt = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $update_stmt->bind_param("i", $admin['id']);
            $update_stmt->execute();
            
            return true;
        }
    }
    
    return false;
}
?>