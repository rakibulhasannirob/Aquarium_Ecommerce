<?php
include "connection.php";


$post_id = $_GET['post_id'];

$query = "DELETE FROM blog_posts WHERE post_id='$post_id'";


$connection->query($query);


header("location: blog.php");

?>


