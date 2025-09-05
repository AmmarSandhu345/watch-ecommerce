<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <a href="index.php">
    <title>Luxera</title>
  </a>

  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />


  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <!-- ---Section One--- -->
  <section class="section-one section">

    <section class="section-one section">
      <nav>
        <div class="logo">
          <a href="index.php">Luxera</a>

        </div>
        <ul class="navlinks" id="navlinks">
          <li><a href="index.php">Home</a></li>
          <li><a href="product.php">Product</a></li>
          <li><a href="arrivals.php">Arrivals</a></li>
          <li><a href="blogs.php">Blogs</a></li>
          <li><a href="offers.php">Offers</a></li>
          <li><a href="collection.php">Collection</a></li>
          <li><a href="cart.php"><i class="far fa-shopping-bag"></i></a></li>
        </ul>
        <div class="hamburger" id="hamburger">
          <div class="line"></div>
          <div class="line"></div>
          <div class="line"></div>
        </div>
      </nav>

      <?php
      // Connect to the database
      $conn = new mysqli('localhost', 'root', '', 'luxera');

      // Check connection
      if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
      }

      // Fetch product with ID 3
      $sql = "SELECT * FROM addproducts WHERE id = 1";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Extract data
        $image = $row['image'];       // e.g., 'omega blue.png'
        $watchName = $row['watch_name']; // e.g., 'Blue Omega SA'
        $price = $row['price'];         // e.g., '3879'
      } else {
        echo "Product not found.";
        exit;
      }
      ?>

      <!-- HTML Part -->
      <header>
        <div class="image-container">
          <img src="admin/backend/<?php echo htmlspecialchars($image); ?>" class="header-image" />
        </div>
        <div class="content">
          <h1 class="header-heading" style="font-family:Allison" ,="" cursive;"=""">Pure Luxury</h1>
    <h2 class=" product-name"><?php echo htmlspecialchars($watchName); ?></h2>
            <p class="header-pricing">Rs<?php echo number_format($price); ?></p>
            <div class="btn-container">
              <button class="primary-btn">Discover</button>
              <button class="secondary-btn">Add to Cart</button>
            </div>
        </div>
      </header>

    </section>