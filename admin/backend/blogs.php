<?php
// Get form fields
$title= $_POST['title'];
$description = $_POST['description'];

// File upload handling
$targetDir = "uploads/";
$targetFile = $targetDir . basename($_FILES["image"]["name"]);
$imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

// Optional: validate file type
$allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
if (!in_array($imageFileType, $allowedTypes)) {
    die("Only JPG, JPEG, PNG & GIF files are allowed.");
}

// Move uploaded file
if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'luxera');
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    } else {
        // Save image path and data to DB
        $stmt = $conn->prepare("INSERT INTO addblogs (image, title, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $targetFile, $title, $description);

        if ($stmt->execute()) {
            header("Location: ../all-blogs.php");
            exit();
        } else {
            echo "Database Insert Error.";
        }

        $stmt->close();
        $conn->close();
    }
} else {
    echo "Sorry, there was an error uploading your file.";
}
?>
