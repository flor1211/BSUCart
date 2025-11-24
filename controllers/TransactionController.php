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
                return ['success' => false, 'message' => 'There is no online transactions available.', 'data' => []];
            }

            return ['success' => true, 'data' => $results];
        }

        public function fetchAdminOnsiteTransactions(){
            $results = $this->transactionModel->getAdminOnsiteTransactions();

            if (!$results) {
                return ['success' => false, 'message' => 'There is no onsite transactions available.', 'data' => []];
            }

            return ['success' => true, 'data' => $results];
        }

        public function fetchOnlineTransactionDetails($transactionRef){
            $results = $this->transactionModel->getOnlineTransactionbyReference($transactionRef);

            if (!$results) {
                return ['success' => false, 'message' => 'Transaction details not found.', 'data' => []];
            }

            return ['success' => true, 'data' => $results];
        }

        public function fetchRefundDetails($orderRef){
            $results = $this->transactionModel->getRefundByOrderReference($orderRef);

            if (!$results) {
                return ['success' => false, 'message' => 'Refund details not found.', 'data' => []];
            }

            return ['success' => true, 'data' => $results];
        }
    }
?>