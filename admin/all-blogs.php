<?php include'inc/sidebar.php'?>
 <div class="main-content">
<?php

$conn = new mysqli('localhost', 'root', '', 'luxera');

$sql = "SELECT * FROM addblogs";
$result = $conn->query($sql);

// Include Bootstrap CSS
echo '
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h2 class="mb-3">All Blogs</h2>
<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
        <th> NO# </th>
            <th>Title</th>
            <th>Image</th>
            <th>Description</th>
             <th>Remove</th>
        </tr>
    </thead>

<tbody>';
$count = 1; // Start from 1 if you want to display row numbers

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '
        <tr>
            <td>' . $count++ . '</td>
            <td>' . htmlspecialchars($row["title"]) . '</td>
            <td><img src="backend/' . htmlspecialchars($row["image"]) . '" width="100" height="100" alt="Watch Image"></td>
            <td>' . htmlspecialchars($row["description"]) . '</td>
            <td onClick="return confirm(\'Are you sure you want to delete this?\')">
                <a href="backend/delete-blog.php?id=' . $row["id"] . '">
                    <i class="fas fa-trash-alt" style="color: blue;"></i>
                </a>
            </td>
        </tr>';
    }
} else {
    echo '<tr><td colspan="5" class="text-center">No products found.</td></tr>';
}

echo '</tbody>

</table>
</div>';
?>

</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">