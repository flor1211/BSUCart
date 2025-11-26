<?php
    require_once __DIR__ . '/../config/database.php';


    class UserLogs {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function getUserActivityLogs($userID){
            $stmt = $this->conn->prepare("CALL getUserActivityLogs(?)");
            $stmt->execute([$userID]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }


        public function createLoginLog($userID, $description){
            $stmt = $this->conn->prepare("CALL createLoginLog(?, ?)");
            return $stmt->execute([$userID, $description]);
        }

        public function createLogoutLog($userID, $description){
            $stmt = $this->conn->prepare("CALL createLogoutLog(?, ?)");
            return $stmt->execute([$userID, $description]);
        }

    }
?>