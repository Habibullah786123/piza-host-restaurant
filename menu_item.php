<?php
require_once 'user/includes/config.php';
require_once 'user/includes/auth.php';

$pageTitle = "Menu Item - We Feast";
$currentPage = "menu_item";

// Get menu item ID from URL
$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($item_id <= 0) {
    // Redirect to menu page if invalid ID
    header("Location: menu.php");
    exit();
}

// Get menu item details
$menu_item = null;
$result = $conn->query("SELECT * FROM menu_items WHERE id = $item_id");
if ($result && $result->num_rows > 0) {
    $menu_item = $result->fetch_assoc();
}

// If item not found, redirect to menu
if (!$menu_item) {
    header("Location: menu.php");
    exit();
}

// Get related items from the same category
$related_items = [];
$result = $conn->query("SELECT * FROM menu_items WHERE category_id = " . (int)$menu_item['category_id'] . " AND id != $item_id LIMIT 4");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $related_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle . ' - ' . $menu_item['title']); ?></title>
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
      <?php if (isLoggedIn()): ?>
        <a href="user/profile.php" class="profile-btn">
          <i class="fas fa-user"></i> Profile
        </a>
      <?php else: ?>
        <a href="user/login.php" class="login-btn">Login</a>
      <?php endif; ?>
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
      <?php if (isLoggedIn()): ?>
        <a href="user/profile.php">My Profile</a>
        <a href="user/orders.php">My Orders</a>
        <a href="user/logout.php">Logout</a>
      <?php else: ?>
        <a href="user/login.php">Login</a>
        <a href="user/register.php">Register</a>
      <?php endif; ?>
    </nav>
  </aside>

  <div class="page-container">
    <div class="breadcrumb">
      <a href="index.php">Home</a>
      <a href="menu.php">Menu</a>
      <span><?php echo htmlspecialchars($menu_item['title']); ?></span>
    </div>

    <div class="menu-item-detail">
      <div class="item-main">
        <div class="item-image">
          <img src="<?php echo htmlspecialchars($menu_item['image']); ?>" alt="<?php echo htmlspecialchars($menu_item['title']); ?>">
        </div>

        <div class="item-info">
          <h1><?php echo htmlspecialchars($menu_item['title']); ?></h1>

          <div class="item-price">
            <span>Rs <?php echo htmlspecialchars($menu_item['price']); ?></span>
          </div>

          <div class="item-description">
            <p><?php echo nl2br(htmlspecialchars($menu_item['description'])); ?></p>
          </div>

          <?php if ($menu_item['is_available']): ?>
          <div class="item-actions">
            <form method="post" action="cart.php" class="add-to-cart-form">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($menu_item['id']); ?>">
              <div class="quantity-selector">
                <button type="button" class="qty-btn" data-action="dec">-</button>
                <input type="number" name="quantity" value="1" min="1" class="qty-input">
                <button type="button" class="qty-btn" data-action="inc">+</button>
              </div>
              <button type="submit" class="btn btn-primary add-to-cart-btn">Add to Cart</button>
            </form>
          </div>
          <?php else: ?>
          <div class="item-unavailable">
            <p>Currently unavailable</p>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="item-details">
        <div class="detail-card">
          <h3>Ingredients</h3>
          <p><?php echo isset($menu_item['ingredients']) ? nl2br(htmlspecialchars($menu_item['ingredients'])) : 'Premium ingredients carefully selected for your dining pleasure.'; ?></p>
        </div>

        <div class="detail-card">
          <h3>Allergen Information</h3>
          <p><?php echo isset($menu_item['allergens']) ? nl2br(htmlspecialchars($menu_item['allergens'])) : 'Please contact us for detailed allergen information.'; ?></p>
        </div>

        <div class="detail-card">
          <h3>Nutritional Information</h3>
          <p><?php echo isset($menu_item['nutrition']) ? nl2br(htmlspecialchars($menu_item['nutrition'])) : 'Nutritional information available upon request.'; ?></p>
        </div>
      </div>
    </div>

    <?php if (!empty($related_items)): ?>
    <div class="related-items">
      <h2>You May Also Like</h2>
      <div class="related-grid">
        <?php foreach ($related_items as $item): ?>
        <div class="related-card">
          <div class="card-image">
            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
          </div>
          <div class="card-content">
            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
            <p><?php echo htmlspecialchars(substr($item['description'], 0, 70)) . '...'; ?></p>
            <div class="card-footer">
              <span class="price">Rs <?php echo htmlspecialchars($item['price']); ?></span>
              <a href="menu_item.php?id=<?php echo htmlspecialchars($item['id']); ?>" class="view-details">View Details</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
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

      // Quantity buttons
      const qtyButtons = document.querySelectorAll('.qty-btn');
      qtyButtons.forEach(button => {
        button.addEventListener('click', function() {
          const qtyInput = this.closest('.quantity-selector').querySelector('.qty-input');
          let qty = parseInt(qtyInput.value);

          if (this.dataset.action === 'inc') {
            qty++;
          } else if (this.dataset.action === 'dec' && qty > 1) {
            qty--;
          }

          qtyInput.value = qty;
        });
      });
    });
  </script>
</body>
</html>