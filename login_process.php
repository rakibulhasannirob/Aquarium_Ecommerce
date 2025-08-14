<?php
include 'connection.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email = '$email'";

$result = mysqli_query($connection, $query);

if ($result) {
  $row = mysqli_fetch_assoc($result);

  if ($row) {
    $storedPassword = $row['password']; 


    if ($password === $storedPassword) { 

      $username = $row['username']; 
      header("Location: profile.php?email=$email");

      exit(); 
    } else {
     
      header("Location: login.php?error=incorrect_password");
      exit(); 
    }
  } else {
 
    header("Location: login.php?error=user_not_found");
    exit(); 
  }
} else {

  header("Location: login.php?error=database_error");
  exit(); 
}


mysqli_close($connection);
?>
