<?php
    require_once __DIR__ . '/../config/database.php';


    class KPI {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function KPIpendingOrders(){
            $stmt = $this->conn->prepare("CALL KPIpendingOrders()");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }
    }

?>
