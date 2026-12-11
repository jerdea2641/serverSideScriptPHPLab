
<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Cart.php';

class CartController
{
    private $cartModel;

    public function __construct($db)
    {
        $productModel = new Product($db);
        $this->cartModel = new Cart($productModel);
    }

    // Process shopping cart actions
    public function handleRequest()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $product_id = (int)($_POST['product_id'] ?? 0);
            $action = $_POST['action'] ?? '';

            if ($product_id > 0) {

                switch ($action) {

                    case "add":
                        $this->cartModel->addItem($product_id);
                        break;

                    case "remove":
                        $this->cartModel->removeItem($product_id);
                        break;

                    case "update":
                        $quantity = (int)($_POST['quantity'] ?? 0);
                        $this->cartModel->updateQuantity(
                            $product_id,
                            $quantity
                        );
                        break;
                }
            }
        }
    }

    // Return cart information
    public function getCartDetails()
    {
        return $this->cartModel->getCartDetails();
    }

    // Complete checkout
    public function checkout()
    {
        $this->cartModel->clearCart();
    }
}
