<?php include 'inc/sidebar.php'; ?>

<div class="main-content">
<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "luxera");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch order data
$sql = "SELECT cart.product, cart.quantity, users.email, users.number,
        cart.price, users.first_name
        FROM cart
        JOIN users ON cart.user_id = users.id";


$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Orders</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: white;
      font-family: Arial, sans-serif;
    }
    .card-header {
      background-color: #F7E3C0 !important;
    }
    .main-content {
      padding: 30px;
    }
  </style>
</head>
<body>

  <div class="container my-5">
    <h1 class="text-center mb-4">Customer Order Details</h1>
    
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card shadow">
          <div class="card-header">
            <h4 class="mb-0 text-center text-dark">Customer Orders</h4>
          </div>
          <div class="card-body bg-white">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover text-center">
                <thead class="table-dark">
                  <tr>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['product']); ?></td>
                        <td>Rs <?php echo number_format($row['price']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="6" class="text-center">No orders found.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>

<?php
$conn->close();
?>
</div>
