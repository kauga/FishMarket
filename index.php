<?php
include "connection.php";

$sql = "SELECT Id, SellerId, FishName, Description, Price_Kilogram, AvailableWeight, Image_Url 
        FROM FishDetails 
        WHERE AvailableWeight > 0 
        ORDER BY Id DESC";

$result = mysqli_query($conn, $sql);

$fishItems = [];

if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $fishItems[] = $row;
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace - Ocean Fresh</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <!-- Top Navigation -->
    <nav class="navbar">
     <nav class="logo-group">
        <img src="./images/logo.jpg" alt="commpany logo" class="logo">
     </nav>
        <div>
            <span style="margin-right: 15px;">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Buyer'); ?></strong></span>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="market-container">

        <div class="market-header">
            <h2>Available Fresh Seafood Inventory</h2>
        </div>

        <div class="fish-grid">
            <?php if (!empty($fishItems)): ?>
                <?php foreach ($fishItems as $fish): ?>
                    <div class="fish-card">

                        <!-- Renders the actual uploaded image path from your database -->
                        <img class="fish-image" src="<?php echo htmlspecialchars($fish['Image_Url']); ?>" alt="Seafood Image">

                        <div class="fish-info">
                            <h3 class="fish-name"><?php echo htmlspecialchars($fish['FishName']); ?></h3>
                            <p class="fish-desc"><?php echo htmlspecialchars($fish['Description']); ?></p>

                            <div class="fish-meta">
                                <span class="fish-price"><?php echo number_format($fish['Price_Kilogram']); ?> TZS / Kg</span>
                                <span class="fish-stock">Stock: <?php echo $fish['AvailableWeight']; ?> Kg</span>
                            </div>

                            <!-- The action form for checkout -->
                            <form class="purchase-form" action="checkout.php" method="POST">
                                <input type="hidden" name="fishId" value="<?php echo $fish['Id']; ?>">
                                <input class="input-weight" type="number" name="quantity" min="1" max="<?php echo $fish['AvailableWeight']; ?>" placeholder="Kg" required>
                                <button type="submit" class="btn-buy">Buy Now</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-items">
                    <h3>Hakuna samaki waliopo kwa sasa hivi.</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
include "footer.php";
    ?>

</body>

</html>
