<?php
$page_title = "View Order";
require_once dirname(__DIR__) . '/includes/header.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get order details
$order_stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$order_stmt->bind_param("i", $id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$order = $order_result->fetch_assoc();

// Get order items
$items_stmt = $conn->prepare("
    SELECT oi.*, mi.name, mi.image_url 
    FROM order_items oi 
    JOIN menu_items mi ON oi.menu_item_id = mi.id 
    WHERE oi.order_id = ?
");
$items_stmt->bind_param("i", $id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();

// Handle status update
if (isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    
    $update_stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update_stmt->bind_param("si", $new_status, $id);
    
    if ($update_stmt->execute()) {
        $order['status'] = $new_status;
        $success_msg = "Order status updated successfully!";
    } else {
        $error_msg = "Failed to update order status: " . $conn->error;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Order Details #<?php echo $order['id']; ?></h1>
    <a href="index.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Orders
    </a>
</div>

<?php if (isset($success_msg)): ?>
    <div class="alert alert-success"><?php echo $success_msg; ?></div>
<?php endif; ?>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order Items</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($item = $items_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if (!empty($item['image_url'])): ?>
                                            <img src="../<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>" style="width: 50px; height: 50px; object-fit: cover;" class="mr-3">
                                        <?php endif; ?>
                                        <div>
                                            <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                            <tr>
                                <td colspan="3" class="text-right"><strong>Subtotal</strong></td>
                                <td><strong>$<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order Information</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label><strong>Status</strong></label>
                        <select name="status" class="form-control">
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="preparing" <?php echo $order['status'] == 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                            <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary btn-block">Update Status</button>
                </form>
                
                <hr>
                
                <div class="mb-3">
                    <label><strong>Order Date</strong></label>
                    <p><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Total Amount</strong></label>
                    <p class="h5 text-primary">$<?php echo number_format($order['total_amount'], 2); ?></p>
                </div>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Customer Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label><strong>Name</strong></label>
                    <p><?php echo htmlspecialchars($order['customer_name']); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Email</strong></label>
                    <p><?php echo htmlspecialchars($order['customer_email']); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Phone</strong></label>
                    <p><?php echo htmlspecialchars($order['customer_phone']); ?></p>
                </div>
                
                <div class="mb-3">
                    <label><strong>Delivery Address</strong></label>
                    <p><?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></p>
                </div>
                
                <?php if (!empty($order['order_notes'])): ?>
                <div class="mb-3">
                    <label><strong>Order Notes</strong></label>
                    <p><?php echo nl2br(htmlspecialchars($order['order_notes'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>