<?php

include 'connection.php';

if(isset($_POST['submit'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

  
    $query = "INSERT INTO users (fullname, email, username, password) VALUES ('$fullname', '$email', '$username', '$password')";

    $result = $connection->query($query);

    if ($result) {
       
        header("Location: login.php");
        exit();
    } else {
     
        echo "Registration failed. Please try again.";
    }
}


$connection->close();
?>
