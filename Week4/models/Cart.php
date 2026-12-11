
<?php

class Cart
{
    private $productModel;

    public function __construct($productModel)
    {
        $this->productModel = $productModel;

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Add a product to the cart
    public function addItem($product_id)
    {
        $_SESSION['cart'][$product_id] =
            ($_SESSION['cart'][$product_id] ?? 0) + 1;
    }

    // Remove a product from the cart
    public function removeItem($product_id)
    {
        unset($_SESSION['cart'][$product_id]);
    }

    // Update product quantity
    public function updateQuantity($product_id, $quantity)
    {
        $quantity = max(0, (int)$quantity);

        if ($quantity == 0) {
            $this->removeItem($product_id);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }

    // Retrieve cart items and calculate totals
    public function getCartDetails()
    {
        $cart_products = [];
        $subtotal = 0;
        $total_items = 0;

        foreach ($_SESSION['cart'] as $product_id => $quantity) {

            $product = $this->productModel->getProductById($product_id);

            if ($product && $quantity > 0) {

                $product['cart_quantity'] = $quantity;

                $product['product_total'] =
                    $product['price'] * $quantity;

                $subtotal += $product['product_total'];
                $total_items += $quantity;

                $cart_products[] = $product;
            }
        }

        $tax = $subtotal * 0.05;
        $shipping = $subtotal * 0.10;
        $order_total = $subtotal + $tax + $shipping;

        return [
            'products' => $cart_products,
            'subtotal' => $subtotal,
            'total_items' => $total_items,
            'tax' => $tax,
            'shipping' => $shipping,
            'order_total' => $order_total
        ];
    }

    // Empty the shopping cart
    public function clearCart()
    {
        $_SESSION['cart'] = [];
    }
}
