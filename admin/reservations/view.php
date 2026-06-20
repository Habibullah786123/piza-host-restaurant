<?php
$page_title = "View Reservation";
require_once dirname(__DIR__) . '/includes/header.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get reservation details
$stmt = $conn->prepare("SELECT * FROM reservations WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$reservation = $result->fetch_assoc();

// Handle status update
if (isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    
    $update_stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
    $update_stmt->bind_param("si", $new_status, $id);
    
    if ($update_stmt->execute()) {
        $reservation['status'] = $new_status;
        $success_msg = "Reservation status updated successfully!";
    } else {
        $error_msg = "Failed to update reservation status: " . $conn->error;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Reservation Details #<?php echo $reservation['id']; ?></h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reservations
    </a>
</div>

<?php if (isset($success_msg)): ?>
    <div class="alert alert-success"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Reservation Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label><strong>Status</strong></label>
                        <select name="status" class="form-control">
                            <option value="pending" <?php echo $reservation['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $reservation['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $reservation['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="completed" <?php echo $reservation['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary btn-block">Update Status</button>
                </form>
                
                <hr>
                
                <div class="mb-3">
                    <label><strong>Reservation Date & Time</strong></label>
                    <p>
                        <?php echo date('M j, Y', strtotime($reservation['reservation_date'])); ?><br>
                        <?php echo date('g:i A', strtotime($reservation['reservation_time'])); ?>
                    </p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Party Size</strong></label>
                    <p><?php echo $reservation['party_size']; ?> people</p>
                </div>
                
                <?php if (!empty($reservation['special_requests'])): ?>
                <div class="mb-3">
                    <label><strong>Special Requests</strong></label>
                    <p><?php echo nl2br(htmlspecialchars($reservation['special_requests'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Customer Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label><strong>Name</strong></label>
                    <p><?php echo htmlspecialchars($reservation['customer_name']); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Email</strong></label>
                    <p><?php echo htmlspecialchars($reservation['customer_email']); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Phone</strong></label>
                    <p><?php echo htmlspecialchars($reservation['customer_phone']); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Reservation Made On</strong></label>
                    <p><?php echo date('M j, Y g:i A', strtotime($reservation['created_at'])); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>