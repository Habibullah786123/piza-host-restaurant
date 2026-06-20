<?php
require_once 'user/includes/config.php';
require_once 'user/includes/auth.php';

$pageTitle = "Full Menu - We Feast";
$currentPage = "menu";

// Get all categories
$categories = [];
$result = $conn->query("SELECT * FROM categories ORDER BY sort_order");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Get all menu items grouped by category
$menu_items_by_category = [];
foreach ($categories as $category) {
    $result = $conn->query("SELECT * FROM menu_items WHERE category_id = " . (int)$category['id'] . " ORDER BY name");
    if ($result) {
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        if (!empty($items)) {
            $menu_items_by_category[$category['id']] = [
                'category' => $category,
                'items' => $items
            ];
        }
    }
}

// Search functionality
$search_results = [];
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search_query)) {
    $search_query = $conn->real_escape_string($search_query);
    $result = $conn->query("SELECT * FROM menu_items WHERE title LIKE '%$search_query%' OR description LIKE '%$search_query%' ORDER BY title");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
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
    <div class="page-header">
      <h1>Our Menu</h1>
      <p>Discover our delicious offerings</p>
    </div>

    <!-- Search Section -->
    <div class="menu-search">
      <form method="get" action="" class="search-form">
        <div class="search-input-group">
          <input type="text" name="search" placeholder="Search for dishes..." value="<?php echo htmlspecialchars($search_query); ?>">
          <button type="submit"><i class="fas fa-search"></i></button>
        </div>
      </form>
    </div>

    <?php if (!empty($search_query)): ?>
      <div class="search-results">
        <h2>Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h2>

        <?php if (!empty($search_results)): ?>
          <div class="menu-items-grid">
            <?php foreach ($search_results as $item): ?>
            <div class="menu-card">
              <div class="card-image">
                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                <div class="card-overlay">
                  <a href="menu_item.php?id=<?php echo htmlspecialchars($item['id']); ?>" class="view-details">View Details</a>
                </div>
              </div>
              <div class="card-content">
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p><?php echo htmlspecialchars(substr($item['description'], 0, 100)) . '...'; ?></p>
                <div class="card-footer">
                  <span class="price">Rs <?php echo htmlspecialchars($item['price']); ?></span>
                  <a href="cart.php?action=add&item_id=<?php echo htmlspecialchars($item['id']); ?>" class="add-to-cart">Add to Cart</a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="no-results">No items found matching your search.</p>
        <?php endif; ?>

        <a href="menu.php" class="clear-search">Clear Search</a>
      </div>
    <?php else: ?>
      <!-- Menu Categories -->
      <?php foreach ($menu_items_by_category as $category_data): ?>
        <div class="menu-category">
          <div class="category-header">
            <h2><?php echo htmlspecialchars($category_data['category']['name']); ?></h2>
            <div class="category-line"></div>
          </div>

          <div class="menu-items-grid">
            <?php foreach ($category_data['items'] as $item): ?>
            <div class="menu-card">
              <div class="card-image">
                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                <div class="card-overlay">
                  <a href="menu_item.php?id=<?php echo htmlspecialchars($item['id']); ?>" class="view-details">View Details</a>
                </div>
              </div>
              <div class="card-content">
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p><?php echo htmlspecialchars(substr($item['description'], 0, 100)) . '...'; ?></p>
                <div class="card-footer">
                  <span class="price">Rs <?php echo htmlspecialchars($item['price']); ?></span>
                  <a href="cart.php?action=add&item_id=<?php echo htmlspecialchars($item['id']); ?>" class="add-to-cart">Add to Cart</a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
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
    });
  </script>
</body>
</html>