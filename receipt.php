<?php
// Grab data sent from buy_process.php
$fishName = $_GET['item'] ?? 'Unknown Fish';
$quantity = intval($_GET['qty'] ?? 0);
$pricePerKg = intval($_GET['price'] ?? 0);

// Calculate total cost
$totalCost = $quantity * $pricePerKg;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - Ocean Fresh</title>
    <style>
        :root {
            --primary-blue: #0F2C59;
            --secondary-teal: #4F709C;
            --success-green: #198754;
            --bg-light: #F8F9FA;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .receipt-container {
            background: #ffffff;
            max-width: 500px;
            width: 100%;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            text-align: center;
            border: 1px solid #E0E0E0;
        }

        .success-icon {
            font-size: 50px;
            color: var(--success-green);
            margin-bottom: 15px;
        }

        h2 {
            color: var(--primary-blue);
            margin-top: 0;
            margin-bottom: 25px;
        }

        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            text-align: left;
        }

        .receipt-table th, .receipt-table td {
            padding: 12px;
            border-bottom: 1px solid #EAEAEA;
        }

        .receipt-table th {
            color: #666666;
            font-weight: 600;
        }

        .total-row {
            font-size: 18px;
            font-weight: bold;
            color: var(--primary-blue);
            background-color: #F8F9FA;
        }

        .btn-return {
            display: inline-block;
            background-color: var(--primary-blue);
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            font-weight: bold;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .btn-return:hover {
            background-color: var(--secondary-teal);
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <div class="success-icon">✓</div>
        <h2>Malipo Imethibitishwa!</h2>
        <p style="color: #555; margin-bottom: 30px;">Asante kwa kufanya manunuzi nasi. Agizo lako limeshughulikiwa kikamilifu.</p>

        <table class="receipt-table">
            <tr>
                <th>Bidhaa (Item)</th>
                <td><strong><?php echo htmlspecialchars($fishName); ?></strong></td>
            </tr>
            <tr>
                <th>Kiasi (Quantity)</th>
                <td><?php echo $quantity; ?> Kg</td>
            </tr>
            <tr>
                <th>Bei kwa Kilo</th>
                <td><?php echo number_format($pricePerKg); ?> TZS</td>
            </tr>
            <tr class="total-row">
                <td>Jumla Kuu (Total)</td>
                <td style="color: var(--success-green);"><?php echo number_format($totalCost); ?> TZS</td>
            </tr>
        </table>

        <a href="index.php" class="btn-return">Rudi Sokoni (Back to Market)</a>
    </div>

</body>
</html>