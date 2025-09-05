<?php include'inc/navbar.php'?>

  
 
  <!-- ---Section Three--- -->
 <section class="section-three section" id="Arrivals">
  <h1 class="section-heading"></h1>
  
  <div class="card-container">
    
    
<?php
$conn = new mysqli('localhost','root','','luxera' );
$sql = "SELECT * FROM addproducts";
$result = $conn->query( $sql );
while ($row = $result->fetch_assoc()) {
    echo "
    <div class='card'>
        <img src='admin/backend/{$row['image']}' class='card-img' alt='Picture'/>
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