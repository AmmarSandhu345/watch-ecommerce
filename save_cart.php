<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "luxera");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get JSON data from JavaScript
$data = json_decode(file_get_contents("php://input"), true);

// Get latest ID from addproducts and increment
$result = $conn->query("SELECT id FROM orders ORDER BY id DESC LIMIT 1");

if ($result && $row = $result->fetch_assoc()) {
    $customer_id = $row['id'] + 1;
} else {
    // Default to 1 if no rows exist
    $customer_id = 1;
}

// Loop through items and insert into customerorders
foreach ($data as $item) {
    $title = $conn->real_escape_string($item['title']);
    $price = intval($item['price']);
    $quantity = intval($item['quantity']);
    $subtotal = $price * $quantity;

    $sql = "INSERT INTO cart (user_id, product, price, quantity, subtotal)
            VALUES ($customer_id, '$title', $price, $quantity, $subtotal)";

    $conn->query($sql);
}

echo "Cart saved successfully!";
$conn->close();
?>
