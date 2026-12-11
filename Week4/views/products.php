
<!DOCTYPE html>
<html>
<head>
    <title>K9 Training Supply</title>
</head>
<body>

<h1>K9 Training Supply</h1>

<p>Quality Equipment for Better Dog Training</p>

<h2>Product Catalog</h2>

<a href="cart.php">View Shopping Cart</a>

<?php foreach ($products as $product): ?>

    <?php
    $id = $product['product_id'];
    $cart_quantity = $_SESSION['cart'][$id] ?? 0;
    ?>

    <div>
        <h3>
            <?php echo htmlspecialchars($product['product_name']); ?>
        </h3>

        <p>Product ID: <?php echo $id; ?></p>

        <p>
            Description:
            <?php echo htmlspecialchars($product['description'] ?? ''); ?>
        </p>

        <p>
            Price: $<?php echo number_format($product['price'], 2); ?>
        </p>

        <p>Quantity in Cart: <?php echo $cart_quantity; ?></p>

        <form method="POST" action="index.php">
            <input type="hidden" name="product_id"
                   value="<?php echo $id; ?>">
            <input type="hidden" name="action" value="add">
            <button type="submit">Add to Cart</button>
        </form>

        <form method="POST" action="index.php">
            <input type="hidden" name="product_id"
                   value="<?php echo $id; ?>">
            <input type="hidden" name="action" value="update">

            <label>Quantity:</label>
            <input type="number" name="quantity"
                   min="0" value="<?php echo $cart_quantity; ?>">

            <button type="submit">Update Quantity</button>
        </form>

        <form method="POST" action="index.php">
            <input type="hidden" name="product_id"
                   value="<?php echo $id; ?>">
            <input type="hidden" name="action" value="remove">
            <button type="submit">Remove from Cart</button>
        </form>
    </div>

    <hr>

<?php endforeach; ?>

</body>
</html>
