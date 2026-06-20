document.addEventListener("DOMContentLoaded", () => {
  // --- DATA (unchanged) ---
  const foodData = [
    {
      title: "Gourmet Pizza",
      subtitle: "Cheesy Perfection",
      color: "#FF9800",
      bgColor: "#604c09ff",
      src: "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=220&q=80",
    },
    {
      title: "Fresh Salad",
      subtitle: "Light & Healthy",
      color: "#4CAF12",
      bgColor: "#395b16ff",
      src: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=220&q=80",
    },
    {
      title: "Berry Toast",
      subtitle: "A Sweet Start",
      color: "#E91E63",
      bgColor: "#54162dff",
      src: "https://images.unsplash.com/photo-1484723050470-2676c56d95ea?auto=format&fit=crop&w=220&q=80",
    },
    {
      title: "Avocado Egg",
      subtitle: "Power Breakfast",
      color: "#8BC34A",
      bgColor: "#2f4916ff",
      src: "https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=220&q=80",
    },
    {
      title: "Fruity Pancakes",
      subtitle: "Weekend Treat",
      color: "#673AB7",
      bgColor: "#261545ff",
      src: "https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=220&q=80",
    },
    {
      title: "Pasta Special",
      subtitle: "Taste of Italy",
      color: "#F44336",
      bgColor: "#501a17ff",
      src: "https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=220&q=80",
    },
  ];

  // --- DOM SELECTION ---
  const foodContainer = document.querySelector(".food-arc");
  const circleBg = document.querySelector(".circle-bg");
  const mainTitle = document.getElementById("main-title");
  const mainSubtitle = document.getElementById("main-subtitle");
  const feastBtn = document.querySelector(".feast-btn");
  const downArrow = document.querySelector(".down-arrow");
  const arcPath = document.querySelector(".arc-dots svg path");

  // --- Menu logic (works on both laptop and mobile) ---
  const menuIcon = document.querySelector(".menu-icon");
  const sideMenu = document.querySelector(".side-menu");
  const closeBtn = document.querySelector(".close-menu");

  const toggleMenu = (open) => {
    const willOpen =
      typeof open === "boolean" ? open : !sideMenu.classList.contains("open");
    sideMenu.classList.toggle("open", willOpen);
    menuIcon.classList.toggle("open", willOpen);
    menuIcon.setAttribute("aria-expanded", willOpen ? "true" : "false");
    sideMenu.setAttribute("aria-hidden", willOpen ? "false" : "true");
    document.body.classList.toggle("no-scroll", willOpen);

    // focus management: move focus to first link when open, return to button when closed
    if (willOpen) {
      const firstLink = sideMenu.querySelector("nav a");
      if (firstLink) firstLink.focus();
    } else {
      menuIcon.focus();
    }
  };

  if (menuIcon && sideMenu) {
    menuIcon.addEventListener("click", () => toggleMenu());
  }
  if (closeBtn) closeBtn.addEventListener("click", () => toggleMenu(false));

  // close menu with ESC key for accessibility
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && sideMenu.classList.contains("open"))
      toggleMenu(false);
  });

  // close when clicking outside the menu (on larger screens this may be expected)
  document.addEventListener("click", (e) => {
    if (!sideMenu.classList.contains("open")) return;
    const isInside = sideMenu.contains(e.target) || menuIcon.contains(e.target);
    if (!isInside) toggleMenu(false);
  });

  // --- Animation logic (only if all elements exist) ---
  if (
    foodContainer &&
    circleBg &&
    mainTitle &&
    mainSubtitle &&
    feastBtn &&
    downArrow &&
    arcPath
  ) {
    const images = [
      foodContainer.querySelector(".main-food"),
      foodContainer.querySelector(".food1"),
      foodContainer.querySelector(".food2"),
      foodContainer.querySelector(".food3"),
      foodContainer.querySelector(".food4"),
      foodContainer.querySelector(".food5"),
    ];
    const positionClasses = [
      "main-food",
      "food1",
      "food2",
      "food3",
      "food4",
      "food5",
    ];

    if (images.some((img) => !img)) {
      console.error("Could not find all required images for the animation.");
      return;
    }

    const updateContent = (dataIndex) => {
      const data = foodData[dataIndex];
      if (!data) return;
      mainTitle.textContent = data.title;
      mainSubtitle.textContent = data.subtitle;
      mainTitle.style.color = data.color;
      feastBtn.style.backgroundColor = data.color;
      downArrow.style.backgroundColor = data.color;
      arcPath.setAttribute("stroke", data.color);
      circleBg.style.backgroundColor = data.bgColor;
    };

    images.forEach((img, index) => {
      img.dataset.foodIndex = index;
      img.src = foodData[index].src;
    });
    updateContent(0);
    setInterval(() => {
      images.unshift(images.pop());
      images.forEach((image, classIndex) => {
        image.classList.remove(...positionClasses);
        image.classList.add(positionClasses[classIndex]);
      });
      const newMainImage = images[0];
      const dataIndex = newMainImage.dataset.foodIndex;
      updateContent(dataIndex);
    }, 10000);
  }
});

// Modal open/close logic
document.querySelectorAll(".menu-card").forEach((card) => {
  card.addEventListener("click", function () {
    document.getElementById("product-modal").style.display = "flex";
    document.body.classList.add("no-scroll");
    // Optionally, populate modal with product info here
  });
});
document.querySelector(".modal-close-btn").onclick = function () {
  document.getElementById("product-modal").style.display = "none";
  document.body.classList.remove("no-scroll");
};
// Dropdown toggle logic
document.querySelectorAll(".dropdown-header").forEach((header) => {
  header.addEventListener("click", function () {
    const body = this.nextElementSibling;
    const arrow = this.querySelector(".dropdown-arrow");
    if (body.style.display === "none" || body.style.display === "") {
      body.style.display = "block";
      arrow.innerHTML = "&#9650;";
    } else {
      body.style.display = "none";
      arrow.innerHTML = "&#9660;";
    }
  });
});
// Quantity logic
const qtyValue = document.querySelector(".qty-value");
document.querySelectorAll(".qty-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    let qty = parseInt(qtyValue.textContent, 10);
    if (this.dataset.action === "inc") qty++;
    if (this.dataset.action === "dec" && qty > 1) qty--;
    qtyValue.textContent = qty;
  });
});

// Set footer year
document.addEventListener("DOMContentLoaded", function () {
  var yearSpan = document.getElementById("footer-year");
  if (yearSpan) yearSpan.textContent = new Date().getFullYear();
});


// Cart Page Functionality
document.addEventListener("DOMContentLoaded", () => {
  // Quantity buttons functionality
  document.querySelectorAll(".qty-btn").forEach(btn => {
    btn.addEventListener("click", function() {
      const action = this.dataset.action;
      const qtyElement = this.parentElement.querySelector(".qty-value");
      let qty = parseInt(qtyElement.textContent);
      
      if (action === "inc") {
        qty++;
      } else if (action === "dec" && qty > 1) {
        qty--;
      }
      
      qtyElement.textContent = qty;
      updateItemTotal(this.closest(".cart-item"));
      updateCartSummary();
    });
  });
  
  // Remove item functionality
  document.querySelectorAll(".remove-item").forEach(btn => {
    btn.addEventListener("click", function() {
      this.closest(".cart-item").remove();
      updateCartSummary();
      
      // Show empty cart message if no items left
      if (document.querySelectorAll(".cart-item").length === 0) {
        showEmptyCartMessage();
      }
    });
  });
  
  // Update item total price
  function updateItemTotal(item) {
    const price = parseFloat(item.querySelector(".item-price").textContent.replace('$', ''));
    const qty = parseInt(item.querySelector(".qty-value").textContent);
    const totalElement = item.querySelector(".item-total");
    
    const total = (price * qty).toFixed(2);
    totalElement.textContent = `$${total}`;
  }
  
  // Update cart summary
  function updateCartSummary() {
    let subtotal = 0;
    
    document.querySelectorAll(".cart-item").forEach(item => {
      const itemTotal = parseFloat(item.querySelector(".item-total").textContent.replace('$', ''));
      subtotal += itemTotal;
    });
    
    const deliveryFee = 2.99;
    const tax = subtotal * 0.08; // 8% tax
    const total = subtotal + deliveryFee + tax;
    
    document.querySelector(".summary-row:nth-child(1) span:nth-child(2)").textContent = `$${subtotal.toFixed(2)}`;
    document.querySelector(".summary-row:nth-child(3) span:nth-child(2)").textContent = `$${tax.toFixed(2)}`;
    document.querySelector(".summary-row.total span:nth-child(2)").textContent = `$${total.toFixed(2)}`;
  }
  
  // Show empty cart message
  function showEmptyCartMessage() {
    const cartItems = document.querySelector(".cart-items");
    cartItems.innerHTML = `
      <div class="empty-cart">
        <i class="fas fa-shopping-cart"></i>
        <h3>Your cart is empty</h3>
        <p>Add some delicious items to get started!</p>
        <a href="break.html" class="view-menu-btn">Browse Menu</a>
      </div>
    `;
    
    document.querySelector(".cart-summary").style.display = "none";
  }
  
  // Form validation
  const deliveryForm = document.querySelector(".delivery-form");
  if (deliveryForm) {
    deliveryForm.addEventListener("submit", function(e) {
      e.preventDefault();
      
      const name = document.getElementById("name").value;
      const email = document.getElementById("email").value;
      const phone = document.getElementById("phone").value;
      const address = document.getElementById("address").value;
      
      if (!name || !email || !phone || !address) {
        alert("Please fill in all required fields");
        return;
      }
      
      // In a real application, you would process the order here
      alert("Order placed successfully! Thank you for your order.");
    });
  }
  
  // Initialize cart summary
  updateCartSummary();
});

// Contact Page Functionality
document.addEventListener("DOMContentLoaded", () => {
  const contactForm = document.querySelector(".contact-form");
  
  if (contactForm) {
    contactForm.addEventListener("submit", function(e) {
      e.preventDefault();
      
      const name = document.getElementById("contact-name").value;
      const email = document.getElementById("contact-email").value;
      const subject = document.getElementById("contact-subject").value;
      const message = document.getElementById("contact-message").value;
      
      if (!name || !email || !subject || !message) {
        alert("Please fill in all fields");
        return;
      }
      
      // Validate email format
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        alert("Please enter a valid email address");
        return;
      }
      
      // In a real application, you would send the form data to a server here
      alert("Thank you for your message! We'll get back to you soon.");
      contactForm.reset();
    });
  }
});

