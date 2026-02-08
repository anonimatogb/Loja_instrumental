<?php
require_once '../model/Product.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function getAllProducts() {
        return $this->productModel->getAllProducts();
    }

    public function getProductById($id) {
        return $this->productModel->getProductById($id);
    }
}
?>
