<?php
include "connection.php";

$userName = $_POST["Username"];
$email = $_POST["Email"];
$password = $_POST["Password"];
$role = $_POST["Role"];

$sql = "insert into Users(UserName,Email,Password,Role) values('$userName','$email','$password','$role');";

$result = mysqli_query($conn,$sql);
?>