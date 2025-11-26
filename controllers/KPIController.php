<?php
    require_once __DIR__  . '/../models/KPI.php';

    class KPIController {
        private $kpiModel; 

        public function __construct() {

            $this->kpiModel = new KPI();

        }

        public function getAdminKPI(){
            $result = $this->kpiModel->KPIAdminTotal();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch admin total KPI.'];
            }

            return ['success' => true, 'data' => $result];
        }

        public function getMonthlySalesKPI(){

            $result = $this->kpiModel->KPImonthlySales();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch monthly sales KPI.'];
            }

            return ['success' => true, 'data' => $result];
            
        }

        public function getTopSellingProductsKPI(){

            $result = $this->kpiModel->KPItopSellingProducts();
            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch top selling products KPI.'];
            }
            return ['success' => true, 'data' => $result];

        }

        public function getSalesByCategoryKPI(){
            $result = $this->kpiModel->KPIsalesByCategory();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch sales by category KPI.'];
            }

            return ['success' => true, 'data' => $result];
            
        }

        public function getLowStockProducts(){

            $result = $this->kpiModel->KPIlowStockProducts();
            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch low stock products.'];
            }

            return ['success' => true, 'data' => $result];
            
        }

        public function getMonthlyProductSalesKPI(){

            $result = $this->kpiModel->KPIMonthlyProductSales();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch monthly product sales KPI.'];
            }

            return ['success' => true, 'data' => $result];
            
        }

        public function getPaymentModeKPI(){
            $result = $this->kpiModel->KPIPaymentModeSales();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch payment mode KPI.'];
            }

            return ['success' => true, 'data' => $result];
            
        }
        
        public function getPendingOrdersKPI(){

            $result = $this->kpiModel->KPIpendingOrders();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch pending orders KPI.'];
            }

            return ['success' => true, 'data' => $result];
            
        }

        public function getStaffDahboardKPI(){

            $result = $this->kpiModel->KPIStaffDashboard();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch staff dashboard KPI.'];
            }

            return ['success' => true, 'data' => $result];
            
        }


    }
?>
