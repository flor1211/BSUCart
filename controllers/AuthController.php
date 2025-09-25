<?php
   require_once __DIR__  . '/../models/User.php';

   class AuthController {
        private $userModel;

        public function __construct()
        {
            $this->userModel = new User();
        }


        public function signUp($srcode, $password, $lname, $fname, $email, $mobile){

            // Check if email already exist
            if ($this->userModel->findByEmail($email)){
                return ['success' => false, 'message' => 'Email already registered.'];
            }

            // Hash password
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);

            // Add User

            $userId = $this->userModel->createAccount($srcode, $hashedPass, $lname, $fname, $email, $mobile);
            if ($userId) {
                return ['success' => true, 'message' => 'Successfully registered.'];
            }

            // Error
            return ['success' => false, 'message' => 'An error occured. Try again!'];

        }

        public function signIn($srcode, $password){
            $user = $this->userModel->findBySRCODE($srcode);

            if (!$user){
                return ['success' => false, 'message' => 'Account not found.'];
            }

            
            // Check password
            if (!password_verify($password, $user['user_password'])){
                return ['success' => false, 'message' => 'Invalid credentials.'];
            }

            return ['success' => true, 'user' => ['id' => $user['user_id'], 'role' => $user['role']], 'message' => 'sakses'];
            
        }

   }

?>