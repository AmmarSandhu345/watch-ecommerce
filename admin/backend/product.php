<?php
// Get form fields
$watchname   = $_POST['watchName'];
$price       = $_POST['price'];
$description = $_POST['description']; // Get CKEditor description

// File upload handling
$targetDir = "uploads/";
$targetFile = $targetDir . basename($_FILES["picture"]["name"]);
$imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

// Validate file type
$allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($imageFileType, $allowedTypes)) {
    die("Only JPG, JPEG, PNG & GIF files are allowed.");
}

// Move uploaded file
if (move_uploaded_file($_FILES["picture"]["tmp_name"], $targetFile)) {
    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'luxera');
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    } else {
        // Save image path and data to DB (added description)
        $stmt = $conn->prepare("INSERT INTO addproducts (image, watch_name, price, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $targetFile, $watchname, $price, $description);

        if ($stmt->execute()) {
            header("Location: ../all-products.php");
            exit();
        } else {
            echo "Database Insert Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
} else {
    echo "Sorry, there was an error uploading your file.";
}
?>
