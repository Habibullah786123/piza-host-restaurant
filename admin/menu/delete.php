<?php
// admin/menu/delete.php
require_once dirname(__DIR__) . '/includes/header.php';
checkAuth();

// Only admin roles (superadmin/admin/manager) should get here — you can tighten if desired
if (!isset($_GET['id'])) {
    header("Location: index.php?error=missing_id");
    exit();
}

$id = intval($_GET['id']);

// First fetch image_url so we can unlink local file (if any)
$stmt = $conn->prepare("SELECT image_url FROM menu_items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if ($row) {
    $image_url = $row['image_url'];

    // Delete DB record
    $del = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    $del->close();

    // Try to unlink file if image_url is local (not an http url)
    if (!empty($image_url) && !preg_match('#^https?://#i', $image_url)) {
        // normalize relative path if needed
        $local_path = __DIR__ . '/../' . ltrim($image_url, '/');
        if (file_exists($local_path) && is_writable($local_path)) {
            @unlink($local_path);
        }
    }

    header("Location: index.php?deleted=1");
    exit();
} else {
    header("Location: index.php?error=not_found");
    exit();
}
?>