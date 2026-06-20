<?php
$page_title = "View Message";
require_once dirname(__DIR__) . '/includes/header.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get message details
$stmt = $conn->prepare("SELECT * FROM messages WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$message = $result->fetch_assoc();

// Mark as read
if (!$message['is_read']) {
    $conn->query("UPDATE messages SET is_read = 1 WHERE id = $id");
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Message Details</h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Messages
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Message Content</h6>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h4><?php echo htmlspecialchars($message['subject']); ?></h4>
                    <p class="text-muted">Received on <?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?></p>
                </div>
                
                <div class="message-content">
                    <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Sender Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label><strong>Name</strong></label>
                    <p><?php echo htmlspecialchars($message['name']); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Email</strong></label>
                    <p><?php echo htmlspecialchars($message['email']); ?></p>
                </div>
                
                <div class="mb-3">
                    <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn btn-primary btn-block">
                        <i class="fas fa-reply"></i> Reply
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>