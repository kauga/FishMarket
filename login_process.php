<?php
include "connection.php";

$name = $_POST["FullName"];
$email = $_POST["Email"];
$password = $_POST["Password"];

$sql = "SELECT * FROM Users 
        WHERE UserName = '$name' 
        AND Email = '$email' 
        AND Password = '$password'";

$sqlResult = mysqli_query($conn, $sql);

$row = mysqli_num_rows($sqlResult);

if ($row > 0) {
    $row1 = mysqli_fetch_array($sqlResult);

    if ($row1["Role"] == 'buyer') {
        header("location: index.php");
    } else if ($row1["Role"] == 'seller') {
        header("location: seller.php");
    } elseif ($row1["Role"] == 'Manager') {
        header("location: admin.php");
    }
} else {
    // header("location: login.php");
    echo "wakusindikiza";
    exit();
}

?>
