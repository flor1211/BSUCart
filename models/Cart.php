<?php
    require_once __DIR__ . '/../config/database.php';


    class Cart {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public functIon addtoCart($cartID, $productID, $quantity) {
            $stmt = $this->conn->prepare("CALL addtoCart(?, ?, ?)");
            return $stmt->execute([$cartID, $productID, $quantity]);
        }

        
        public functIon updateQuantity($cartID, $productID, $quantity) {
            $stmt = $this->conn->prepare("CALL updateItemQuantity(?, ?, ?)");
            return $stmt->execute([$cartID, $productID, $quantity]);
        }

        public functIon deleteCartItem($cartID, $productID) {
            $stmt = $this->conn->prepare("CALL deleteCartItem(?, ?)");
            return $stmt->execute([$cartID, $productID]);
        }

        public function getCartId($userID) {
            $stmt = $this->conn->prepare("CALL getCartId(?)");
            $stmt->execute([$userID]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        }

        public function getCartItem($cartID, $productID) {
            $stmt = $this->conn->prepare("CALL getCartItem(?, ?)");
            $stmt->execute([$cartID, $productID]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;
        }

        public function getCartItems($userID) {
            $stmt = $this->conn->prepare("CALL getCartItems(?)");
            $stmt->execute([$userID]);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ?: [];
        }

        public function clearCart($userID) {
            $stmt = $this->conn->prepare("CALL clearCart(?)");
            return $stmt->execute([$userID]);
        }

    }

?>