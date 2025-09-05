<?php
$username = $_POST['username'];
$password = $_POST['password'];

// Database connection
$conn = new mysqli('localhost', 'root', '', 'luxera');

if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
} else {


    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
       header('Location: ../index.php');
    } else {
        echo "Invalid username or password.";
    }

    $conn->close();
}
?>
