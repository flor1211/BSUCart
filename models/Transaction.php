<?php
    require_once __DIR__ . '/../config/database.php';


    class Transaction {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function getAdminOnsiteTransactions(){
            $stmt = $this->conn->prepare("CALL getAdminOnsiteTransactions()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getAdminOnlineTransactions(){
            $stmt = $this->conn->prepare("CALL getAdminOnlineTransactions()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getOnlineTransactionbyReference($transactionRef){
            $stmt = $this->conn->prepare("CALL getOnlineTransactionbyReference(:transactionRef)");
            $stmt->bindParam(':transactionRef', $transactionRef);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getRefundByOrderReference($orderRef){
            $stmt = $this->conn->prepare("CALL getRefundByOrderReference(:orderRef)");
            $stmt->bindParam(':orderRef', $orderRef);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

    }

?>
