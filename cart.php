<?php include'inc/navbar3.php'?>

    <section id="cart" class="section-p1">
        <table width="100%">
            <thead>
                <tr>
                    <td>Remove</td>
                    <td>Image</td>
                    <td>Product</td>
                    <td>Price</td>
                    <td>Quantity</td>
                    <td>Subtotal</td>
                </tr>
            </thead>
            <tbody id="cart-table-body">
                <!-- Cart items will be injected here by JS -->
            </tbody>
        </table>

    </section>

    <section id="cart-add" class="section-p1">
        <div id="coupon">
             <h3>Apply Coupon</h3>
             <div>
                <input type="text" placeholder="Enter Your Coupon">
                <button class="normal">Apply</button>
             </div>
        </div>

        <div id="subtotal">
        <h3>Cart Total</h3>
        <table>
            <tr>
                <td>Cart Subtotal</td>
                <td>$ 335</td>
            </tr>
            <tr>
                <td>Shipping</td>
                <td>Free</td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td><strong>$ 335</strong></td>
            </tr>
        </table>
         <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#order">
    Proceed to checkout
  </button>
        </div>
    </section>

    <!-- Checkout Modal -->
    
<!-- Modal -->
<div class="modal fade" id="order" tabindex="-1" aria-labelledby="order" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="order">Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Long content here -->
       <form id="checkout-form-modal" method="POST" >
          <label for="modal-name">First Name</label>
          <input type="text" id="modal-name" name="firstName" required />

          <label for="modal-name">Last Name</label>
          <input type="text" id="modal-name" name="lastName" required />

          <label for="modal-name">Gender</label>
          <input type="text" id="modal-name" name="gender" required />

          <label for="modal-email">Email</label>
          <input type="email" id="modal-email" name="email" required />

          <label for="modal-address">Password</label>
          <input type="password" id="modal-address" name="password" required />

          <label for="modal-address">Number</label>
          <input type="number" id="modal-address" name="number" required />

          <!-- <label for="modal-payment">Payment Method</label>
          <select id="modal-payment" name="payment" required>
            <option value="">Select Payment Method</option>
            <option value="cod">Cash on Delivery</option>
            <option value="card">Credit/Debit Card</option>
            <option value="bank">Bank Transfer</option>
          </select> -->

          
        </form>
      </div>
     <div><button class="primary-btn" type="button" onclick="placeOrder()">Place Order</button>
</div>
    </div>
  </div>
</div>

    <!-- Order Placed Modal -->
    <div id="order-placed-modal" class="modal">
      <div class="modal-content">
        <h2>Order Placed!</h2>
        <p>Your order has been placed successfully.</p>
      </div>
    </div>

    <!-- Product Cards BELOW cart and checkout -->
    <section class="section-three section" id="Arrivals">
      <div class="card-container">
      <?php
$conn = new mysqli('localhost','root','','luxera' );
$sql = "SELECT * FROM addproducts LIMIT 3";
$result = $conn->query( $sql );
while ($row = $result->fetch_assoc()) {
    echo "
    <div class='card'>
        <img src='admin/backend/{$row['image']}' class='card-img' alt='Picture' />
        <h2>{$row['watch_name']}</h2>
        <p>RS {$row['price']}</p>
        <div id='star'>
            <i class='fas fa-star'></i>
            <i class='fas fa-star'></i>
            <i class='fas fa-star'></i>
            <i class='fas fa-star'></i>
            <i class='fas fa-star'></i>
        </div>
        <button>Add to Cart</button>
    </div>
    ";
}



?>
      </div>
    </section>
<?php include'inc/footer.php'?>