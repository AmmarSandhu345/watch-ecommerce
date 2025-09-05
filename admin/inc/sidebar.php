<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Luxera Admin Panel</title>
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: white;
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background-color: #F7E3C0;
      padding: 20px;
      display: flex;
      flex-direction: column;
    }

    .sidebar h1 {
      color: #333;
      margin-bottom: 30px;
      text-align: center;
    }

    .sidebar a {
      text-decoration: none;
      color: #333;
      padding: 12px 15px;
      border-radius: 8px;
      margin-bottom: 10px;
      transition: background-color 0.3s;
    }

    .sidebar a:hover {
      background-color: white;
      border: 1px solid #ccc;
    }

    /* Main Content */
    .main-content {
      flex-grow: 1;
      padding: 40px;
    }

    .main-content h1 {
      color: #444;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <!-- <h2>Luxera</h2> -->
    <h1  style="font-family:Allison" ,="" cursive;"="""> Luxera</h1>
    <a href="all-products.php">All Products</a>
    <a href="all-orders.php">All Orders</a>
    <a href="add-prodcucts.php">Add Product</a>
     <a href="add-blogs.php">Add Blogs</a>
      <a href="all-blogs.php">All Blogs</a>
  </div>