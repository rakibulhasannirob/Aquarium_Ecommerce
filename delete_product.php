<?php
include "connection.php";


$productId = $_GET['id'];

$query = "DELETE FROM products WHERE id = '$productId'";

$connection->query($query);

header("Location: aquatic.php");

?>


