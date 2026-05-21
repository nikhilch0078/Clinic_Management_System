<?php
// $conn = mysqli_connect('localhost','root','','login_db');


$conn = new mysqli('localhost','root','','login_db');
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}



?>