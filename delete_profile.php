<?php
include "connection.php";


$email = $_GET['email'];

$query = "DELETE FROM users WHERE email='$email'";

$connection->query($query);

header("Location: login.php");

?>
