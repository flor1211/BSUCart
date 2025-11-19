<?php
    require_once __DIR__  . '/../models/Transaction.php';
    require_once __DIR__ . '/../config/helpers.php';

    class TransactionController {
        private $transactionModel; 

        public function __construct() {

            $this->transactionModel = new Transaction();
        }


        // Admin
        public function fetchAdminOnlineTransactions(){
            $results = $this->transactionModel->getAdminOnlineTransactions();

            if (!$results) {
                return ['success' => false, 'message' => 'There is no online transactions available.'];
            }

            return ['success' => true, 'data' => $results];
        }

        public function fetchAdminOnsiteTransactions(){
            $results = $this->transactionModel->getAdminOnsiteTransactions();

            if (!$results) {
                return ['success' => false, 'message' => 'There is no onsite transactions available.'];
            }

            return ['success' => true, 'data' => $results];
        }
    }
?>