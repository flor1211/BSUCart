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


    }

?>
