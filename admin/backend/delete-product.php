<?php
$conn = new mysqli('localhost', 'root', '', 'luxera');

$id = $_GET['id'];

$sql = "DELETE FROM addproducts WHERE id = $id";
$conn->query($sql);

header('Location: ../all-products.php');
exit();
?>
