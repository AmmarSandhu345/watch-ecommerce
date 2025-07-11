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
  const button = e.target;
  const card = button.closest(".card") || button.closest("header");
  const productTitle = card.querySelector("h2")
    ? card.querySelector("h2").innerText
    : card.querySelector(".product-name").innerText;
  // Remove all non-numeric and non-decimal characters
  const priceText = card.querySelector("p").innerText;
  const productPrice = priceText.replace(/[^0-9.]/g, "");
  const productImg = card.querySelector("img").getAttribute("src");

  const product = {
    title: productTitle,
    price: parseFloat(productPrice),
    image: productImg,
    quantity: 1,
  };

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  // Check if item already in cart
  const existingProduct = cart.find((item) => item.title === product.title);
  if (existingProduct) {
    existingProduct.quantity += 1;
  } else {
    cart.push(product);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  alert(`${product.title} added to cart!`);
}

function displayCartItems() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const tbody = document.querySelector("tbody");
  const subtotalElem = document.querySelector("#subtotal table");
  tbody.innerHTML = "";
  let total = 0;

  cart.forEach((item, index) => {
    const itemSubtotal = item.price * item.quantity;
    total += itemSubtotal;

    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td><a href="#" onclick="removeCartItem(${index})"><i class="far fa-times-circle"></i></a></td>
      <td><img src="${item.image}" alt="${item.title}" width="50"></td>
      <td>${item.title}</td>
      <td>$${item.price}</td>
      <td><input type="number" value="${
        item.quantity
      }" min="1" onchange="updateQuantity(${index}, this.value)"></td>
      <td>$${itemSubtotal.toFixed(2)}</td>
    `;
    tbody.appendChild(tr);
  });

  subtotalElem.innerHTML = `
    <tr>
      <td>Cart Subtotal</td>
      <td>$${total.toFixed(2)}</td>
    </tr>
    <tr>
      <td>Shipping</td>
      <td>Free</td>
    </tr>
    <tr>
      <td><strong>Total</strong></td>
      <td><strong>$${total.toFixed(2)}</strong></td>
    </tr>
  `;
}

function removeCartItem(index) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCartItems();
}

function updateQuantity(index, quantity) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  cart[index].quantity = parseInt(quantity);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCartItems();
}

// ----New1---
// ------------------ Add to Cart Functionality ------------------

let cart = JSON.parse(localStorage.getItem("cart")) || [];

// The following block is removed:
// document.querySelectorAll(".add-to-cart-btn").forEach((button) => {
//   button.addEventListener("click", () => {
//     const product = {
//       id: button.dataset.id,
//       name: button.dataset.name,
//       price: parseFloat(button.dataset.price),
//       quantity: 1,
//     };

//     const existing = cart.find((item) => item.id === product.id);
//     if (existing) {
//       existing.quantity += 1;
//     } else {
//       cart.push(product);
//     }

//     localStorage.setItem("cart", JSON.stringify(cart));
//     updateCartUI();
//   });
// });

function updateCartUI() {
  const cartCountElements = document.querySelectorAll(
    ".header_nav_option span, .offcanvas_nav_option span"
  );
  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
  cartCountElements.forEach((el) => {
    el.textContent = totalItems;
  });

  const cartTotalElements = document.querySelectorAll(
    ".header_nav_option .price, .offcanvas_nav_option .price"
  );
  const totalPrice = cart
    .reduce((sum, item) => sum + item.quantity * item.price, 0)
    .toFixed(2);
  cartTotalElements.forEach((el) => {
    el.textContent = `$${totalPrice}`;
  });
}

// Call once on page load
updateCartUI();

// ------------------ Load Cart on Checkout Page ------------------

function loadCartToCheckout() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const productList = document.querySelector(".checkout_total_products");
  const totalList = document.querySelector(".checkout_total_all");

  if (!productList || !totalList) return;

  productList.innerHTML = "";
  let subtotal = 0;

  cart.forEach((item, index) => {
    const total = item.price * item.quantity;
    subtotal += total;
    productList.innerHTML += `<li>${index + 1}. ${item.name} x ${
      item.quantity
    } <span>$${total.toFixed(2)}</span></li>`;
  });

  totalList.innerHTML = `
    <li>Subtotal <span>$${subtotal.toFixed(2)}</span></li>
    <li>Total <span>$${subtotal.toFixed(2)}</span></li>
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
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const tbody = document.getElementById("cart-table-body");
  tbody.innerHTML = "";
  let total = 0;
  cart.forEach((item, index) => {
    const itemSubtotal = item.price * item.quantity;
    total += itemSubtotal;
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td><a href="#" onclick="removeCartItem(${index})"><i class="far fa-times-circle"></i></a></td>
      <td><img src="${item.image}" alt="${item.title}" width="50"></td>
      <td>${item.title}</td>
      <td>$${item.price}</td>
      <td><input type="number" value="${
        item.quantity
      }" min="1" onchange="updateQuantity(${index}, this.value)"></td>
      <td>$${itemSubtotal.toFixed(2)}</td>
    `;
    tbody.appendChild(tr);
  });
  // Update subtotal
  const subtotalElem = document.querySelector("#subtotal table");
  if (subtotalElem) {
    subtotalElem.innerHTML = `
      <tr>
        <td>Cart Subtotal</td>
        <td>$${total.toFixed(2)}</td>
      </tr>
      <tr>
        <td>Shipping</td>
        <td>Free</td>
      </tr>
      <tr>
        <td><strong>Total</strong></td>
        <td><strong>$${total.toFixed(2)}</strong></td>
      </tr>
    `;
  }
}

function removeCartItem(index) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCartTable();
}

function updateQuantity(index, quantity) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  cart[index].quantity = parseInt(quantity);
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
      // Build order summary from localStorage
      const cart = JSON.parse(localStorage.getItem("cart")) || [];
      let summary =
        '<table style="width:100%;margin-bottom:1rem;"><tr><th>Product</th><th>Qty</th><th>Price</th></tr>';
      let total = 0;
      cart.forEach((item) => {
        const subtotal = item.price * item.quantity;
        total += subtotal;
        summary += `<tr><td>${item.title}</td><td>${
          item.quantity
        }</td><td>$${subtotal.toFixed(2)}</td></tr>`;
      });
      summary += `</table><strong>Total: $${total.toFixed(2)}</strong>`;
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
        // Clear cart
        localStorage.removeItem("cart");
        renderCartTable();
        checkoutModal.classList.remove("active");
        orderPlacedModal.classList.add("active");
        setTimeout(function () {
          orderPlacedModal.classList.remove("active");
          window.location.href = "index.html";
        }, 5000);
      } else {
        alert("Please fill all fields.");
      }
    });
  }
});

// --- Ensure Add to Cart stores in localStorage (already handled above) ---
// (No change needed unless you want to update the add-to-cart logic)
