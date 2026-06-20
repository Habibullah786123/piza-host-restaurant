<?php
// admin/users/delete.php
require_once dirname(__DIR__) . '/includes/header.php';

checkAuth();

// Only superadmin can delete admin users
if ($_SESSION['admin_role'] !== 'superadmin') {
    header("Location: ../dashboard.php?error=unauthorized");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php?error=missing_id");
    exit();
}

$id = intval($_GET['id']);

// Prevent deleting current logged-in admin
if ($id == $_SESSION['admin_id']) {
    header("Location: index.php?error=cannot_delete_self");
    exit();
}

$stmt = $conn->prepare("DELETE FROM admins WHERE id = ?");
if (!$stmt) {
    header("Location: index.php?error=stmt_error");
    exit();
}
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?deleted=1");
exit();
?>