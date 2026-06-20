<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = "Reservation Confirmation - We Feast";

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php?redirect=reservation_confirmation.php");
    exit();
}

// Get reservation ID from URL
$reservation_id = isset($_GET['reservation_id']) ? (int)$_GET['reservation_id'] : 0;

if ($reservation_id <= 0) {
    header("Location: reservations.php");
    exit();
}

// Get reservation details
$reservation = null;
$result = $conn->query("SELECT r.*, c.name as category_name 
                        FROM reservations r 
                        LEFT JOIN categories c ON r.category_id = c.id 
                        WHERE r.id = $reservation_id AND r.user_id = " . $_SESSION['user_id']);
if ($result && $result->num_rows > 0) {
    $reservation = $result->fetch_assoc();
}

// If reservation not found, redirect to reservations
if (!$reservation) {
    header("Location: reservations.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="../responsive.css">
</head>
<body>
  <div class="header">
    <a href="../index.php" class="logo"><span style="font-size:22px;color:#111;">●</span> We Feast</a>

    <div class="center-nav" aria-hidden="false">
      <a href="../break.php">Breakfast</a>
      <a href="../break.php">Lunch</a>
      <a href="../break.php">Dinner</a>
      <a href="../about.php">About</a>
      <a href="../contact.php">Contact</a>
    </div>

    <div class="header-actions">
      <a href="profile.php" class="profile-btn">
        <i class="fas fa-user"></i> Profile
      </a>
      <a href="../cart.php" class="cart-btn">
        <i class="fas fa-shopping-cart"></i>
      </a>
      <a href="logout.php" class="logout-btn">Logout</a>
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
      <a href="../index.php">Home</a>
      <a href="../break.php">Breakfast</a>
      <a href="../break.php">Lunch</a>
      <a href="../break.php">Dinner</a>
      <a href="../about.php">About</a>
      <a href="../contact.php">Contact</a>
      <a href="profile.php">My Profile</a>
      <a href="orders.php">My Orders</a>
      <a href="reservations.php">My Reservations</a>
      <a href="logout.php">Logout</a>
    </nav>
  </aside>

  <div class="confirmation-container">
    <div class="confirmation-header">
      <div class="confirmation-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <h1>Reservation Confirmed!</h1>
      <p>Thank you for your reservation at We Feast. We've received it and look forward to serving you.</p>
    </div>

    <div class="reservation-details">
      <div class="details-card">
        <h2>Reservation Details</h2>
        <div class="detail-item">
          <span class="detail-label">Reservation #:</span>
          <span class="detail-value"><?php echo htmlspecialchars($reservation['id']); ?></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Date:</span>
          <span class="detail-value"><?php echo date('F j, Y', strtotime($reservation['reserve_date'])); ?></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Time:</span>
          <span class="detail-value"><?php echo date('g:i A', strtotime($reservation['reserve_time'])); ?></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Party Size:</span>
          <span class="detail-value"><?php echo htmlspecialchars($reservation['party_size']); ?> <?php echo ($reservation['party_size'] == 1) ? 'Person' : 'People'; ?></span>
        </div>
        <div class="detail-item">
          <span class="detail-label">Status:</span>
          <span class="detail-value status-<?php echo htmlspecialchars($reservation['status']); ?>">
            <?php 
            switch ($reservation['status']) {
                case 'pending': echo 'Pending Confirmation'; break;
                case 'confirmed': echo 'Confirmed'; break;
                case 'cancelled': echo 'Cancelled'; break;
                default: echo htmlspecialchars($reservation['status']); break;
            }
            ?>
          </span>
        </div>

        <?php if (!empty($reservation['special_requests'])): ?>
        <div class="detail-item">
          <span class="detail-label">Special Requests:</span>
          <span class="detail-value"><?php echo nl2br(htmlspecialchars($reservation['special_requests'])); ?></span>
        </div>
        <?php endif; ?>
      </div>

      <div class="actions-card">
        <h2>Next Steps</h2>
        <div class="action-item">
          <i class="fas fa-calendar-check"></i>
          <div>
            <h3>Save the Date</h3>
            <p>Mark your calendar for <?php echo date('F j, Y', strtotime($reservation['reserve_date'])) . ' at ' . date('g:i A', strtotime($reservation['reserve_time'])); ?></p>
          </div>
        </div>
        <div class="action-item">
          <i class="fas fa-clock"></i>
          <div>
            <h3>Arrive On Time</h3>
            <p>Please arrive 10-15 minutes before your scheduled time</p>
          </div>
        </div>
        <div class="action-item">
          <i class="fas fa-phone"></i>
          <div>
            <h3>Changes Needed?</h3>
            <p>Call us at +1 (555) 123-4567 if you need to modify your reservation</p>
          </div>
        </div>
      </div>
    </div>

    <div class="reservation-actions">
      <a href="reservations.php" class="btn btn-secondary">View All Reservations</a>
      <a href="../index.php" class="btn btn-primary">Back to Home</a>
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