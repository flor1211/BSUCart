<?php
    require_once __DIR__ . '/../config/database.php';


    class Order {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function getUserOrders($userID){
            $stmt = $this->conn->prepare("CALL getUserOrders(?)");
            $stmt->execute([$userID]);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ?: [];
        }

        public function getUserOrderItems($userID, $orderID){
            $stmt = $this->conn->prepare("CALL getUserOrderItems(?, ?)");
            $stmt->execute([$userID, $orderID]);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ?: [];
        }

        public function getOrderbyReference($reference){
            $stmt = $this->conn->prepare("CALL getOrderbyReference(?)");
            $stmt->execute([$reference]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result;   
        }

        public function createOrder($userID, $orderInfo, $items) {
            try {
                $infoJSON = json_encode($orderInfo);
                $itemsJSON = json_encode($items);

                $stmt = $this->conn->prepare("CALL createOrder(?, ?, ?)");
                $stmt->execute([$userID, $infoJSON, $itemsJSON]);

                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                return [
                    'data' => $result
                ];

            } catch (PDOException $e) {
                return [
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        public function getAdminOrders(){
            $stmt = $this->conn->prepare("CALL getAdminOrders()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getOrderDetails($orderID){
            $stmt = $this->conn->prepare("CALL getOrderDetails(?)");
            $stmt->execute([$orderID]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }


    }

?>
