<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - We Feast</title>
  <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="responsive.css">
</head>
<body>
  <div class="header">
    <a href="index.html" class="logo"><span style="font-size:22px;color:#111;">⬤</span> We Feast</a>

    <div class="center-nav" aria-hidden="false">
      <a href="break.html">Breakfast</a>
      <a href="break.html">Lunch</a>
      <a href="break.html">Dinner</a>
      <a href="about.html" class="active">About</a>
      <a href="contact.html">Contact</a>
    </div>
    
    <div class="header-actions">
      <button class="online-order-btn">Online Order</button>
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
      <a href="index.html">Home</a>
      <a href="break.html">Breakfast</a>
      <a href="break.html">Lunch</a>
      <a href="break.html">Dinner</a>
      <a href="about.html">About</a>
      <a href="contact.html">Contact</a>
    </nav>
  </aside>

  <div class="page-container">
    <div class="page-header">
      <h1>Our Story</h1>
      <p>Discover the passion behind We Feast and our journey to serving delicious food</p>
    </div>

    <div class="about-hero">
      <div class="hero-content">
        <h2>Quality Ingredients, Exceptional Flavors</h2>
        <p>Founded in 2010, We Feast began as a small family-owned restaurant with a simple mission: to create memorable dining experiences through exceptional food made with the freshest ingredients.</p>
        <p>Today, we continue that tradition, serving our community with the same passion and dedication that inspired us from the beginning.</p>
      </div>
      <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80" alt="We Feast Restaurant">
      </div>
    </div>

    <div class="values-section">
      <h2>Our Values</h2>
      <div class="values-grid">
        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-seedling"></i>
          </div>
          <h3>Fresh Ingredients</h3>
          <p>We source locally whenever possible and never compromise on quality.</p>
        </div>

        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-heart"></i>
          </div>
          <h3>Passion for Food</h3>
          <p>Every dish is prepared with care and attention to detail.</p>
        </div>

        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-users"></i>
          </div>
          <h3>Community Focus</h3>
          <p>We believe in supporting our local community and creating connections.</p>
        </div>

        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-leaf"></i>
          </div>
          <h3>Sustainability</h3>
          <p>We're committed to environmentally responsible practices.</p>
        </div>
      </div>
    </div>

    <div class="team-section">
      <h2>Meet Our Chefs</h2>
      <div class="team-grid">
        <div class="team-member">
          <div class="member-image">
            <img src="https://images.unsplash.com/photo-1583394293214-28ded15ee548?auto=format&fit=crop&w=400&q=80" alt="Chef Maria Rodriguez">
          </div>
          <h3>Maria Rodriguez</h3>
          <p class="member-role">Executive Chef</p>
          <p class="member-bio">With over 15 years of experience, Maria brings creativity and expertise to every dish.</p>
        </div>

        <div class="team-member">
          <div class="member-image">
            <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=400&q=80" alt="Chef James Wilson">
          </div>
          <h3>James Wilson</h3>
          <p class="member-role">Head Pastry Chef</p>
          <p class="member-bio">James specializes in creating delightful desserts that perfectly complete our meals.</p>
        </div>

        <div class="team-member">
          <div class="member-image">
            <img src="https://images.unsplash.com/photo-1566554273541-37a9ca77b91f?auto=format&fit=crop&w=400&q=80" alt="Chef Liam Chen">
          </div>
          <h3>Liam Chen</h3>
          <p class="member-role">Sous Chef</p>
          <p class="member-bio">Liam's expertise in Asian fusion cuisine adds unique flavors to our menu.</p>
        </div>
      </div>
    </div>

    <div class="testimonials-section">
      <h2>What Our Customers Say</h2>
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div class="testimonial-text">
            <p>"The best pizza I've ever had! The ingredients are always fresh, and the flavors are incredible."</p>
          </div>
          <div class="testimonial-author">
            <h4>Sarah Johnson</h4>
            <p>Regular Customer</p>
          </div>
        </div>

        <div class="testimonial-card">
          <div class="testimonial-text">
            <p>"We Feast has become our family's go-to spot for Friday nights. The service is always exceptional."</p>
          </div>
          <div class="testimonial-author">
            <h4>Michael Thompson</h4>
            <p>Local Food Blogger</p>
          </div>
        </div>

        <div class="testimonial-card">
          <div class="testimonial-text">
            <p>"As a food critic, I'm impressed by the consistency and creativity of the menu at We Feast."</p>
          </div>
          <div class="testimonial-author">
            <h4>Emily Roberts</h4>
            <p>Food Magazine Editor</p>
          </div>
        </div>
      </div>
    </div>
  </div>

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