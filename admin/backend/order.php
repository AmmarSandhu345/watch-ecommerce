<?php
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$password = $_POST['password'];
$number = $_POST['number'];
// Datebase connection
$conn = new mysqli('localhost', 'root', '', 'luxera');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("insert into users(first_name, last_name, gender, email, password, number) values(?, ?, ?, ?, ?, ?)");


    $stmt->bind_param("ssssss", $firstName, $lastName, $gender, $email, $password, $number);



   if($stmt->execute()) {
    header("Location: ../../thankyou.php");
} else {
    echo "Error";
}

    
    $stmt->close();
    $conn->close();
}


?>