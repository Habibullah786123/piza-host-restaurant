<?php
// 配置文件路径
require_once 'user/includes/config.php';

// 尝试包含认证文件，但不强制登录
try {
    require_once 'user/includes/auth.php';
} catch (Exception $e) {
    // 如果认证文件加载失败，继续执行但不依赖用户登录状态
    // 初始化空变量避免错误
    $featured_items = [];
}

$pageTitle = "We Feast - Restaurant";
$currentPage = "home";

// Get featured menu items
$featured_items = [];
if (isset($conn)) {
    $result = $conn->query("SELECT * FROM menu_items WHERE is_featured = 1 LIMIT 6");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $featured_items[] = $row;
        }
    }
}

// Get categories
$categories = [];
if (isset($conn)) {
    $result = $conn->query("SELECT * FROM categories ORDER BY sort_order");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
}

// Get restaurant info
$restaurant_info = [];
$result = $conn->query("SELECT * FROM restaurant_info LIMIT 1");
if ($result && $result->num_rows > 0) {
    $restaurant_info = $result->fetch_assoc();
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

  <!-- Hero Section -->
  <div class="hero-section">
    <div class="hero-content">
      <h1>Welcome to We Feast</h1>
      <p>Experience culinary excellence with our carefully crafted dishes made from the finest ingredients</p>
      <div class="hero-buttons">
        <a href="break.php" class="btn btn-primary">View Menu</a>
        <a href="about.php" class="btn btn-secondary">Our Story</a>
      </div>
    </div>
    <div class="hero-image">
      <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80" alt="Restaurant Interior">
    </div>
  </div>

  <!-- Featured Items Section -->
  <div class="featured-section">
    <div class="section-header">
      <h2>Featured Items</h2>
      <p>Chef's special selections</p>
    </div>
    <div class="featured-grid">
      <?php foreach ($featured_items as $item): ?>
      <div class="featured-card">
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

  <!-- Categories Section -->
  <div class="categories-section">
    <div class="section-header">
      <h2>Our Menu</h2>
      <p>Browse by category</p>
    </div>
    <div class="categories-grid">
      <?php foreach ($categories as $category): ?>
      <div class="category-card">
        <a href="menu.php?category=<?php echo htmlspecialchars($category['id']); ?>">
          <div class="category-icon">
            <i class="fas fa-utensils"></i>
          </div>
          <h3><?php echo htmlspecialchars($category['name']); ?></h3>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- About Section -->
  <div class="about-section">
    <div class="about-content">
      <h2>About We Feast</h2>
      <p><?php echo isset($restaurant_info['description']) ? htmlspecialchars($restaurant_info['description']) : 
      "Founded in 2010, We Feast began as a small family-owned restaurant with a simple mission: to create memorable dining experiences through exceptional food made with the freshest ingredients. Today, we continue that tradition, serving our community with the same passion and dedication that inspired us from the beginning."; ?></p>
      <div class="about-stats">
        <div class="stat">
          <span class="stat-number"><?php echo isset($restaurant_info['years_experience']) ? htmlspecialchars($restaurant_info['years_experience']) : '13'; ?>+</span>
          <span class="stat-label">Years Experience</span>
        </div>
        <div class="stat">
          <span class="stat-number"><?php echo isset($restaurant_info['dishes_served']) ? htmlspecialchars($restaurant_info['dishes_served']) : '5000'; ?>+</span>
          <span class="stat-label">Dishes Served</span>
        </div>
        <div class="stat">
          <span class="stat-number"><?php echo isset($restaurant_info['happy_customers']) ? htmlspecialchars($restaurant_info['happy_customers']) : '10000'; ?>+</span>
          <span class="stat-label">Happy Customers</span>
        </div>
      </div>
    </div>
    <div class="about-image">
      <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=600&q=80" alt="Restaurant Kitchen">
    </div>
  </div>

  <!-- Testimonials Section -->
  <div class="testimonials-section">
    <div class="section-header">
      <h2>What Our Customers Say</h2>
      <p>Real feedback from our valued guests</p>
    </div>
    <div class="testimonials-slider">
      <div class="testimonial">
        <div class="testimonial-content">
          <p>"The food at We Feast is absolutely exceptional. Every dish is crafted with care and bursting with flavor. This has become my go-to spot for special occasions!"</p>
        </div>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80" alt="Emily Thompson">
          <h4>Emily Thompson</h4>
          <p>Regular Customer</p>
        </div>
      </div>

      <div class="testimonial">
        <div class="testimonial-content">
          <p>"I've been coming to We Feast for years, and the service just keeps getting better. The staff is attentive and the menu offers something for everyone."</p>
        </div>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=100&q=80" alt="James Wilson">
          <h4>James Wilson</h4>
          <p>Food Critic</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Contact Section -->
  <div class="contact-banner">
    <div class="banner-content">
      <h2>Visit Us Today</h2>
      <p>Experience the We Feast difference</p>
      <a href="contact.php" class="btn btn-primary">Get Directions</a>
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

      // Testimonials slider
      const testimonials = document.querySelectorAll('.testimonial');
      let currentTestimonial = 0;

      function showTestimonial(index) {
        testimonials.forEach(testimonial => testimonial.classList.remove('active'));
        testimonials[index].classList.add('active');
      }

      // Auto-rotate testimonials
      setInterval(() => {
        currentTestimonial = (currentTestimonial + 1) % testimonials.length;
        showTestimonial(currentTestimonial);
      }, 5000);
    });
  </script>
</body>
</html>