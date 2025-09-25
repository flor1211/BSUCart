<?php
    require_once __DIR__ . '/../config/database.php';


    class User {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function findByEmail($email){
            $stmt = $this->conn->prepare("CALL findbyEmail(?)");
            $stmt->execute([$email]);
            return $stmt->fetch() ?: null;
        }

        public function findBySRCODE($srcode){
            $stmt = $this->conn->prepare("CALL findBySRCODE(?)");
            $stmt->execute([$srcode]);
            return $stmt->fetch() ?: null;
        }

        public function createAccount($srcode, $password, $lname, $fname, $email, $mobile){
            $stmt = $this->conn->prepare("CALL createAccount(?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$srcode, $password, $lname, $fname, $email, $mobile]);;
        }

    }

?>