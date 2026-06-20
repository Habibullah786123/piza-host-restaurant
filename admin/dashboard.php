<?php
$page_title = "Dashboard";
require_once __DIR__ . '/includes/header.php';
// Get stats
$menu_count = $conn->query("SELECT COUNT(*) as count FROM menu_items")->fetch_assoc()['count'];
$orders_count = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$reservations_count = $conn->query("SELECT COUNT(*) as count FROM reservations")->fetch_assoc()['count'];
$messages_count = $conn->query("SELECT COUNT(*) as count FROM messages WHERE is_read = 0")->fetch_assoc()['count'];

// Recent orders
$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

// Recent reservations
$recent_reservations = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC LIMIT 5");
?>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Menu Items</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $menu_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-utensils stats-icon text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard border-left-success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Orders</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $orders_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart stats-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard border-left-info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Reservations</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $reservations_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-alt stats-icon text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-dashboard border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Unread Messages</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $messages_count; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-envelope stats-icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Recent Orders</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($order = $recent_orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($order['status']) {
                                            case 'pending': echo 'warning'; break;
                                            case 'confirmed': echo 'info'; break;
                                            case 'preparing': echo 'primary'; break;
                                            case 'delivered': echo 'success'; break;
                                            case 'cancelled': echo 'danger'; break;
                                        }
                                    ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <a href="orders/" class="btn btn-primary btn-sm">View All Orders</a>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Recent Reservations</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Date & Time</th>
                                <th>Party Size</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($reservation = $recent_reservations->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $reservation['customer_name']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($reservation['reservation_date'])); ?> at <?php echo date('g:i A', strtotime($reservation['reservation_time'])); ?></td>
                                <td><?php echo $reservation['party_size']; ?> people</td>
                                <td>
                                    <span class="badge bg-<?php 
                                        switch($reservation['status']) {
                                            case 'pending': echo 'warning'; break;
                                            case 'confirmed': echo 'success'; break;
                                            case 'cancelled': echo 'danger'; break;
                                            case 'completed': echo 'info'; break;
                                        }
                                    ?>">
                                        <?php echo ucfirst($reservation['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <a href="reservations/" class="btn btn-primary btn-sm">View All Reservations</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>