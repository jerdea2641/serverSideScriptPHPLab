
<?php

session_start();

require_once __DIR__ . '/config/db_connect.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CartController.php';

// Initialize controllers
$productController = new ProductController($conn);
$cartController = new CartController($conn);

// Handle shopping cart actions
$cartController->handleRequest();

// Retrieve products
$products = $productController->index();

// Load product view
require_once __DIR__ . '/views/products.php';

?>
