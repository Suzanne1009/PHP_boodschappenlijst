<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Boodschappenlijst</title>
    <link rel="stylesheet" href="style.css">
</head>


<body>
    <table class="table">
        <tr>
            <th>Product</th>
            <th>Prijs</th>
            <th>Hoeveelheid</th>
            <th>Subtotaal</th>
        </tr>
        <?php foreach ($products as $product) : ?>
            <tr>
                <th><?= $product["name"]; ?></th>
                <td class="productPrice"><?= $product["price"]; ?></td>
                <td class="productQuantity"><?= $product["amount"]; ?></td>
                <td class="productTotalCost"><?= $product["amount"] * $product["price"]; ?></td>
            </tr>
        <?php endforeach; ?>
        
        <tr>
            <td colspan="3">Totaal</td>
            <td id="totalCost"><?=$totalAmount; ?></td>
        </tr>
    </table>


    
  <script src="script.js"></script>
</body>
</html>