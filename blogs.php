<?php include'inc/navbar2.php'?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Luxera Watch Blogs</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: white;
      font-family: 'Segoe UI', sans-serif;
    }
    .header-bg {
      background-color: #F7E3C0;
      padding: 40px 0;
      text-align: center;
      border-radius: 10px;
      margin-bottom: 30px;
    }
    .header-bg h1 {
      font-size: 36px;
      color: #333;
    }
    .blog-card {
      background-color: #F7E3C0;
      border: none;
      border-radius: 10px;
      transition: transform 0.3s;
    }
    .blog-card:hover {
      transform: translateY(-5px);
    }
    .card-img-top {
      height: 180px;
      object-fit: cover;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    .card-title {
      font-size: 20px;
      color: #333;
    }
    .card-text {
      font-size: 14px;
      color: #555;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="container">
    <div class="header-bg">
      <h1>Luxera Watch Blogs</h1>
    </div>
  </div>

  <!-- Blog Cards -->
  <div class="container mb-5">
    <div class="row g-4">
        <?php
$conn = new mysqli('localhost','root','','luxera' );
$sql = "SELECT * FROM addblogs";
$result = $conn->query( $sql );
while ($row = $result->fetch_assoc()) {
echo "
   <div class='col-md-6 col-lg-4'>
        <div class='card blog-card h-100'>
          <img src='admin/backend/{$row['image']}' class='card-img-top' alt='Luxury Watches'>
          <div class='card-body'>
            <a href='view-blog.php?id={$row['id']}'> <h5 class='card-title'>{$row['title']}</h5></a>
            <p class='card-text'>" . substr($row['description'], 0, 45) . "</p>
          </div>
        </div>
      </div>
";

}



?>
      
 

     

    </div>
  </div>

  <!-- Bootstrap JS (Optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php include'inc/footer.php'?>
