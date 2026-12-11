
<?php

session_start();

require_once __DIR__ . '/config/db_connect.php';
require_once __DIR__ . '/controllers/CartController.php';

// Initialize cart controller
$cartController = new CartController($conn);

// Handle checkout
if (isset($_POST['checkout'])) {

    $cartController->checkout();

    header("Location: index.php");
    exit;
}

// Handle cart updates and removals
$cartController->handleRequest();

// Retrieve cart information
$cartData = $cartController->getCartDetails();

// Load shopping cart view
require_once __DIR__ . '/views/cart.php';

?>
