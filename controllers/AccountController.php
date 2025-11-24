<?php
    require_once __DIR__  . '/../models/User.php';

    class AccountController {
        private $userModel; 

        public function __construct() {

            $this->userModel = new User();

        }
        
        public function changePassword($email, $password){


            // Hash password
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);

            $result = $this->userModel->updatePassword($email, $hashedPass);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to update password.'];
            }

            return ['success' => true, 'message' => "Password updated sucessfully"];
        }


        public function activateAccount($studentID, $reason) {

            // check if exist 
            $exist = $this->userModel->findbyID($studentID);
            if (!$exist){
                return ['success' => false, 'message' => 'Account does not exist.'];
            }

            $result = $this->userModel->activateAccount($studentID, $reason);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to activate account.'];
            }

            return ['success' => true, 'message' => "Account activated sucessfully"];
        }

        public function deactivateAccount($studentID, $reason) {

            // check if exist 
            $exist = $this->userModel->findbyID($studentID);
            if (!$exist){
                return ['success' => false, 'message' => 'Account does not exist.'];
            }

            $result = $this->userModel->deactivateAccount($studentID, $reason);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to deactivate account.'];
            }

            return ['success' => true, 'message' => "Account deactivated sucessfully"];
        }

        public function updateStudentDetails($studentID, $firstname, $lastname, $mobile) {

            // check if exist 
            $exist = $this->userModel->findbyID($studentID);
            if (!$exist){
                return ['success' => false, 'message' => 'Account does not exist.'];
            }

            $result = $this->userModel->updateStudentDetails($studentID, $firstname, $lastname, $mobile);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to update student details.'];
            }

            return ['success' => true, 'message' => "Student details updated sucessfully"];
        }

        public function updateStaffDetails($staffID, $firstname, $lastname, $mobile, $email) {

            // check if exist 
            $exist = $this->userModel->findbyID($staffID);
            if (!$exist){
                return ['success' => false, 'message' => 'Account does not exist.'];
            }

            $result = $this->userModel->updateStaffDetails($staffID, $firstname, $lastname, $mobile, $email);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to update staff details.'];
            }

            return ['success' => true, 'message' => "Staff details updated sucessfully"];
        }
    }
?>
