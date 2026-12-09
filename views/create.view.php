
<!-- Deze pagina bevat een invoerformulier met de volgende velden: name, quantity, unit price + hyperlinks -->
<?php require('partials/header.php') ?>
<?php require('partials/nav.php') ?>
    <h1>Add a new item to your list</h1>
<main>
    <div>
        <form method = "POST">
            <label for="name">Product</label>
            <div>
                <input type="text" id="name" name="name" rows="1" placeholder="Name" value="<?= $_POST['name'] ?? ''?>">

                <?php if (isset($errors['name'])) : ?>
                <p class="error-message">
                    <?= $errors['name'] ?>
                </p>
                <?php endif; ?>
            </div>
            
            <label for="quantity">Quantity</label>
            <div>
                <input type="number" id="quantity" name="quantity" rows="1" placeholder="Amount" value="<?= $_POST['quantity'] ?? ''?>">
                
                <?php if (isset($errors['quantity'])) : ?>
                <p class="error-message">
                    <?= $errors['quantity'] ?>
                </p>
                <?php endif; ?>
            
            </div>
            
            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
            <div class="mt-1">
                <input type="number" name="price" rows="1" step="0.01" placeholder="Price" value="<?= $_POST['price'] ?? ''?>">

                <?php if (isset($errors['price'])) : ?>
                <p class="error-message">
                    <?= $errors['price'] ?>
                </p>
                <?php endif; ?>
            </div>
                            
            <button type="submit">Save</button>
</form>
</div>
</main>


<?php require('partials/footer.php') ?>