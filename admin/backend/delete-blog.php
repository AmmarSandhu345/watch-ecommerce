<?php
$conn = new mysqli('localhost', 'root', '', 'luxera');

$id = $_GET['id'];

$sql = "DELETE FROM addblogs WHERE id = $id";
$conn->query($sql);

header('Location: ../all-blogs.php');
exit();
?>
