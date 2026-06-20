<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = "Cancel Reservation - We Feast";

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php?redirect=cancel_reservation.php");
    exit();
}

// Get reservation ID from URL
$reservation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($reservation_id <= 0) {
    header("Location: reservations.php");
    exit();
}

// Get reservation details
$reservation = null;
$result = $conn->query("SELECT * FROM reservations WHERE id = $reservation_id AND user_id = " . $_SESSION['user_id']);
if ($result && $result->num_rows > 0) {
    $reservation = $result->fetch_assoc();
}

// If reservation not found, redirect to reservations
if (!$reservation) {
    header("Location: reservations.php");
    exit();
}

// Process cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if reservation can be cancelled (only pending or confirmed reservations)
    if ($reservation['status'] === 'pending' || $reservation['status'] === 'confirmed') {
        // Update reservation status to cancelled
        $stmt = $conn->prepare("UPDATE reservations SET status = 'cancelled', cancellation_reason = ? WHERE id = ?");
        $cancellation_reason = isset($_POST['cancellation_reason']) ? trim($_POST['cancellation_reason']) : '';
        $stmt->bind_param("si", $cancellation_reason, $reservation_id);

        if ($stmt->execute()) {
            // Send cancellation confirmation email
            sendCancellationConfirmation($reservation['email'], $reservation['full_name'], $reservation['reserve_date'], $reservation['reserve_time'], $reservation_id);

            // Redirect to reservations page with success message
            header("Location: reservations.php?cancelled=1");
            exit();
        }

        $stmt->close();
    }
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

  <div class="page-container">
    <div class="page-header">
      <h1>Cancel Reservation</h1>
      <p>Are you sure you want to cancel your reservation?</p>
    </div>

    <div class="cancel-reservation-container">
      <div class="reservation-preview">
        <h2>Reservation Details</h2>
        <div class="preview-card">
          <div class="preview-item">
            <span class="preview-label">Reservation #:</span>
            <span class="preview-value">#<?php echo htmlspecialchars($reservation['id']); ?></span>
          </div>
          <div class="preview-item">
            <span class="preview-label">Date:</span>
            <span class="preview-value"><?php echo date('F j, Y', strtotime($reservation['reserve_date'])); ?></span>
          </div>
          <div class="preview-item">
            <span class="preview-label">Time:</span>
            <span class="preview-value"><?php echo date('g:i A', strtotime($reservation['reserve_time'])); ?></span>
          </div>
          <div class="preview-item">
            <span class="preview-label">Party Size:</span>
            <span class="preview-value"><?php echo htmlspecialchars($reservation['party_size']); ?> <?php echo ($reservation['party_size'] == 1) ? 'Person' : 'People'; ?></span>
          </div>
          <div class="preview-item">
            <span class="preview-label">Status:</span>
            <span class="preview-value status-<?php echo htmlspecialchars($reservation['status']); ?>">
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
        </div>
      </div>

      <div class="cancellation-form">
        <h2>Cancellation Information</h2>
        <form method="post" action="" class="cancel-form">
          <div class="form-group">
            <label for="cancellation-reason">Reason for Cancellation (Optional)</label>
            <textarea id="cancellation-reason" name="cancellation_reason" rows="3" placeholder="Please let us know why you're cancelling your reservation..."></textarea>
          </div>

          <div class="cancellation-notice">
            <i class="fas fa-info-circle"></i>
            <p>Please note that cancelling your reservation may affect your ability to make future reservations if done frequently.</p>
          </div>

          <div class="form-actions">
            <a href="reservations.php" class="btn btn-secondary">Back to Reservations</a>
            <button type="submit" class="btn btn-danger">Cancel Reservation</button>
          </div>
        </form>
      </div>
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

      // Form confirmation
      const cancelForm = document.querySelector('.cancel-form');
      cancelForm.addEventListener('submit', function(e) {
        if (!confirm('Are you sure you want to cancel this reservation? This action cannot be undone.')) {
          e.preventDefault();
        }
      });
    });
  </script>
</body>
</html>