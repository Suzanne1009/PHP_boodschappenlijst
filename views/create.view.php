
<!-- Deze pagina bevat een invoerformulier met de volgende velden: name, quantity, unit price + hyperlinks -->
<?php require('partials/header.php') ?>
<?php require('partials/nav.php') ?>
    <h1>Add a new item to your list</h1>
    <table class="table">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Amount</th>
        </tr>
        <tr>
            <th><input type="string" class="productName"></th>
            <th><input type="number" class="productPrice"></th>
            <th><input type="number" class="productAmount"></th>
        </tr>

    </table>

<?php require('partials/footer.php') ?>