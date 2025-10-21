<?php
    require_once __DIR__ . '/../config/database.php';


    class Staff {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        // public function findbyEmail($email){
        //     $stmt = $this->conn->prepare("CALL findbyEmail(?)");
        //     $stmt->execute([$email]);
        //     return $stmt->fetch() ?: null;
        // }

        public function getUserStaff(){
            $stmt = $this->conn->prepare("CALL getUserStaffs()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function createStaff($lname, $fname, $email,  $mobile, $username, $password){
            $stmt = $this->conn->prepare("CALL createStaff(?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$lname, $fname, $email, $mobile, $username, $password]);
        }


    }
?>