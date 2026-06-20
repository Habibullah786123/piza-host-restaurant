<?php
require_once 'user/includes/config.php';
require_once 'user/includes/auth.php';
require_once 'user/includes/csrf.php';

$pageTitle = "Checkout - We Feast";

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: user/login.php?redirect=checkout.php");
    exit();
}

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Calculate cart totals
$total_items = 0;
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['quantity'];
    $total_price += $item['price'] * $item['quantity'];
}

// Process checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCsrfToken()) {
        $error = "Invalid CSRF token. Please try again.";
    } else {
        // Get user info
        $user = getUser();

        // Get form data
        $delivery_address = isset($_POST['delivery_address']) ? trim($_POST['delivery_address']) : '';
        $delivery_instructions = isset($_POST['delivery_instructions']) ? trim($_POST['delivery_instructions']) : '';
        $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';

        // Validate form data
        if (empty($delivery_address) || empty($payment_method)) {
            $error = "Please fill in all required fields.";
        } else {
            // Calculate final totals
            $delivery_fee = 50;
            $tax = round($total_price * 0.1, 2);
            $final_total = $total_price + $delivery_fee + $tax;

            // Create order in database
            $stmt = $conn->prepare("INSERT INTO orders (user_id, guest_name, guest_email, total, status, payment_method, payment_status, delivery_address, delivery_instructions) VALUES (?, ?, ?, ?, 'pending', ?, 'unpaid', ?, ?)");
            $stmt->bind_param("issssss", $user['id'], $user['full_name'], $user['email'], $final_total, $payment_method, $delivery_address, $delivery_instructions);

            if ($stmt->execute()) {
                $order_id = $conn->insert_id;

                // Add order items
                foreach ($_SESSION['cart'] as $item) {
                    $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                    $stmt->execute();
                }

                // Clear the cart
                unset($_SESSION['cart']);

                // Redirect to order confirmation page
                header("Location: order_confirmation.php?order_id=" . $order_id);
                exit();
            } else {
                $error = "Failed to place your order. Please try again later.";
            }

            $stmt->close();
        }
    }
}

// Get user info
$user = getUser();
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
      <a href="cart.php" class="cart-btn">
        <i class="fas fa-shopping-cart"></i>
        <?php if (!empty($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
          <span class="cart-count"><?php echo count($_SESSION['cart']); ?></span>
        <?php endif; ?>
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

  <div class="page-container">
    <div class="page-header">
      <h1>Checkout</h1>
      <p>Complete your order</p>
    </div>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="checkout-container">
      <div class="checkout-steps">
        <div class="step active">
          <div class="step-number">1</div>
          <div class="step-info">
            <div class="step-title">Delivery Information</div>
          </div>
        </div>
        <div class="step">
          <div class="step-number">2</div>
          <div class="step-info">
            <div class="step-title">Payment</div>
          </div>
        </div>
        <div class="step">
          <div class="step-number">3</div>
          <div class="step-info">
            <div class="step-title">Confirmation</div>
          </div>
        </div>
      </div>

      <form method="post" action="" class="checkout-form">
        <?php echo generateCsrfToken(); ?>

        <div class="checkout-section">
          <h2>Delivery Information</h2>

          <div class="form-row">
            <div class="form-group">
              <label for="full-name">Full Name</label>
              <input type="text" id="full-name" name="full_name" value="<?php echo isset($user['full_name']) ? htmlspecialchars($user['full_name']) : ''; ?>" required>
            </div>
            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" value="<?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : ''; ?>" required>
            </div>
          </div>

          <div class="form-group">
            <label for="delivery-address">Delivery Address</label>
            <textarea id="delivery-address" name="delivery_address" rows="3" required><?php echo isset($user['address']) ? htmlspecialchars($user['address']) : ''; ?></textarea>
          </div>

          <div class="form-group">
            <label for="delivery-instructions">Delivery Instructions (Optional)</label>
            <textarea id="delivery-instructions" name="delivery_instructions" rows="2" placeholder="Any special instructions for delivery..."></textarea>
          </div>
        </div>

        <div class="checkout-section">
          <h2>Order Summary</h2>

          <div class="order-items">
            <?php foreach ($_SESSION['cart'] as $item): ?>
            <div class="order-item">
              <div class="item-details">
                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                <span class="item-quantity">Qty: <?php echo htmlspecialchars($item['quantity']); ?></span>
              </div>
              <div class="item-price">Rs <?php echo htmlspecialchars($item['price'] * $item['quantity']); ?></div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="order-summary">
            <div class="summary-row">
              <span>Subtotal</span>
              <span>Rs <?php echo htmlspecialchars($total_price); ?></span>
            </div>
            <div class="summary-row">
              <span>Delivery Fee</span>
              <span>Rs 50</span>
            </div>
            <div class="summary-row">
              <span>Tax</span>
              <span>Rs <?php echo round($total_price * 0.1, 2); ?></span>
            </div>
            <div class="summary-row total">
              <span>Total</span>
              <span>Rs <?php echo htmlspecialchars($total_price + 50 + round($total_price * 0.1, 2)); ?></span>
            </div>
          </div>
        </div>

        <div class="checkout-section">
          <h2>Payment Method</h2>

          <div class="payment-methods">
            <div class="payment-method">
              <input type="radio" id="cash" name="payment_method" value="cash on delivery" checked>
              <label for="cash">
                <i class="fas fa-money-bill-wave"></i>
                <span>Cash on Delivery</span>
              </label>
            </div>

            <div class="payment-method">
              <input type="radio" id="card" name="payment_method" value="credit card">
              <label for="card">
                <i class="fas fa-credit-card"></i>
                <span>Credit/Debit Card</span>
              </label>
            </div>

            <div class="payment-method">
              <input type="radio" id="upi" name="payment_method" value="upi">
              <label for="upi">
                <i class="fas fa-mobile-alt"></i>
                <span>UPI Payment</span>
              </label>
            </div>
          </div>

          <div class="form-actions">
            <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
            <button type="submit" class="btn btn-primary">Place Order</button>
          </div>
        </div>
      </form>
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

      // Form validation
      const checkoutForm = document.querySelector('.checkout-form');
      checkoutForm.addEventListener('submit', function(e) {
        // Basic client-side validation
        const deliveryAddress = document.getElementById('delivery-address').value.trim();
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;

        if (!deliveryAddress) {
          e.preventDefault();
          alert('Please enter a delivery address.');
        }
      });
    });
  </script>
</body>
</html>