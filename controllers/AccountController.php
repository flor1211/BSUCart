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
    }
?>
