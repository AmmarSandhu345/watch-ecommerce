<?php include'inc/sidebar.php'?>
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product with Sidebar</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: white;
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 200px;
      background-color: #F7E3C0;
      padding: 20px;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    }

    .sidebar h2 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: #333;
      text-decoration: none;
      margin: 10px 0;
      font-weight: bold;
    }

    .sidebar a:hover {
      text-decoration: underline;
    }

    /* Main Content */
    .main-content {
      margin-left: 220px; /* leave space for sidebar */
      padding: 40px 20px;
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background-color: #F7E3C0;
      padding: 20px;
      border-radius: 10px;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #333;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"] {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #ffffff;
      border: 2px solid #F7E3C0;
      color: #333;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #f0d4a6;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
<div class="sidebar">
    <h1 style="font-family: googleapis" ,="" cursive;"="">Luxera</h1>
    <a href="all-products.php">All Products</a>
    <a href="all-orders.php">All Orders</a>
    <a href="add-products.php">Add Product</a>
     <a href="add-blogs.php">Add Blog</a> 
     <a href="all-blogs.php">All Blogs</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="form-container">
      <h2>Add Product</h2>
<!-- CKEditor CDN -->
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>

<form action="backend/product.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="watchImage">Picture</label>
        <input type="file" id="watchImage" name="picture" accept="image/*" required>
    </div>

    <div class="form-group">
        <label for="watchName">Watch Name</label>
        <input type="text" id="watchName" name="watchName" placeholder="Enter watch name" required>
    </div>

    <div class="form-group">
        <label for="price">Price (Rs.)</label>
        <input type="number" id="price" name="price" placeholder="Enter price" required>
    </div>

    <!-- Description with CKEditor -->
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Enter product description"></textarea>
    </div>

    <button type="submit">Add Product</button>
</form>

<!-- Initialize CKEditor -->
<script>
    CKEDITOR.replace('description');
</script>

    </div>
  </div>

</body>
</html>
