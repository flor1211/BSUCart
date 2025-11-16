<?php
    require_once __DIR__  . '/../models/KPI.php';

    class KPIController {
        private $kpiModel; 

        public function __construct() {

            $this->kpiModel = new KPI();

        }
        
        public function getPendingOrdersKPI(){

            $result = $this->kpiModel->KPIpendingOrders();

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to fetch pending orders KPI.'];
            }

            return ['success' => true, 'data' => $result];
            
        }
    }
?>
