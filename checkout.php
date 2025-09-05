<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout - Luxera Watches</title>
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: #f9f9f9;
    }
    .container {
      max-width: 600px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 4px;
      border: 1px solid #ccc;
    }
    .btn {
      background: black;
      color: white;
      padding: 12px;
      border: none;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      border-radius: 4px;
    }
    .btn:hover {
      background: #444;
    }
    .cart-summary {
      background: #f1f1f1;
      padding: 10px;
      margin-top: 20px;
      border-radius: 4px;
    }
    .cart-summary h3 {
      margin-bottom: 10px;
    }
    .cart-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      border-bottom: 1px dashed #ccc;
      padding-bottom: 4px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="payment-success-box">
      <div class="success-icon">
        <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="28" cy="28" r="28" fill="#3CB371"/>
          <path d="M16 29.5L24.5 38L40 22.5" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <h2>Order Successful!</h2>
      <p class="success-message">Please enter your details to complete the order:</p>



      <form class="payment-form">
        <input type="email" placeholder="Email Address" required />
        <input type="text" placeholder="Card Number" maxlength="19" required />
        <div class="payment-row">
          <input type="text" placeholder="MM/YY" maxlength="5" required />
          <input type="text" placeholder="CVV" maxlength="4" required />
        </div>
      </form>


      <div class="order-summary">
        <div class="order-item-row">
          <span>Cartoon Astronaut T-Shirts x1</span>
          <span class="order-price">$88.00</span>
        </div>
        <div class="order-item-row">
          <span>Subtotal</span>
          <span class="order-price">$88.00</span>
        </div>
        <div class="order-item-row total-row">
          <span>Total</span>
          <span class="order-price">$88.00</span>
        </div>
      </div>
      <button class="pay-btn">Pay & Complete Order</button>
    </div>
  </div>

  <script>
    function displaySelectedCart() {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      const cartItemsContainer = document.getElementById('cart-items');
      const cartTotal = document.getElementById('cart-total');
      cartItemsContainer.innerHTML = '';

      let total = 0;
      cart.forEach(item => {
        const subtotal = item.price * item.quantity;
        total += subtotal;

        const div = document.createElement('div');
        div.classList.add('cart-item');
        div.innerHTML = `<span>${item.title} x ${item.quantity}</span><span>$${subtotal.toFixed(2)}</span>`;
        cartItemsContainer.appendChild(div);
      });

      cartTotal.innerText = total.toFixed(2);
    }

    document.getElementById('checkout-form').addEventListener('submit', function (e) {
      e.preventDefault();

      const name = document.getElementById('name').value;
      const email = document.getElementById('email').value;
      const address = document.getElementById('address').value;
      const payment = document.getElementById('payment').value;

      if (name && email && address && payment) {
        localStorage.removeItem('cart');
        alert(`Thank you ${name}, your order has been placed!`);
        window.location.href = 'index.html';
      } else {
        alert('Please fill all fields.');
      }
    });

    document.addEventListener('DOMContentLoaded', displaySelectedCart);
  </script>
</body>
</html>