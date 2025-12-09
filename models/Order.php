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

        public function getOrderItemsbyReference($reference){
            $stmt = $this->conn->prepare("CALL getOrderItemsbyReference(?)");
            $stmt->execute([$reference]);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;   
        }

        public function getOrderPickupDetails($reference){
            $stmt = $this->conn->prepare("CALL getOrderPickupDetails(?)");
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

        public function getPendingOrders(){
            $stmt = $this->conn->prepare("CALL getPendingOrders()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getApprovedOrders(){
            $stmt = $this->conn->prepare("CALL getApprovedOrders()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getReadytoPickUpOrders(){
            $stmt = $this->conn->prepare("CALL getReadytoPickUpOrders()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getCompletedOrders(){
            $stmt = $this->conn->prepare("CALL getCompletedOrders()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }
        public function getRejectedOrders(){
            $stmt = $this->conn->prepare("CALL getRejectedOrders()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getCancelledOrders(){
            $stmt = $this->conn->prepare("CALL getCancelledOrders()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getOrderDetails($orderID){
            $stmt = $this->conn->prepare("CALL getOrderDetails(?)");
            $stmt->execute([$orderID]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        public function getOrderStatusHistory($orderRef){
            $stmt = $this->conn->prepare("CALL getOrderStatusHistory(?)");
            $stmt->execute([$orderRef]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
        }


        // ACCEPT, CANCEL, REJECT 
        public function acceptOrder($orderID){
            $stmt = $this->conn->prepare("CALL acceptOrder(?)");
            return $stmt->execute([$orderID]);
        }

        public function rejectOrder($orderID, $reason){
            $stmt = $this->conn->prepare("CALL rejectOrder(?, ?)");
            return $stmt->execute([$orderID, $reason]);
        }

        public function cancelOrder($orderID, $reason){
            $stmt = $this->conn->prepare("CALL cancelOrder(?, ?)");
            return $stmt->execute([$orderID, $reason]);
        }

        public function cancelPaidOrder($orderID, $reason){
            $stmt = $this->conn->prepare("CALL cancelPaidOrder(?, ?)");
            return $stmt->execute([$orderID, $reason]);
        }

        // ORDER DETAISL
        public function updateOrderPickup($orderID, $date, $note){
            $stmt = $this->conn->prepare("CALL updateOrderPickup(?, ?, ?)");
            return $stmt->execute([$orderID, $date, $note]);
        }

        public function payOnsite($orderID, $amount, $user){
            $stmt = $this->conn->prepare("CALL payOnsite(?, ?, ?)");
            return $stmt->execute([$orderID, $amount, $user]);
        }

        public function claimOrder($orderID){
            $stmt = $this->conn->prepare("CALL claimOrder(?)");
            return $stmt->execute([$orderID]);
        }


    }

?>
