<?php include'inc/sidebar.php'?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sidebar with Form</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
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
      left: 0;
      top: 0;
      bottom: 0;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
    }

    .sidebar h3 {
      margin-bottom: 20px;
      color: #333;
      text-align: center;
    }

    .sidebar a {
      display: block;
      margin: 10px 0;
      text-decoration: none;
      color: #333;
      font-weight: 600;
    }

    .sidebar a:hover {
      color: #000;
      text-decoration: underline;
    }

    /* Main Content */
    .main-content {
      margin-left: 220px; /* Space for sidebar */
      display: flex;
      justify-content: center;
      align-items: center;
      width: calc(100% - 220px);
      padding: 40px 20px;
    }

    .form-container {
      background-color: #F7E3C0;
      padding: 30px;
      border-radius: 16px;
      width: 100%;
      max-width: 650px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #333;
    }

    input[type="text"],
    input[type="file"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    textarea {
      resize: vertical;
      height: 150px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: white;
      color: #333;
      font-weight: bold;
      border: 2px solid #333;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      background-color: #e0c9a5;
      color: white;
      border-color: #e0c9a5;
    }
  </style>
  <!-- ✅ CKEditor 5 CDN -->
  <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
</head>
<body>

  <div class="main-content">
    <div class="form-container">
      <h2>Add Blogs</h2>
      <form action="backend/blogs.php" method="post" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" placeholder="Enter title" required>

        <label for="image">Image</label>
        <input type="file" id="image" name="image" accept="image/*" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Enter description..."></textarea>

        <button type="submit">Submit</button>
      </form>
    </div>
  </div>

  <!-- ✅ Activate CKEditor -->
  <script>
    ClassicEditor
      .create(document.querySelector('#description'))
      .catch(error => {
          console.error(error);
      });
  </script>

</body>
</html>
