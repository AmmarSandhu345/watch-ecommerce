document.addEventListener("DOMContentLoaded", () => {
  const hamburger = document.getElementById("hamburger");
  const navlinks = document.getElementById("navlinks");

  hamburger.addEventListener("click", () => {
    navlinks.classList.toggle("navlinks-active");
  });
});

//new code

// ========== CART FUNCTIONALITY SCRIPT ==========

// Get all "Add to Cart" buttons
document.addEventListener("DOMContentLoaded", () => {
  const addToCartButtons = document.querySelectorAll("button");

  addToCartButtons.forEach((button) => {
    if (
      button.innerText.toLowerCase().includes("add to card") ||
      button.innerText.toLowerCase().includes("add to cart")
    ) {
      button.addEventListener("click", addToCartClicked);
    }
  });

  if (window.location.pathname.includes("cart.html")) {
    displayCartItems();
  }
});

function addToCartClicked(e) {
  console.log("=== ADD TO CART CLICKED ===");
  const button = e.target;
  const card = button.closest(".card") || button.closest("header");
  console.log("Card element:", card);
  
  const productTitle = card.querySelector("h2")
    ? card.querySelector("h2").innerText
    : card.querySelector(".product-name").innerText;
  console.log("Product Title:", productTitle);
  
  // Extract numeric price properly
  const priceText = card.querySelector("p").innerText;
  console.log("Price Text from DOM:", priceText);
  
  // Extract only numbers and decimal points
  const numericPrice = parseFloat(priceText.replace(/[^0-9.]/g, ""));
  console.log("Extracted Numeric Price:", numericPrice);
  
  const productImg = card.querySelector("img").getAttribute("src");
  console.log("Product Image:", productImg);

  const product = {
    title: productTitle,
    price: numericPrice, // Store as number for calculations
    image: productImg,
    quantity: 1,
  };
  
  console.log("Product Object:", product);

  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Current Cart:", cart);

  // Check if item already in cart
  const existingProduct = cart.find((item) => item.title === product.title);
  if (existingProduct) {
    console.log("Product exists, incrementing quantity");
    existingProduct.quantity += 1;
  } else {
    console.log("New product, adding to cart");
    cart.push(product);
  }

  console.log("Updated Cart:", cart);
  localStorage.setItem("cart", JSON.stringify(cart));

  iziToast.success({
    title: '🛒 Added!',
    message: `${product.title} added to cart.`,
    position: 'topRight',
    timeout: 2000,
    backgroundColor: '#51A351',
    messageColor: '#fff',
    titleColor: '#fff',
    icon: 'ico-success',
    transitionIn: 'fadeInDown',
    transitionOut: 'fadeOutUp',
  });
}

function displayCartItems() {
  console.log("=== DISPLAY CART ITEMS ===");
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Cart from localStorage:", cart);
  
  const tbody = document.querySelector("tbody");
  const subtotalElem = document.querySelector("#subtotal table");
  tbody.innerHTML = "";
  let total = 0;

  cart.forEach((item, index) => {
    console.log(`--- Item ${index} ---`);
    console.log("Item:", item);
    console.log("Item Price:", item.price, typeof item.price);
    console.log("Item Quantity:", item.quantity, typeof item.quantity);
    
    // Direct calculation since price is stored as number
    const itemSubtotal = item.price * item.quantity;
    console.log("Item Subtotal:", itemSubtotal);
    
    total += itemSubtotal;
    console.log("Running Total:", total);

    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td><a href="#" onclick="removeCartItem(${index})"><i class="far fa-times-circle"></i></a></td>
      <td><img src="${item.image}" alt="${item.title}" width="50"></td>
      <td>${item.title}</td>
      <td>RS ${item.price}</td>
      <td><input type="number" value="${
        item.quantity
      }" min="1" onchange="updateQuantity(${index}, this.value)"></td>
      <td>RS ${itemSubtotal.toFixed(2)}</td>
    `;
    tbody.appendChild(tr);
  });

  console.log("Final Total:", total);

  subtotalElem.innerHTML = `
    <tr>
      <td>Cart Subtotal</td>
      <td>RS ${total.toFixed(2)}</td>
    </tr>
    <tr>
      <td>Shipping</td>
      <td>Free</td>
    </tr>
    <tr>
      <td><strong>Total</strong></td>
      <td><strong>RS ${total.toFixed(2)}</strong></td>
    </tr>
  `;
}

function removeCartItem(index) {
  console.log("=== REMOVE CART ITEM ===");
  console.log("Removing item at index:", index);
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Cart before removal:", cart);
  cart.splice(index, 1);
  console.log("Cart after removal:", cart);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCartItems();
}

function updateQuantity(index, quantity) {
  console.log("=== UPDATE QUANTITY ===");
  console.log("Index:", index, "New Quantity:", quantity);
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Cart before update:", cart);
  cart[index].quantity = parseInt(quantity);
  console.log("Cart after update:", cart);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCartItems();
}

// ----New1---
// ------------------ Add to Cart Functionality ------------------

let cart = JSON.parse(localStorage.getItem("cart")) || [];

function updateCartUI() {
  console.log("=== UPDATE CART UI ===");
  console.log("Current cart for UI update:", cart);
  
  const cartCountElements = document.querySelectorAll(
    ".header_nav_option span, .offcanvas_nav_option span"
  );
  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
  console.log("Total Items:", totalItems);
  cartCountElements.forEach((el) => {
    el.textContent = totalItems;
  });

  const cartTotalElements = document.querySelectorAll(
    ".header_nav_option .price, .offcanvas_nav_option .price"
  );
  
  // Direct calculation since price is stored as number
  const totalPrice = cart
    .reduce((sum, item) => {
      console.log("UI Calc - Item:", item.title, "Price:", item.price, "Qty:", item.quantity);
      return sum + item.quantity * item.price;
    }, 0)
    .toFixed(2);
  console.log("Total Price for UI:", totalPrice);
  
  cartTotalElements.forEach((el) => {
    el.textContent = `RS ${totalPrice}`;
  });
}

// Call once on page load
updateCartUI();

// ------------------ Load Cart on Checkout Page ------------------

function loadCartToCheckout() {
  console.log("=== LOAD CART TO CHECKOUT ===");
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Checkout cart:", cart);
  
  const productList = document.querySelector(".checkout_total_products");
  const totalList = document.querySelector(".checkout_total_all");

  if (!productList || !totalList) return;

  productList.innerHTML = "";
  let subtotal = 0;

  cart.forEach((item, index) => {
    console.log(`Checkout Item ${index}:`, item);
    const total = item.price * item.quantity;
    console.log("Checkout item total:", total);
    subtotal += total;
    productList.innerHTML += `<li>${index + 1}. ${item.title} x ${
      item.quantity
    } <span>RS ${total.toFixed(2)}</span></li>`;
  });

  console.log("Checkout Subtotal:", subtotal);

  totalList.innerHTML = `
    <li>Subtotal <span>${subtotal.toFixed(2)}</span></li>
    <li>Total <span>${subtotal.toFixed(2)}</span></li>
  `;
}

// Call this only on checkout page
if (window.location.href.includes("checkout")) {
  loadCartToCheckout();
}

// --- Carousel Functionality ---
document.addEventListener("DOMContentLoaded", function () {
  const slides = document.querySelectorAll("#hero-carousel .carousel-slide");
  const prevBtn = document.getElementById("carousel-prev");
  const nextBtn = document.getElementById("carousel-next");
  const dotsContainer = document.getElementById("carousel-dots");
  let current = 0;
  let interval;

  // Create dots
  slides.forEach((_, idx) => {
    const dot = document.createElement("button");
    dot.classList.add("carousel-dot");
    if (idx === 0) dot.classList.add("active");
    dot.addEventListener("click", () => goToSlide(idx));
    dotsContainer.appendChild(dot);
  });
  const dots = dotsContainer.querySelectorAll("button");

  function showSlide(idx) {
    slides.forEach((slide, i) => {
      slide.classList.toggle("active", i === idx);
      dots[i].classList.toggle("active", i === idx);
    });
    current = idx;
  }

  function goToSlide(idx) {
    showSlide(idx);
    resetInterval();
  }

  function nextSlide() {
    let next = (current + 1) % slides.length;
    showSlide(next);
  }

  function prevSlide() {
    let prev = (current - 1 + slides.length) % slides.length;
    showSlide(prev);
  }

  function resetInterval() {
    clearInterval(interval);
    interval = setInterval(nextSlide, 5000);
  }

  nextBtn.addEventListener("click", () => {
    nextSlide();
    resetInterval();
  });
  prevBtn.addEventListener("click", () => {
    prevSlide();
    resetInterval();
  });

  interval = setInterval(nextSlide, 5000);

  // Pause on hover
  document
    .getElementById("hero-carousel")
    .addEventListener("mouseenter", () => clearInterval(interval));
  document
    .getElementById("hero-carousel")
    .addEventListener("mouseleave", resetInterval);
});

// --- Dynamic Cart Table & Modal Checkout Logic ---
function renderCartTable() {
  console.log("=== RENDER CART TABLE ===");
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Cart for table render:", cart);
  
  const tbody = document.getElementById("cart-table-body");
  tbody.innerHTML = "";
  let total = 0;
  
  cart.forEach((item, index) => {
    console.log(`--- Table Item ${index} ---`);
    console.log("Item:", item);
    console.log("Price:", item.price, typeof item.price);
    console.log("Quantity:", item.quantity, typeof item.quantity);
    
    const itemSubtotal = item.price * item.quantity;
    console.log("Table Item Subtotal:", itemSubtotal);
    
    total += itemSubtotal;
    console.log("Table Running Total:", total);
    
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td><a href="#" onclick="removeCartItem(${index})"><i class="far fa-times-circle"></i></a></td>
      <td><img src="${item.image}" alt="${item.title}" width="50"></td>
      <td>${item.title}</td>
      <td>RS ${item.price}</td>
      <td><input type="number" value="${
        item.quantity
      }" min="1" onchange="updateQuantity(${index}, this.value)"></td>
      <td>RS ${itemSubtotal.toFixed(2)}</td>
    `;
    tbody.appendChild(tr);
  });
  
  console.log("Table Final Total:", total);
  
  // Update subtotal
  const subtotalElem = document.querySelector("#subtotal table");
  if (subtotalElem) {
    subtotalElem.innerHTML = `
      <tr>
        <td>Cart Subtotal</td>
        <td>RS ${total.toFixed(2)}</td>
      </tr>
      <tr>
        <td>Shipping</td>
        <td>Free</td>
      </tr>
      <tr>
        <td><strong>Total</strong></td>
        <td><strong>RS ${total.toFixed(2)}</strong></td>
      </tr>
    `;
  }
}

function removeCartItem(index) {
  console.log("=== REMOVE CART ITEM (TABLE) ===");
  console.log("Removing item at index:", index);
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Cart before removal:", cart);
  cart.splice(index, 1);
  console.log("Cart after removal:", cart);
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCartTable();
}

function updateQuantity(index, quantity) {
  console.log("=== UPDATE QUANTITY (TABLE) ===");
  console.log("Index:", index, "New Quantity:", quantity);
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Cart before update:", cart);
  cart[index].quantity = parseInt(quantity);
  console.log("Cart after update:", cart);
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCartTable();
}

// --- Modal Checkout Logic ---
document.addEventListener("DOMContentLoaded", function () {
  renderCartTable();

  // Modal logic
  const checkoutBtn = document.getElementById("checkout-btn");
  const checkoutModal = document.getElementById("checkout-modal");
  const closeCheckout = document.getElementById("close-checkout");
  const orderPlacedModal = document.getElementById("order-placed-modal");
  const checkoutSummary = document.getElementById("checkout-summary");
  const checkoutForm = document.getElementById("checkout-form-modal");

  if (
    checkoutBtn &&
    checkoutModal &&
    closeCheckout &&
    orderPlacedModal &&
    checkoutSummary &&
    checkoutForm
  ) {
    // Show checkout modal
    checkoutBtn.addEventListener("click", function () {
      console.log("=== CHECKOUT MODAL ===");
      // Build order summary from localStorage
      const cart = JSON.parse(localStorage.getItem("cart")) || [];
      console.log("Modal checkout cart:", cart);
      
      let summary =
        '<table style="width:100%;margin-bottom:1rem;"><tr><th>Product</th><th>Qty</th><th>Price</th></tr>';
      let total = 0;
      
      cart.forEach((item) => {
        console.log("Modal item:", item);
        console.log("Modal price:", item.price, typeof item.price);
        console.log("Modal quantity:", item.quantity, typeof item.quantity);
        
        const subtotal = item.price * item.quantity;
        console.log("Modal subtotal:", subtotal);
        
        total += subtotal;
        console.log("Modal running total:", total);
        
        summary += `<tr><td>${item.title}</td><td>${
          item.quantity
        }</td><td>RS ${subtotal.toFixed(2)}</td></tr>`;
      });
      
      console.log("Modal final total:", total);
      summary += `</table><strong>Total: RS ${total.toFixed(2)}</strong>`;
      checkoutSummary.innerHTML = summary;
      checkoutModal.classList.add("active");
    });

    // Close checkout modal
    closeCheckout.addEventListener("click", function () {
      checkoutModal.classList.remove("active");
    });
    // Close modal on outside click
    window.addEventListener("click", function (e) {
      if (e.target === checkoutModal) checkoutModal.classList.remove("active");
      if (e.target === orderPlacedModal)
        orderPlacedModal.classList.remove("active");
    });

    // Place order logic (modal form)
    checkoutForm.addEventListener("submit", function (e) {
      e.preventDefault();
      const name = document.getElementById("modal-name").value.trim();
      const email = document.getElementById("modal-email").value.trim();
      const address = document.getElementById("modal-address").value.trim();
      const payment = document.getElementById("modal-payment").value;
      if (name && email && address && payment) {
        console.log("Order placed successfully");
        // Clear cart
        localStorage.removeItem("cart");
        renderCartTable();
        checkoutModal.classList.remove("active");
        orderPlacedModal.classList.add("active");
        setTimeout(function () {
          orderPlacedModal.classList.remove("active");
          window.location.href = "index.php";
        }, 5000);
      } else {
        alert("Please fill all fields.");
      }
    });
  }
});

// --- Ensure Add to Cart stores in localStorage (already handled above) ---
// (No change needed unless you want to update the add-to-cart logic)

function placeOrder() {
  console.log("=== PLACE ORDER CLICKED ===");

  // 1️⃣ Get cart data from localStorage
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  console.log("Cart being sent to server:", cart);

  // 2️⃣ Get form data from modal
  const form = document.getElementById("checkout-form-modal");
  const formData = new FormData(form);
  const formObject = Object.fromEntries(formData.entries());
  console.log("Form data being sent to server:", formObject);

  // 3️⃣ Send both requests at the same time
  Promise.all([
    fetch("save_cart.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(cart)
    }).then(res => res.text()),

    fetch("admin/backend/order.php", {
      method: "POST",
      body: formData
    }).then(res => res.text())
  ])
  .then(([cartResponse, formResponse]) => {
    console.log("Cart save response:", cartResponse);
    console.log("Order form response:", formResponse);

    // ✅ Clear cart from localStorage
    localStorage.removeItem("cart");

    // Show iziToast success message
    iziToast.success({
      title: 'Success',
      message: 'Order placed and cart saved successfully!',
      position: 'topRight',
      timeout: 2000
    });

    // Refresh page after 1 second
    setTimeout(() => {
      location.reload();
    }, 1000);
  })
  .catch(error => {
    console.error("Error sending requests:", error);

    // Show iziToast error message
    iziToast.error({
      title: 'Error',
      message: 'Something went wrong while placing the order.',
      position: 'topRight',
      timeout: 3000
    });
  });
}