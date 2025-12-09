<?php
    require_once __DIR__ . '/../config/database.php';


    class User {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function updateProfileMobileNumber($userID, $mobile){
            $stmt = $this->conn->prepare("CALL updateMobile(?, ?)");
            return $stmt->execute([$userID, $mobile]);
        }

        public function findbyEmail($email){
            $stmt = $this->conn->prepare("CALL findbyEmail(?)");
            $stmt->execute([$email]);
            return $stmt->fetch() ?: null;
        }

        public function findbySRCODE($srcode){
            $stmt = $this->conn->prepare("CALL findbySRCODE(?)");
            $stmt->execute([$srcode]);
            return $stmt->fetch() ?: null;
        }

        public function findbyGoogleID($googleID){
            $stmt = $this->conn->prepare("CALL findbyGoogleID(?)");
            $stmt->execute([$googleID]);
            return $stmt->fetch() ?: null;
        }

        public function findbyID($googleID){
            $stmt = $this->conn->prepare("CALL findbyID(?)");
            $stmt->execute([$googleID]);
            return $stmt->fetch() ?: null;
        }

        public function findbyNumber($mobile){
            $stmt = $this->conn->prepare("CALL findbyNumber(?)");
            $stmt->execute([$mobile]);
            return $stmt->fetch() ?: null;
        }

        public function activationCheck($userID){
            $stmt = $this->conn->prepare("CALL accountActivateCheck(?)");
            $stmt->execute([$userID]);
            return $stmt->fetch() ?: null;
        }

        public function createAccount($srcode, $password, $lname, $fname, $email, $mobile){
            $stmt = $this->conn->prepare("CALL createAccount(?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$srcode, $password, $lname, $fname, $email, $mobile]);
        }

        public function createAccountGoogle($srcode, $lname, $fname, $email, $mobile, $googleID, $password){
            $stmt = $this->conn->prepare("CALL createAccountGoogle(?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$srcode, $lname, $fname, $email, $mobile, $googleID, $password]);
        }



        // Log In

        public function signIn($srcode){
            $stmt = $this->conn->prepare("CALL logIn(?)");
            $stmt->execute([$srcode]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        // Office Login
        public function signInOffice($username){
            $stmt = $this->conn->prepare("CALL logInOffice(?)");
            $stmt->execute([$username]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        public function getUserProfile($userID){
            $stmt = $this->conn->prepare("CALL getUserProfile(?)");
            $stmt->execute([$userID]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }   

        public function getStaffProfile($userID){
            $stmt = $this->conn->prepare("CALL getStaffProfile(?)");
            $stmt->execute([$userID]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }   

        public function getAdminProfile($userID){
            $stmt = $this->conn->prepare("CALL getAdminProfile(?)");
            $stmt->execute([$userID]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }   

        // Forgot Pass
        public function updatePassword($email, $password){
            $stmt = $this->conn->prepare("CALL updatePassword(?, ?)");
            return $stmt->execute([$email, $password]);
        }



        // UserController

        public function getUserStudents(){
            $stmt = $this->conn->prepare("CALL getUserStudents()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }


        // Admin
        public function activateAccount($studentID, $reason){
            $stmt = $this->conn->prepare("CALL activateAccount(?, ?)");
            return $stmt->execute([$studentID, $reason]);
        }

        public function deactivateAccount($studentID, $reason){
            $stmt = $this->conn->prepare("CALL deactivateAccount(?, ?)");
            return $stmt->execute([$studentID, $reason]);

        }

        public function updateStudentDetails($studentID, $firstname, $lastname, $mobile){
            $stmt = $this->conn->prepare("CALL updateStudentDetails(?, ?, ?, ?)");
            return $stmt->execute([$studentID, $firstname, $lastname, $mobile]);
        }

        public function updateStaffDetails($staffID, $firstname, $lastname, $mobile, $email){
            $stmt = $this->conn->prepare("CALL updateStaffDetails(?, ?, ?, ?, ?)");
            return $stmt->execute([$staffID, $firstname, $lastname, $mobile, $email]);
        }
    }

?>