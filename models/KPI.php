<?php
    require_once __DIR__ . '/../config/database.php';


    class KPI {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function KPIAdminTotal(){
            $stmt = $this->conn->prepare("CALL KPIAdminDashboard()");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function KPImonthlySales(){
            $stmt = $this->conn->prepare("CALL KPImonthlySales()");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function KPItopSellingProducts(){
            $stmt = $this->conn->prepare("CALL KPITopSellingProducts()");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function KPIsalesByCategory(){
            $stmt = $this->conn->prepare("CALL KPISalesbyCategory()");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function KPIlowStockProducts(){
            $stmt = $this->conn->prepare("CALL KPILowStockProducts()");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        public function KPIMonthlyProductSales(){
            $stmt = $this->conn->prepare("CALL KPIMonthlyProductSales()");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function KPIPaymentModeSales(){
            $stmt = $this->conn->prepare("CALL KPIModeofPaymentSales()");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function KPIpendingOrders(){
            $stmt = $this->conn->prepare("CALL KPIpendingOrders()");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        public function KPIStaffDashboard(){
            $stmt = $this->conn->prepare("CALL KPIStaffDashboard()");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null; 
        }
    }

?>
