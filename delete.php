<?php
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$dbname="xioami";
$con = new mysqli($dbhost,$dbuser,$dbpass,$dbname);
if($con->connect_error){
die("connection failed");
}

$name=$_GET['name'];
$query="delete from xioami_employee where name='$name'";
$con->query($query);
header("location: /xioami/show.php ");
?>