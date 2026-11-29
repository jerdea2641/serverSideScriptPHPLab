
<?php
session_start();
require_once 'db_connect.php';

// Handle checkout
if (isset($_POST['checkout'])) {
    $_SESSION['cart'] = [];
    header("Location: index.php");
    exit;
}

// Get cart contents
$cart = $_SESSION['cart'] ?? [];

$subtotal = 0;
$total_items = 0;
$cart_products = [];

foreach ($cart as $product_id => $quantity) {

    $stmt = $conn->prepare(
        "SELECT * FROM Products WHERE product_id = ?"
    );

    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product && $quantity > 0) {
        $product['cart_quantity'] = $quantity;
        $product['product_total'] = $product['price'] * $quantity;

        $subtotal += $product['product_total'];
        $total_items += $quantity;

        $cart_products[] = $product;
    }
}

// Calculate order totals
$tax = $subtotal * 0.05;
$shipping = $subtotal * 0.10;
$order_total = $subtotal + $tax + $shipping;
?>

<!DOCTYPE html>
<html>
<head>
    <title>K9 Training Supply - Shopping Cart</title>
</head>
<body>

<h1>K9 Training Supply</h1>

<h2>Shopping Cart</h2>

<?php if (empty($cart_products)): ?>

    <p>Your shopping cart is empty.</p>

<?php else: ?>

    <?php foreach ($cart_products as $product): ?>

        <div>
            <h3>
                <?php echo htmlspecialchars($product['product_name']); ?>
            </h3>

            <p>Product ID:
                <?php echo $product['product_id']; ?>
            </p>

            <p>Quantity Ordered:
                <?php echo $product['cart_quantity']; ?>
            </p>

            <p>Individual Cost:
                $<?php echo number_format($product['price'], 2); ?>
            </p>

            <p>Product Total:
                $<?php echo number_format($product['product_total'], 2); ?>
            </p>
        </div>

        <hr>

    <?php endforeach; ?>

    <h3>Order Summary</h3>

    <p>Total Items Ordered: <?php echo $total_items; ?></p>

    <p>Subtotal: $<?php echo number_format($subtotal, 2); ?></p>

    <p>Tax (5%): $<?php echo number_format($tax, 2); ?></p>

    <p>Shipping & Handling (10%):
        $<?php echo number_format($shipping, 2); ?>
    </p>

    <h3>Order Total:
        $<?php echo number_format($order_total, 2); ?>
    </h3>

    <form method="POST">
        <button type="submit" name="checkout">
            Check Out
        </button>
    </form>

<?php endif; ?>

<br>

<a href="index.php">Continue Shopping</a>

</body>
</html>
