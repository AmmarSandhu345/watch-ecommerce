<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'luxera');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product ID from URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch product details (including description)
    $sql = "SELECT picture, price, watch_name, description, created_at 
            FROM addproducts 
            WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        die("Product not found.");
    }
} else {
    die("Invalid product ID.");
}
?>

<?php include 'inc/navbar3.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Product Image -->
            <div class="col-md-6 text-center">
                <img src="admin/backend/<?php echo htmlspecialchars($product['picture']); ?>" 
                     alt="<?php echo htmlspecialchars($product['watch_name']); ?>" 
                     class="img-fluid rounded shadow-sm">
            </div>

            <!-- Product Details -->
            <div class="col-md-6">
                <h1 class="mb-3"><?php echo htmlspecialchars($product['watch_name']); ?></h1>
                <h4 class="text-success mb-4">RS <?php echo number_format($product['price']); ?></h4>
                <p class="text-muted mb-4">
                    Added on: <?php echo date("F j, Y", strtotime($product['created_at'])); ?>
                </p>

                <div class="d-flex gap-3 mb-4">
                    <button class="btn btn-primary secondary-btn btn-lg">Add to Cart</button>
                    <a href="index.php" class="btn btn-outline-secondary btn-lg">Back to Home</a>
                </div>

                <!-- Description Section -->
                <div class="product-description mt-4">
                    <h5>Description</h5>
                    <div class="p-3 border rounded bg-light">
                        <?php echo $product['description']; // CKEditor content (already HTML) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'inc/footer.php'; ?>
