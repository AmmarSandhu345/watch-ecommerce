<?php include'inc/navbar2.php'?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Clicker+Script&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

      <!-- Carousel Hero Section -->
     <?php
$conn = new mysqli('localhost', 'root', '', 'luxera');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch latest 3 products by ID (assuming higher ID = newer)
$sql = "SELECT * FROM addproducts ORDER BY id DESC LIMIT 3";
$result = $conn->query($sql);
?>

<header>
  <div class="carousel" id="hero-carousel">
    <div class="carousel-slides">
      <?php
      $active = 'active';
      while ($row = $result->fetch_assoc()) {
          echo '
          <div class="carousel-slide ' . $active . '">
            <img src="admin/backend/' . htmlspecialchars($row['image']) . '" class="header-image" alt="' . htmlspecialchars($row['watch_name']) . '" />
            <div class="carousel-content">
              <h1 class="header-heading" style="font-family: Allison", cursive;">';

          // You can set a different tagline for each product based on name or a field
          if (str_contains(strtolower($row['watch_name']), 'omega')) {
              echo 'Pure Luxury';
          } elseif (str_contains(strtolower($row['watch_name']), 'rolex')) {
              echo 'Timeless Elegance';
          } else {
              echo 'Modern Style';
          }

          echo '</h1>
              <h2 class="product-name">' . htmlspecialchars($row['watch_name']) . '</h2>
              <p class="header-pricing">RS ' . htmlspecialchars($row['price']) . '</p>
              <div class="btn-container">
                <button class="primary-btn">Discover</button>
                <button class="secondary-btn">Add to Cart</button>
              </div>
            </div>
          </div>';
          $active = ''; // only the first slide should be active
      }
      ?>
    </div>

    <!-- Carousel controls -->
    <button class="carousel-arrow left" id="carousel-prev">&#10094;</button>
    <button class="carousel-arrow right" id="carousel-next">&#10095;</button>
    <div class="carousel-dots" id="carousel-dots"></div>
  </div>
</header>

    </section>

    <!-- ---Section Two--- -->
    <section class="section-two section" id="Product">
      <div class="container">
        <div class="section-two-inner-container">
          <div class="content">
            <!-- <h1 class="section-two-heading">Quartz Casio</h1> -->
            <h1 class="section-two-heading" style="font-family: googleapis" ,="" cursive;"="">Quartz Casio</h1>
            <p class="section-two-para">
              Lorem ipsum dolor sit amet consectetur adipisicing elit.
              Recusandae obcaecati accusantium ipsum voluptates? Labore deserunt
              blanditiis rem tempora voluptate earum molestiae maiores optio
              ipsam eos?
            </p>
            <p class="section-two-pricing">$3,899</p>
            <button class="section-two-btn">Order Now</button>
          </div>
          <div class="image-container">
            <img src="Picture/product watch.png" class="section-two-image" />
          </div>
        </div>
      </div>
    </section>
    <!-- ---Section Three--- -->
    <section class="section-three section" id="Arrivals">
      <!-- <h1 class="section-heading">New Arrivals</h1> -->
      <h1 class="section-heading" style="font-family: googleapis" ,="" cursive;"="">New Arrivals</h1>

      <div class="card-container">
    <?php
$conn = new mysqli('localhost','root','','luxera' );

// ✅ Get only 3 products
$sql = "SELECT * FROM addproducts LIMIT 3";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "
    <a href='view-product.php?id={$row['id']}' style='text-decoration:none; color:inherit;'>
        <div class='card'>
         <a href='view-product.php?id={$row['id']}' style='text-decoration:none; color:inherit;'>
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
             </a>
            <button>Add to Cart</button>
        </div>
    </a>
    ";
}
?>


    
      </div>
    </section>

    <!-- ---Section Four--- -->
    <section class="section-four section" id="Offers">
      <div class="section-four-container">
        <div class="content">
          <h1 class="section-four-offer">50% off</h1>
          <h1 class="section-four-heading">Special Collection</h1>
          <button class="section-four-btn">Shop Now</button>
        </div>
      </div>
    </section>

    <!-- ---Section Five--- -->
    <section class="section-five section" id="Collection">
      <!-- <h1 class="section-heading">Collection</h1> -->
      <h1 class="section-heading" style="font-family: googleapis" ,="" cursive;"="">Collection</h1>

      <div class="grid-card-container">
        <div class="grid-card" collection="Rado"></div>
        <div class="grid-card" collection="Geneve"></div>
        <div class="grid-card" collection="Tissot"></div>
        <div class="grid-card" collection="Cartier"></div>
        <div class="grid-card" collection="Omega"></div>
        <div class="grid-card" collection="Fitron"></div>
      </div>
    </section>


   <?php include'inc/footer.php'?>