
  <?php include'inc/navbar.php'?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Clicker+Script&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
 
  <!-- ---Section Three--- -->
 <section class="section-three section" id="Arrivals">
  <!-- <h1 class="section-heading">New Arrivals</h1> -->
  
  <h1 class="section-heading" style="font-family: googleapis" ,="" cursive;"="">New Arrivals</h1>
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
