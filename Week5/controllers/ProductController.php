
<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private $productModel;

    public function __construct($db)
    {
        $this->productModel = new Product($db);
    }

    // Display all products
    public function index()
    {
        return $this->productModel->getAllProducts();
    }
}
