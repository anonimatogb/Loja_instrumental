<?php
require_once '../model/Order.php';

class OrderController {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

    public function createOrder($user_id, $cart_items, $total) {
        return $this->orderModel->createOrder($user_id, $cart_items, $total);
    }

    public function getOrderById($order_id) {
        return $this->orderModel->getOrderById($order_id);
    }

    public function getOrderItems($order_id) {
        return $this->orderModel->getOrderItems($order_id);
    }
}
?>
