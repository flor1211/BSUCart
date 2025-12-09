<?php
    require_once __DIR__ . '/../config/database.php';


    class Logs {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }


        public function createSMSLog($recipient, $type, $message, $status){
            $stmt = $this->conn->prepare("CALL createSMSLog(?, ?, ?, ?)");
            return $stmt->execute([$recipient, $type, $message, $status]);
        }

        public function getSMSLogs(){
            $stmt = $this->conn->prepare("CALL getSMSLogs()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function createEmailLog($recipient, $type, $message, $status){
            $stmt = $this->conn->prepare("CALL createEmailLog(?, ?, ?, ?)");
            return $stmt->execute([$recipient, $type, $message, $status]);
        }

        public function getEmailLogs(){
            $stmt = $this->conn->prepare("CALL getEmailLogs()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getInventoryFlow(){
            $stmt = $this->conn->prepare("CALL getInventoryFlow()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getCashFlow(){
            $stmt = $this->conn->prepare("CALL getCashFlow()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }
    }
?>