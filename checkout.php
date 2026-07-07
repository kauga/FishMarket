<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "connection.php";

// Grab details from the index.php form submission
$fishId = intval($_POST['fishId']);
$requestedQuantity = intval($_POST['quantity']);

// Fetch fish details to calculate the price and verify availability
$sql = "SELECT FishName, Price_Kilogram, AvailableWeight, Image_Url FROM FishDetails WHERE Id = '$fishId'";
$result = mysqli_query($conn, $sql);
$fish = mysqli_fetch_assoc($result);

if (!$fish) {
    die("❌ Error: Fish item not found.");
}

// Safety check: Make sure they aren't trying to buy more than what is available
if ($requestedQuantity > $fish['AvailableWeight']) {
    echo "<h2>⚠️ Stock Alert!</h2>";
    echo "<p>You requested $requestedQuantity Kg, but only " . $fish['AvailableWeight'] . " Kg is available.</p>";
    echo "<a href='index.php'>Go Back and change amount</a>";
    exit();
}

// Calculate total price
$totalCost = $requestedQuantity * $fish['Price_Kilogram'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Your Order - Ocean Fresh</title>
    <style>
        :root {
            --primary-blue: #0F2C59;
            --secondary-teal: #4F709C;
            --accent-coral: #FF6B6B;
            --bg-light: #F8F9FA;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .checkout-box {
            background: #fff;
            padding: 30px;
            max-width: 450px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            border: 1px solid #E0E0E0;
        }
        h2 { color: var(--primary-blue); margin-top: 0; }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #EEE;
            font-size: 16px;
        }
        .total-row {
            font-weight: bold;
            font-size: 18px;
            color: #198754;
            background: #E8F5E9;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
        }
        .actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 12px;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-size: 15px;
        }
        .btn-confirm {
            background-color: var(--primary-blue);
            color: white;
        }
        .btn-confirm:hover { background-color: #1a4380; }
        .btn-back {
            background-color: #6C757D;
            color: white;
            text-align: center;
        }
        .btn-back:hover { background-color: #5a6268; }
    </style>
</head>
<body>

    <div class="checkout-box">
        <h2>Hakiki Agizo Lako (Review Order)</h2>
        <p style="color: #666;">Tafadhali kagua mchanganuo wa malipo yako kabla ya kuendelea.</p>

        <div class="detail-row">
            <span>Aina ya Samaki (Item):</span>
            <strong><?php echo htmlspecialchars($fish['FishName']); ?></strong>
        </div>
        <div class="detail-row">
            <span>Kiasi Unachonunua (Weight):</span>
            <strong><?php echo $requestedQuantity; ?> Kg</strong>
        </div>
        <div class="detail-row">
            <span>Bei kwa Kilo (Rate):</span>
            <span><?php echo number_format($fish['Price_Kilogram']); ?> TZS</span>
        </div>
        <div class="detail-row total-row">
            <span>Jumla ya Malipo (Total):</span>
            <span><?php echo number_format($totalCost); ?> TZS</span>
        </div>

        <div class="actions">
            <a href="index.php" class="btn btn-back">Badili Kilo (Go Back)</a>

            <form action="buy_process.php" method="POST" style="flex: 1; margin: 0;">
                <input type="hidden" name="fishId" value="<?php echo $fishId; ?>">
                <input type="hidden" name="quantity" value="<?php echo $requestedQuantity; ?>">
                <button type="submit" class="btn btn-confirm">Thibitisha Malipo (Pay)</button>
            </form>
        </div>
    </div>

</body>
</html>