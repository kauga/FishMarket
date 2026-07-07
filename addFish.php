<?php
include "connection.php";

$sellerId = $_POST["sellerId"];
$fishname = $_POST["fishName"];
$description = $_POST["textArea"];
$price = $_POST["price"];
$weight = $_POST["availableWeight"];

// Image handling
$imageName = $_FILES["fishImage"]["name"];
$tmpName = $_FILES["fishImage"]["tmp_name"];

$targetDir = "/Applications/XAMPP/xamppfiles/htdocs/FishMarket/uploads/";

$folder = "uploads/" . $imageName;

move_uploaded_file($tmpName, $folder);

// insert query
$sql = "INSERT INTO FishDetails 
(SellerId, FishName, Description, Price_Kilogram, AvailableWeight, Image_Url) 
VALUES ('$sellerId', '$fishname', '$description', '$price', '$weight', '$folder')";

$resultAdd = mysqli_query($conn, $sql);

if ($resultAdd) {
    
    header("Location: seller.php?status=success");
    exit();
} else {

}


?>