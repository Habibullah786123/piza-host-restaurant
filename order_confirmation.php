<?php
require_once 'user/includes/config.php';
require_once 'user/includes/auth.php';

$pageTitle = "Order Confirmation - We Feast";

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: user/login.php?redirect=order_confirmation.php");
    exit();
}

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    header("Location: index.php");
    exit();
}

// Get order details
$order = null;
$result = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = " . $_SESSION['user_id']);
if ($result && $result->num_rows > 0) {
    $order = $result->fetch_assoc();
}

// If order not found, redirect to home
if (!$order) {
    header("Location: index.php");
    exit();
}

// Get order items
$order_items = [];
$result = $conn->query("SELECT mi.*, oi.quantity, oi.price as item_price FROM order_items oi JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = $order_id");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $order_items[] = $row;
    }
}

// Calculate order totals
$order_total = $order['total'];
$delivery_fee = 50;
$tax = round(($order_total - $delivery_fee) * 0.1, 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="responsive.css">
</head>
<body>
  <div class="header">
    <a href="index.php" class="logo"><span style="font-size:22px;color:#111;">●</span> We Feast</a>

    <div class="center-nav" aria-hidden="false">
      <a href="break.php">Breakfast</a>
      <a href="break.php">Lunch</a>
      <a href="break.php">Dinner</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
    </div>

    <div class="header-actions">
      <a href="user/profile.php" class="profile-btn">
        <i class="fas fa-user"></i> Profile
      </a>
      <a href="user/orders.php" class="orders-btn">
        <i class="fas fa-receipt"></i> Orders
      </a>
      <button class="menu-icon" aria-label="Toggle menu" aria-expanded="false" type="button">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>

  <!-- Right-side off-canvas menu -->
  <aside class="side-menu" aria-hidden="true" aria-label="Site menu">
    <button class="close-menu" aria-label="Close menu" type="button">✕</button>
    <nav>
      <a href="index.php">Home</a>
      <a href="break.php">Breakfast</a>
      <a href="break.php">Lunch</a>
      <a href="break.php">Dinner</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="user/profile.php">My Profile</a>
      <a href="user/orders.php">My Orders</a>
      <a href="user/logout.php">Logout</a>
    </nav>
  </aside>

  <div class="confirmation-container">
    <div class="confirmation-header">
      <div class="confirmation-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <h1>Order Confirmed!</h1>
      <p>Thank you for your order. We've received it and are preparing your delicious meal.</p>
    </div>

    <div class="order-number">
      <h2>Order #<?php echo htmlspecialchars($order['id']); ?></h2>
      <p>Estimated delivery time: 45-60 minutes</p>
    </div>

    <div class="order-details">
      <div class="details-section">
        <h3>Order Summary</h3>
        <div class="order-items">
          <?php foreach ($order_items as $item): ?>
          <div class="order-item">
            <div class="item-details">
              <h4><?php echo htmlspecialchars($item['title']); ?></h4>
              <span class="item-quantity">Qty: <?php echo htmlspecialchars($item['quantity']); ?></span>
            </div>
            <div class="item-price">Rs <?php echo htmlspecialchars($item['item_price'] * $item['quantity']); ?></div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="order-summary">
          <div class="summary-row">
            <span>Subtotal</span>
            <span>Rs <?php echo htmlspecialchars($order_total - $delivery_fee - $tax); ?></span>
          </div>
          <div class="summary-row">
            <span>Delivery Fee</span>
            <span>Rs <?php echo htmlspecialchars($delivery_fee); ?></span>
          </div>
          <div class="summary-row">
            <span>Tax</span>
            <span>Rs <?php echo htmlspecialchars($tax); ?></span>
          </div>
          <div class="summary-row total">
            <span>Total</span>
            <span>Rs <?php echo htmlspecialchars($order_total); ?></span>
          </div>
        </div>
      </div>

      <div class="details-section">
        <h3>Delivery Information</h3>
        <div class="delivery-info">
          <div class="info-row">
            <span class="info-label">Payment Method:</span>
            <span class="info-value"><?php echo htmlspecialchars($order['payment_method']); ?></span>
          </div>
          <div class="info-row">
            <span class="info-label">Delivery Address:</span>
            <span class="info-value"><?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?></span>
          </div>
          <?php if (!empty($order['delivery_instructions'])): ?>
          <div class="info-row">
            <span class="info-label">Special Instructions:</span>
            <span class="info-value"><?php echo nl2br(htmlspecialchars($order['delivery_instructions'])); ?></span>
          </div>
          <?php endif; ?>
          <div class="info-row">
            <span class="info-label">Order Date:</span>
            <span class="info-value"><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></span>
          </div>
        </div>
      </div>
    </div>

    <div class="order-actions">
      <a href="index.php" class="btn btn-primary">Back to Home</a>
      <a href="user/orders.php" class="btn btn-secondary">View Order Status</a>
    </div>

    <div class="next-steps">
      <h3>What Happens Next?</h3>
      <ul>
        <li><i class="fas fa-check"></i> Your order has been confirmed and is being prepared</li>
        <li><i class="fas fa-motorcycle"></i> Our delivery partner will pick up your order shortly</li>
        <li><i class="fas fa-map-marker-alt"></i> Track your order in real-time through your profile</li>
      </ul>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Mobile menu toggle
      const menuIcon = document.querySelector('.menu-icon');
      const sideMenu = document.querySelector('.side-menu');
      const closeMenu = document.querySelector('.close-menu');

      menuIcon.addEventListener('click', function() {
        sideMenu.classList.remove('hidden');
        sideMenu.setAttribute('aria-hidden', 'false');
        menuIcon.setAttribute('aria-expanded', 'true');
      });

      closeMenu.addEventListener('click', function() {
        sideMenu.classList.add('hidden');
        sideMenu.setAttribute('aria-hidden', 'true');
        menuIcon.setAttribute('aria-expanded', 'false');
      });
    });
  </script>
</body>
</html>