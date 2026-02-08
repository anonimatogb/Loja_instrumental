<?php
require_once '../model/Cart.php';

class CartController {
    private $cartModel;

    public function __construct() {
        $this->cartModel = new Cart();
    }

    public function getCart($userId) {
        return $this->cartModel->getCartByUserId($userId);
    }

    public function addToCart($userId, $productId, $quantity) {
        return $this->cartModel->addToCart($userId, $productId, $quantity);
    }

    public function updateCart($userId, $productId, $quantity) {
        return $this->cartModel->updateCartItem($userId, $productId, $quantity);
    }

    public function removeFromCart($userId, $productId) {
        return $this->cartModel->removeFromCart($userId, $productId);
    }

    public function clearCart($userId) {
        return $this->cartModel->clearCart($userId);
    }
}
?>
