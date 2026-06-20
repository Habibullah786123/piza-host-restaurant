<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>We Feast — break</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="responsive.css">
</head>
<body>
  <div class="header">
    <a href="index.html" class="logo"><span style="font-size:22px;color:#111;">⬤</span> We Feast</a>

    <!-- Centered nav for laptop/desktop -->
    <div class="center-nav" aria-hidden="false">
      <a href="break.html" class="active">Breakfast</a>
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

  <!-- Page label -->
  <div class="page-label">Breakfast Menu</div>
  
<div class="menu-section">
  <div class="card-grid">
    
    <div class="menu-card" data-product-id="1">
      <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="7UP Mint">
      <div class="card-content">
        <h3>7UP Mint</h3>
        <p>Enjoy the refreshing...<br>burst of lemon-lime</p>
        <div class="price">Rs 180</div>
      </div>
      <button class="add-bucket">+ ADD TO BUCKET</button>
    </div>
    
    <div class="menu-card" data-product-id="2">
      <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="7UP Mint">
      <div class="card-content">
        <h3>Pepsi Regular</h3>
        <p>Quench your thirst...<br>with the classic taste</p>
        <div class="price">Rs 180</div>
      </div>
      <button class="add-bucket">+ ADD TO BUCKET</button>
    </div>
    
    <div class="menu-card" data-product-id="3">
      <img src="https://images.unsplash.com/photo-1502741338009-cac2772e18bc?auto=format&fit=crop&w=400&q=80" alt="Mineral Water 500ml">
      <div class="card-content">
        <h3>Mineral Water 500ml</h3>
        <p>Stay hydrated with our refreshing...</p>
        <div class="price">Rs 90</div>
      </div>
      <button class="add-bucket">+ ADD TO BUCKET</button>
    </div>

    <div class="menu-card" data-product-id="4">
      <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="7UP Mint">
      <div class="card-content">
        <h3>7UP Mint</h3>
        <p>Enjoy the refreshing...<br>burst of lemon-lime</p>
        <div class="price">Rs 180</div>
      </div>
      <button class="add-bucket">+ ADD TO BUCKET</button>
    </div>

    <div class="menu-card" data-product-id="5">
      <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=400&q=80" alt="7UP Mint">
      <div class="card-content">
        <h3>7UP Mint</h3>
        <p>Enjoy the refreshing...<br>burst of lemon-lime</p>
        <div class="price">Rs 180</div>
      </div>
      <button class="add-bucket">+ ADD TO BUCKET</button>
    </div>

    <div class="menu-card" data-product-id="6">
      <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="7UP Mint">
      <div class="card-content">
        <h3>7UP Mint</h3>
        <p>Enjoy the refreshing...<br>burst of lemon-lime</p>
        <div class="price">Rs 180</div>
      </div>
      <button class="add-bucket">+ ADD TO BUCKET</button>
    </div>
    
    <div class="order-details">
      <div class="order-header">
        <span>Order Details</span>
        <span class="order-bars"></span>
      </div>
      <div class="order-body">
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="Order Bucket" class="order-img">
        <div class="order-empty-msg">You haven’t added any items in bucket yet</div>
      </div>
      <div class="order-footer">
        <span>0 Item</span>
        <span>| Rs 0</span>
        <a href="cart.html" class="view-bucket" style="text-decoration: none;">View Bucket <span>&#8594;</span></a>
      </div>
    </div>
  </div>
</div> 

  

  <!-- Product Modal Popup -->
  <div id="product-modal" class="product-modal-overlay" style="display:none;">
    <div class="product-modal">
      <button class="modal-close-btn" aria-label="Close">&times;</button>
      <div class="modal-content">
        <!-- Left: Dropdowns -->
        <div class="modal-left">
          <div class="modal-dropdown">
            <div class="dropdown-header" tabindex="0">
              Drink <span class="dropdown-required">(Required)</span>
              <span class="dropdown-arrow">&#9650;</span>
            </div>
            <div class="dropdown-body">
              <label class="dropdown-radio">
                <input type="radio" name="drink" checked>
                <span></span> 1.5 LTR Pepsi
              </label>
              <label class="dropdown-radio">
                <input type="radio" name="drink">
                <span></span> 1.5 LTR 7UP
              </label>
              <label class="dropdown-radio">
                <input type="radio" name="drink">
                <span></span> 1.5 LTR Mirinda
              </label>
              <label class="dropdown-radio">
                <input type="radio" name="drink">
                <span></span> 1.5 LTR Mountain Dew
              </label>
            </div>
          </div>
          <div class="modal-dropdown">
            <div class="dropdown-header" tabindex="0">
              Add Ons <span class="dropdown-optional">(Optional)</span>
              <span class="dropdown-arrow">&#9660;</span>
            </div>
            <div class="dropdown-body" style="display:none;">
              <label class="dropdown-checkbox">
                <input type="checkbox">
                <span></span> Extra Cheese
              </label>
              <label class="dropdown-checkbox">
                <input type="checkbox">
                <span></span> Fries
              </label>
            </div>
          </div>
        </div>
        <!-- Right: Product Details -->
        <div class="modal-right">
          <img class="modal-product-img" src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="Product" />
          <div class="modal-product-title">Family Festival 3</div>
          <div class="modal-product-desc">
            An ultimate meal for the fam. It includes 4 Zinger burgers + 4 pieces Hot and Crispy Chicken + 2 Dinner rolls + 1.5 Liter drink
          </div>
          <div class="modal-qty">
            <button class="qty-btn" data-action="dec">−</button>
            <span class="qty-value">1</span>
            <button class="qty-btn" data-action="inc">+</button>
          </div>
          <a href="#" style="text-decoration: none;">
            <button class="modal-add-btn">
              RS 2590 <span>ADD TO BUCKET</span> <span class="modal-add-arrow">&#8594;</span>
            </button>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Responsive Footer -->
  

  <script src="javascript.js"></script>
</body>
</html>
