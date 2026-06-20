<?php
// Database connection
require_once 'user/includes/config.php';

// Set page title
$pageTitle = "We Feast — Restaurant";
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

// Set current year for footer
$currentYear = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $pageTitle; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="responsive.css">
</head>
<body>
  <div class="header">
    <a href="index.html" class="logo"><span style="font-size:22px;color:#111;">⬤</span> We Feast</a>

    <!-- Centered nav for laptop/desktop -->
    <div class="center-nav" aria-hidden="false">
      <a href="break.html">Breakfast</a>
      <a href="break.html">Lunch</a>
      <a href="break.html">Dinner</a>
      <a href="about.html">About</a>
      <a href="contact.html">Contact</a>
    </div>

    <!-- Header actions: buttons on the right -->
    <div class="header-actions">
      <button class="online-order-btn">Online Order</button>
      <button class="menu-icon" aria-label="Toggle menu" aria-expanded="false" type="button">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>

  <!-- Page label -->
  <!-- <div class="page-label">Home</div> -->

  <!-- Right-side off-canvas menu (new) -->
  <aside class="side-menu" aria-hidden="true" aria-label="Site menu">
    <button class="close-menu" aria-label="Close menu" type="button">✕</button>
    <nav>
      <a href="break.html">Breakfast</a>
      <a href="break.html">Lunch</a>
      <a href="break.html">Dinner</a>
      <a href="break.html">About</a>
      <a href="break.html">Contact</a>
    </nav>
  </aside>

  <div class="main-section">
    <div class="left">
      <h1 id="main-title">Yummy</h1>
      <h2 id="main-subtitle">Satisfy Your Budsss</h2>
      <p>Hendrerit Vitae Nisi Eget In Scelerisque Sed Vestibulum In Non. Volutpat Lorem Dignissim, Ex Luctus Facilisis Quis In Nunc</p>
      <button class="feast-btn">Feast Now</button>
    </div>
    <div class="circle-bg"></div>
    <div class="food-arc">
      <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=80&q=80" class="food1" />
      <img src="https://images.unsplash.com/photo-1484723050470-2676c56d95ea?auto=format&fit=crop&w=80&q=80" class="food2" />
      <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=220&q=80" class="main-food" />
      <img src="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=80&q=80" class="food3" />
      <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=80&q=80" class="food4" />
      <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=80&q=80" class="food5" />
      <div class="arc-dots">
        <svg>
          <path d="M60,320 Q300,0 540,320" stroke="#4CAF12" stroke-dasharray="10,10" fill="none" stroke-width="2"/>
        </svg>
      </div>
    </div>
    <div class="down-arrow">✔</div>
  </div>

  

  <!-- Menu Preview -->
  <section class="menu-preview">
    <div class="container menu-content">
      <h2 class="section-title">Our Specialties</h2>
      <div class="menu-grid">
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=600&q=80" alt="Margherita Pizza" class="menu-item-image">
          <div class="menu-item-content">
            <h3 class="menu-item-title">Margherita Pizza</h3>
            <p class="menu-item-description">Classic pizza with tomato sauce, mozzarella, and fresh basil</p>
            <div class="menu-item-price">$12.99</div>
          </div>
        </div>
        
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1502741338009-cac2772e18bc?auto=format&fit=crop&w=400&q=80" alt="Pepperoni Pizza" class="menu-item-image">
          <div class="menu-item-content">
            <h3 class="menu-item-title">Pepperoni Pizza</h3>
            <p class="menu-item-description">Spicy pepperoni with mozzarella and our signature tomato sauce</p>
            <div class="menu-item-price">$14.99</div>
          </div>
        </div>
        
        <div class="menu-item">
          <img src="https://images.unsplash.com/photo-1595854341625-f33ee10dbf94?auto=format&fit=crop&w=600&q=80" alt="Truffle Pizza" class="menu-item-image">
          <div class="menu-item-content">
            <h3 class="menu-item-title">Truffle Pizza</h3>
            <p class="menu-item-description">Premium truffle with mushrooms, cheese and aromatic herbs</p>
            <div class="menu-item-price">$18.99</div>
          </div>
        </div>
      </div>
      
      <a href="break.html" class="view-menu-btn">View Full Menu</a>
    </div>
  </section>

    <!-- Features Section -->
  <section class="features">
    <div class="container">
      <h2 class="section-title">Why Choose Us</h2>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-pizza-slice"></i>
          </div>
          <h3 class="feature-title">Fresh Ingredients</h3>
          <p class="feature-description">We use only the freshest ingredients to create our delicious pizzas and dishes.</p>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-fire"></i>
          </div>
          <h3 class="feature-title">Wood-Fired Oven</h3>
          <p class="feature-description">Our traditional wood-fired oven gives our pizzas that authentic taste and texture.</p>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-truck"></i>
          </div>
          <h3 class="feature-title">Fast Delivery</h3>
          <p class="feature-description">Enjoy your favorite meals delivered hot and fresh to your doorstep in no time.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- Responsive Footer -->
  <!-- Responsive Footer -->
<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-content">
      <div class="footer-section">
        <div class="footer-logo">
          <span style="font-size:22px;color:#d44732b9;">⬤</span> 
          <span>We Feast</span>
        </div>
        <p class="footer-description">Delivering delicious meals with quality ingredients and exceptional service since 2023.</p>
        <div class="footer-social">
          <a href="#" aria-label="Instagram" class="social-link">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 16C14.2091 16 16 14.2091 16 12C16 9.79086 14.2091 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M17 3H7C4.79086 3 3 4.79086 3 7V17C3 19.2091 4.79086 21 7 21H17C19.2091 21 21 19.2091 21 17V7C21 4.79086 19.2091 3 17 3Z" stroke="currentColor" stroke-width="2"/>
              <path d="M17.5 7.5C17.7761 7.5 18 7.27614 18 7C18 6.72386 17.7761 6.5 17.5 6.5C17.2239 6.5 17 6.72386 17 7C17 7.27614 17.2239 7.5 17.5 7.5Z" fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <a href="#" aria-label="Facebook" class="social-link">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M18 2H15C13.6739 2 12.4021 2.52678 11.4645 3.46447C10.5268 4.40215 10 5.67392 10 7V10H7V14H10V22H14V14H17L18 10H14V7C14 6.73478 14.1054 6.48043 14.2929 6.29289C14.4804 6.10536 14.7348 6 15 6H18V2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <a href="#" aria-label="Twitter" class="social-link">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M23 3C22.0424 3.67548 20.9821 4.19211 19.86 4.53C19.2577 3.83751 18.4573 3.34669 17.567 3.12393C16.6767 2.90116 15.7395 2.9572 14.8821 3.28445C14.0247 3.61171 13.2884 4.1944 12.773 4.95372C12.2575 5.71303 11.9877 6.61234 12 7.53V8.53C10.2426 8.57557 8.50127 8.18581 6.93101 7.39545C5.36074 6.60508 4.01032 5.43864 3 4C3 4 -1 13 8 17C5.94053 18.398 3.48716 19.0989 1 19C10 24 21 19 21 7.5C20.9991 7.22145 20.9723 6.94359 20.92 6.67C21.9406 5.66349 22.6608 4.39271 23 3V3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      </div>
      
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul class="footer-links">
          <li><a href="index.html">Home</a></li>
          <li><a href="break.html">Breakfast</a></li>
          <li><a href="break.html">Lunch</a></li>
          <li><a href="break.html">Dinner</a></li>
          <li><a href="break.html">About Us</a></li>
          <li><a href="break.html">Contact</a></li>
        </ul>
      </div>
      
      <div class="footer-section">
        <h3>Contact Info</h3>
        <div class="contact-info">
          <div class="contact-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M21 10C21 17 12 23 12 23C12 23 3 17 3 10C3 7.61305 3.94821 5.32387 5.63604 3.63604C7.32387 1.94821 9.61305 1 12 1C14.3869 1 16.6761 1.94821 18.364 3.63604C20.0518 5.32387 21 7.61305 21 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 13C13.6569 13 15 11.6569 15 10C15 8.34315 13.6569 7 12 7C10.3431 7 9 8.34315 9 10C9 11.6569 10.3431 13 12 13Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>123 Food Street, Culinary City</span>
          </div>
          <div class="contact-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M22 16.92V19.92C22.0002 20.1986 21.9183 20.4713 21.7642 20.7037C21.6101 20.9361 21.3905 21.1182 21.132 21.228C20.7209 21.4083 20.2611 21.4539 19.821 21.358C17.2587 20.7494 14.8441 19.6721 12.7 18.18C10.2332 16.4538 8.20831 14.2016 6.77 11.6C5.48676 9.26861 4.7584 6.65876 4.64 4C4.64013 3.54882 4.76375 3.10659 4.99706 2.72294C5.23037 2.33929 5.56449 2.0286 5.96 1.83C6.19061 1.71896 6.4472 1.66995 6.70379 1.68776C6.96038 1.70557 7.20855 1.78971 7.42 1.93L10.44 3.83C10.7799 4.03764 11.0338 4.35393 11.1589 4.72474C11.284 5.09555 11.2726 5.49788 11.1266 5.86114C10.9806 6.22439 10.7094 6.52562 10.36 6.71L8.36 7.83C9.11562 9.52198 10.2722 11.0071 11.73 12.16C13.0459 13.2005 14.5955 13.9184 16.25 14.26L17.31 12.42C17.5108 12.0727 17.8232 11.8017 18.1972 11.6493C18.5711 11.4969 18.9855 11.4715 19.3747 11.5769C19.7639 11.6823 20.1052 11.9122 20.34 12.23L22 14.92C22.2625 15.2893 22.3929 15.7378 22.37 16.1921C22.3471 16.6465 22.1723 17.0793 21.87 17.42C21.5856 17.7803 21.3058 18.1449 21.03 18.51C20.731 18.8784 20.4365 19.2508 20.15 19.63C19.8571 19.9763 19.4641 20.2273 19.0242 20.3484C18.5843 20.4695 18.1181 20.455 17.687 20.306C16.861 20.0293 16.0669 19.6662 15.32 19.23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>+1 (555) 123-4567</span>
          </div>
          <div class="contact-item">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M22 6L12 13L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>info@wefeast.com</span>
          </div>
        </div>
      </div>
      
      <div class="footer-section">
        <h3>Opening Hours</h3>
        <div class="opening-hours">
          <div class="hours-item">
            <span>Monday - Friday</span>
            <span>8:00 AM - 10:00 PM</span>
          </div>
          <div class="hours-item">
            <span>Saturday - Sunday</span>
            <span>9:00 AM - 11:00 PM</span>
          </div>
        </div>
        <div class="newsletter">
          <h4>Subscribe to Our Newsletter</h4>
          <form class="newsletter-form">
            <input type="email" placeholder="Your email address" aria-label="Your email address">
            <button type="submit">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <div class="footer-bottom-content">
        <div class="payment-methods">
          <span>We accept:</span>
          <div class="payment-icons">
            <span class="payment-icon">💳</span>
            <span class="payment-icon">📱</span>
            <span class="payment-icon">🔗</span>
          </div>
        </div>
        <div class="footer-copy">
          &copy; <span id="footer-year"></span> We Feast. All rights reserved.
        </div>
      </div>
    </div>
  </div>
</footer>

  <script src="javascript.js"></script>
</body>
</html>
