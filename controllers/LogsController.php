<?php
    require_once __DIR__  . '/../models/Logs.php';

    class LogsController {
        private $logsModel; 

        public function __construct() {

            $this->logsModel = new Logs();

        }
        
        public function logSMS($recipient, $type, $message, $status){

            $result = $this->logsModel->createSMSLog($recipient, $type, $message, $status);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to log SMS.'];
            }

            return ['success' => true, 'message' => "SMS logs sucessfully"];
        }

        public function fetchSMSLogs(){
            $logs = $this->logsModel->getSMSLogs();

            if (!$logs) {
                return ['success' => false, 'message' => 'There is no logs available.'];
            }

            return ['success' => true, 'data' => $logs];
        }
        
        public function logEmail($recipient, $type, $message, $status){

            $result = $this->logsModel->createEmailLog($recipient, $type, $message, $status);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to log Email.'];
            }

            return ['success' => true, 'message' => "SMS logs sucessfully"];
        }

        public function fetchEmailLogs(){
            $logs = $this->logsModel->getEmailLogs();

            if (!$logs) {
                return ['success' => false, 'message' => 'There is no logs available.'];
            }

            return ['success' => true, 'data' => $logs];
        }

        public function fetchInventoryFlow(){
            $logs = $this->logsModel->getInventoryFlow();

            if (!$logs) {
                return ['success' => false, 'message' => 'There is no logs available.'];
            }

            return ['success' => true, 'data' => $logs];
        }

        public function fetchCashFlow(){
            $logs = $this->logsModel->getCashFlow();

            if (!$logs) {
                return ['success' => false, 'message' => 'There is no logs available.'];
            }

            return ['success' => true, 'data' => $logs];
        }
    }
?>
