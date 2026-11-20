<?php require('partials/header.php') ?>
<?php require('partials/nav.php') ?>

    <h1>Boodschappenlijst</h1>
    <table class="table">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Amount</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($products as $product) : ?>
            <tr>
                <th><?= $product["name"]; ?></th>
                <td class="productPrice"><?= $product["price"]; ?></td>
                <td class="productQuantity"><?= $product["quantity"]; ?></td>
                <td class="productTotalCost"><?= $product["quantity"] * $product["price"]; ?></td>
            </tr>
        <?php endforeach; ?>
        
        <tr>
            <td colspan="3">Total</td>
            <td id="totalCost"><?=$totalAmount; ?></td>
        </tr>
    </table>

<?php require('partials/footer.php') ?>    