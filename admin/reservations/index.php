<?php
$page_title = "Reservation Management";
require_once dirname(__DIR__) . '/includes/header.php';

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';

// Build query with filters
$query = "SELECT * FROM reservations WHERE 1=1";
$params = [];
$types = '';

if (!empty($status_filter)) {
    $query .= " AND status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if (!empty($date_filter)) {
    $query .= " AND DATE(reservation_date) = ?";
    $params[] = $date_filter;
    $types .= 's';
}

$query .= " ORDER BY reservation_date DESC, reservation_time DESC";

// Prepare and execute query
$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$reservations = $stmt->get_result();

// Handle status update
if (isset($_POST['update_status'])) {
    $reservation_id = intval($_POST['reservation_id']);
    $new_status = $_POST['status'];
    
    $update_stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
    $update_stmt->bind_param("si", $new_status, $reservation_id);
    
    if ($update_stmt->execute()) {
        $success_msg = "Reservation status updated successfully!";
    } else {
        $error_msg = "Failed to update reservation status: " . $conn->error;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Reservation Management</h1>
</div>

<?php if (isset($success_msg)): ?>
    <div class="alert alert-success"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">All Reservations</h6>
        
        <form method="GET" class="form-inline">
            <div class="form-group mr-2">
                <select class="form-control" name="status" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <div class="form-group mr-2">
                <input type="date" class="form-control" name="date" value="<?php echo $date_filter; ?>" onchange="this.form.submit()">
            </div>
            <a href="index.php" class="btn btn-secondary">Clear Filters</a>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Date & Time</th>
                        <th>Party Size</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($reservation = $reservations->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $reservation['id']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($reservation['customer_name']); ?><br>
                            <small><?php echo htmlspecialchars($reservation['customer_email']); ?></small><br>
                            <small><?php echo htmlspecialchars($reservation['customer_phone']); ?></small>
                        </td>
                        <td>
                            <?php echo date('M j, Y', strtotime($reservation['reservation_date'])); ?><br>
                            <?php echo date('g:i A', strtotime($reservation['reservation_time'])); ?>
                        </td>
                        <td><?php echo $reservation['party_size']; ?> people</td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="pending" <?php echo $reservation['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $reservation['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="cancelled" <?php echo $reservation['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    <option value="completed" <?php echo $reservation['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="view.php?id=<?php echo $reservation['id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>