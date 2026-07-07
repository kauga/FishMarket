<?php
// 1. Error Reporting for safety
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "connection.php";

// 2. Grab and sanitize the incoming form data
$fishId   = intval($_POST['fishId']);
$quantity = intval($_POST['quantity']);

// 3. Look up the fish to check current stock levels
$checkSql = "SELECT FishName, AvailableWeight FROM FishDetails WHERE Id = '$fishId'";
$checkResult = mysqli_query($conn, $checkSql);
$fish = mysqli_fetch_assoc($checkResult);

if (!$fish) {
    die("❌ Hitilafu: Samaki huyu hayupo kwenye mfumo wetu.");
}

$currentStock = $fish['AvailableWeight'];
$fishName     = $fish['FishName'];

// 4. TRANSACTION LOGIC
if ($quantity > $currentStock) {
    // Oops! Not enough stock left
    echo "<h2>⚠️ Samahani! Stock haitoshi.</h2>";
    echo "<p>Unajaribu kununua Kilo $quantity za $fishName lakini zilizobaki ni Kilo $currentStock tu.</p>";
    echo "<a href='index.php'>Rudi Sokoni</a>";
} else {
    // Perfect! Calculate the new stock level
    $newStock = $currentStock - $quantity;
    
    // Update the database row with the reduced weight balance
    $updateSql = "UPDATE FishDetails SET AvailableWeight = '$newStock' WHERE Id = '$fishId'";
    $updateResult = mysqli_query($conn, $updateSql);
    
    if ($updateResult) {
        // Success! Send them back to the market with a visual success cue
        header("Location: index.php?purchase=success&item=" . urlencode($fishName) . "&qty=" . $quantity);
        exit();
    } else {
        echo "❌ Hitilafu ya mfumo: Tumeshindwa kukamilisha malipo yako.";
    }
}
?>