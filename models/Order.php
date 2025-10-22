<?php
    require_once __DIR__ . '/../config/database.php';


    class Order {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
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


    }

?>
