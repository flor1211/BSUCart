<?php
    require_once __DIR__  . '/../models/UserLogs.php';

    class UserActivityLogs {
        private $logsModel; 

        public function __construct() {

            $this->logsModel = new UserLogs();

        }
        
        public function fetchUserActivityLogs($userID){
            $result = $this->logsModel->getUserActivityLogs($userID);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to fetch user activity.'];
            }

            return ['success' => true, 'data' => $result];
        }

        public function logLogIn($userID, $description){

            $result = $this->logsModel->createLoginLog($userID, $description);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to record activity.'];
            }

            return ['success' => true, 'message' => "Record logged successfully"];
        }

        public function logLogOut($userID, $description){

            $result = $this->logsModel->createLogoutLog($userID, $description);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to record activity.'];
            }

            return ['success' => true, 'message' => "Record logged successfully"];
        }
    }
?>
