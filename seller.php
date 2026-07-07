<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post New Fish - Seller Dashboard</title>
    <link rel="stylesheet" href="seller.css">
</head>

<body>
    <?php
    include "header.php";
    ?>

    <h1 class="primary-heading">Welcome to Seller Dashboard </h1>
    <section class="form-container">
        <h1 class="heading-one">Post a New Fish Listing</h1>
        <form action="addFish.php" method="POST" class="form" enctype="multipart/form-data">
             <nav class="form-group">
                <label for="seller">seller id</label>
                <input type="number" name="sellerId" id="seller" placeholder="Your Id" min="1" required class="normalWidth">
            </nav>

            <nav class="form-group">
                <label for="fishname">fish name / type</label>
                <input type="text" name="fishName" id="fishname" placeholder="Eg. Tilapia,Kingfish" required class="normalWidth">
            </nav>

            <nav class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="textArea" placeholder="Add description about your Fish " class="normalWidth"></textarea>
            </nav>

            <nav class="form-group">
                <label for="pricePerKilogram">Price in (TZS)</label>
                <input type="number" id="pricePerKilogram" name="price" min="1" placeholder="e.g 12000" required class="normalWidth">
            </nav>

            <nav class="form-group">
                <label for="AvailableWeight">Available Weight (Kg)</label>
                <input type="number" id="AvailableWeight" name="availableWeight" min="1" placeholder="e.g 50" class="normalWidth" required>
            </nav>

            <nav class="form-group">
                <label for="FishImage">fish image</label>
                <input type="file" id="FishImage" name="fishImage" accept="image/*" required class="normalWidth">
            </nav>

            <button type="submit" class="btn-submit">Publish Fish</button>
        </form>
    </section>

    <?php
    include "footer.php";
    ?>
</body>

</html>