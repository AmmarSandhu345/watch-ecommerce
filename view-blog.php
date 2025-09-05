<?php include'inc/navbar3.php'?>
<?php
$conn = new mysqli('localhost', 'root', '', 'luxera');

// Get ID from URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Query to fetch blog post by ID
    $query = "SELECT * FROM addblogs WHERE id = $id";
    $result = mysqli_query($conn, $query);

    // Check if blog exists
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        // Redirect or show not found message
        echo "<h2>Blog not found.</h2>";
        exit;
    }
} else {
    echo "<h2>Invalid blog ID.</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Luxera Blog - Top 5 Luxury Watches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: white;
    }

    .blog-container {
      background-color: #F7E3C0;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }

    .blog-title {
      color: #222;
    }

    .blog-meta {
      font-size: 14px;
      color: #555;
      margin-bottom: 30px;
    }

    .blog-image {
      border-radius: 10px;
      margin-bottom: 30px;
  
    }

    .blog-content h2 {
      margin-top: 30px;
      color: #444;
    }



  
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="blog-container mx-auto">
      <h1 class="blog-title mb-3">Top 5 Luxury Watches You Should Know in 2025</h1>
      <div class="blog-meta">Published on August 5, 2025 · by Luxera Team</div>
<!-- 
      <img src="https://via.placeholder.com/900x400" class="img-fluid blog-image" alt="Luxury Watch"> -->

      <div class="blog-content">
        <img src="admin/backend/<?php echo $row['image']?>" alt="" class="img-fluid" >
        <h1><?php echo $row['title']?></h1>
        <p><?php echo $row['description']?></p>
      </div>

      <div class="related-posts mt-5 pt-4 border-top">
        <h3 class="mb-4">You May Also Like</h3>
        <div class="d-grid gap-3">
          <a href="#">⏱️ How to Care for Your Luxury Watch</a>
          <a href="#">🛍️ Best Places to Buy Authentic Watches in Pakistan</a>
          <a href="#">🔧 Watch Maintenance Tips for Beginners</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include'inc/footer.php'?>
