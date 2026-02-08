<?php
require_once '../model/User.php';
require_once '../model/Product.php';
require_once '../model/Cart.php';

class AdminController {
    private $pdo;
    private $userModel;
    private $productModel;
    private $cartModel;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->ensureAdminExists();
        $this->userModel = new User();
        $this->productModel = new Product();
        $this->cartModel = new Cart();
    }

    private function ensureAdminExists() {
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute(['admin@hotmail.com']);
        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            $hashed = password_hash('123', PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->execute(['admin@hotmail.com', $hashed]);
        }
    }

    public function login($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            return true;
        }
        return false;
    }

    public function getUsersWithCarts() {
        $users = $this->userModel->getAllUsers();
        $usersWithCarts = [];
        foreach ($users as $user) {
            $cart = $this->cartModel->getCartByUserId($user['id']);
            $usersWithCarts[] = [
                'user' => $user,
                'cart' => $cart
            ];
        }
        return $usersWithCarts;
    }

    public function getAllProducts() {
        return $this->productModel->getAllProducts();
    }

    public function updateUser($id, $email) {
        return $this->userModel->updateUser($id, $email);
    }

    public function deleteUser($id) {
        return $this->userModel->deleteUser($id);
    }

    public function addProduct($name, $description, $price) {
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $imageName = basename($_FILES['image']['name']);
            $imagePath = $uploadDir . $imageName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                $image = 'uploads/' . $imageName;
            }
        }
        return $this->productModel->addProduct($name, $description, $price, $image);
    }

    public function updateProduct($id, $name, $description, $price) {
        $image = $_POST['old_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploadDir = '../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $imageName = basename($_FILES['image']['name']);
            $imagePath = $uploadDir . $imageName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                $image = 'uploads/' . $imageName;
            }
        }
        return $this->productModel->updateProduct($id, $name, $description, $price, $image);
    }

    public function deleteProduct($id) {
        return $this->productModel->deleteProduct($id);
    }
}
?>
