
<?php


class Product
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Retrieve all products
    public function getAllProducts()
    {
        $sql = "SELECT * FROM products ORDER BY product_id";

        $stmt = $this->conn->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retrieve one product by ID
    public function getProductById($product_id)
    {
        $sql = "SELECT * FROM products WHERE product_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$product_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
