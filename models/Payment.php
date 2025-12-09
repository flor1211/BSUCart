<?php
    require_once __DIR__ . '/../config/database.php';


    class Payment {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function saveCheckoutSession($orderID, $session, $url){
            $stmt = $this->conn->prepare("CALL saveCheckoutSession(?, ?, ?)");
            return $stmt->execute([$orderID, $session, $url]);
        }

        public function saveOnlinePayment($orderID, $payment, $user) {
            try {
                // Encode the entire payment array as JSON
                $paymentJSON = json_encode($payment);

                $stmt = $this->conn->prepare("CALL saveOnlinePayment(:orderID, :paymentJSON, :user)");
                $stmt->bindParam(':orderID', $orderID, PDO::PARAM_INT);
                $stmt->bindParam(':paymentJSON', $paymentJSON, PDO::PARAM_STR);
                $stmt->bindParam(':user', $user, PDO::PARAM_STR);
                $stmt->execute();
                $stmt->closeCursor();

                return true;
            } catch (Exception $e) {
                error_log($e->getMessage());
                return false;
            }
        }

        public function refundPayment($orderID, $amount, $method, $referenceNo, $user) {
            try {
                $stmt = $this->conn->prepare("CALL refundPayment(:orderID, :amount, :method, :referenceNo, :user)");
                $stmt->bindParam(':orderID', $orderID, PDO::PARAM_INT);
                $stmt->bindParam(':amount', $amount);
                $stmt->bindParam(':method', $method, PDO::PARAM_STR);
                $stmt->bindParam(':referenceNo', $referenceNo, PDO::PARAM_STR);
                $stmt->bindParam(':user', $user, PDO::PARAM_STR);

                $stmt->execute();
                $stmt->closeCursor();

                return ['success' => true, 'message' => 'Refund recorded successfully.'];
            } catch (Exception $e) {
                error_log($e->getMessage());
                return ['success' => false, 'message' => 'Failed to record refund.'];
            }
        }


    }

?>
