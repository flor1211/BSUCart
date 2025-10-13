<?php
    require_once __DIR__  . '/../models/User.php';
    require_once __DIR__ . '/../services/GoogleAuthService.php';

   class AuthController {
        private $userModel; 

        public function __construct()
        {
            $this->userModel = new User();
        }


        public function signIn($email, $password){
            $user = $this->userModel->findbyEmail($email);

            if (!$user){
                return ['success' => false, 'message' => 'Account not found. Try to Google Sign In'];
            }

            
            // Check password
            if (!password_verify($password, $user['user_password'])){
                return ['success' => false, 'message' => 'Invalid credentials.'];
            }

            return ['success' => true, 'user' => ['id' => $user['user_id'], 'role' => $user['role']], 'message' => 'sakses'];
            
        }

        public function signUp($srcode, $password, $lname, $fname, $email, $mobile){

            // Check if email already exist
            if ($this->userModel->findbyEmail($email)){
                return ['success' => false, 'message' => 'Email already registered.'];
            }

            // Check if srcode already exist
            if ($this->userModel->findbySRCODE($srcode)){
                return ['success' => false, 'message' => 'SR Code already registered.'];
            }

            // Hash password
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);

            // Add User
            try {
                $userId = $this->userModel->createAccount($srcode, $hashedPass, $lname, $fname, $email, $mobile);
                if ($userId) {
                    return ['success' => true, 'message' => 'Successfully registered.'];
                } else {
                    return ['success' => false, 'message' => 'An error occured. Try again!'];
                }

            } catch (Exception $e) {
                // Error
                return ['success' => false, 'message' => 'An error occured. ' . $e->getMessage()];
            }



        }

        public function signUpGoogle($srcode, $lname, $fname, $email, $mobile, $googleID){

            // Check if email already exist
            if ($this->userModel->findByEmail($email)){
                return ['success' => false, 'message' => 'Email already registered.'];
            }

            // Check if srcode already exist
            if ($this->userModel->findBySRCODE($srcode)){
                return ['success' => false, 'message' => 'SR Code already registered.'];
            }

            // Add User
            try {
                $userId = $this->userModel->createAccountGoogle($srcode, $lname, $fname, $email, $mobile, $googleID);
                if ($userId) {
                    return ['success' => true, 'message' => 'Successfully registered.'];
                } else {
                    return ['success' => false, 'message' => 'An error occured. Try again!'];
                }

            } catch (Exception $e) {
                // Error
                return ['success' => false, 'message' => 'An error occured. ' . $e->getMessage()];
            }

        }

        public function googleLogin(){
            $google = new GoogleAuthService();
            header("Location: " . $google->getAuthUrl());
            exit;
        }

        public function googleCallBack($code){

            try { 
                $google = new GoogleAuthService();
                $googleUser = $google->getUserData($code);

                $email = $googleUser->email;
                $firstname = $googleUser->givenName;
                $lastname = $googleUser->familyName;
                $googleId = $googleUser->id;       

                // Check if google id already exist
                $user = $this->userModel->findbyGoogleID($googleId);

                if ($user){   
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_role'] = $user['user_role'];

                    $_SESSION['message'] = "Logged In";
                    header("Location: ../../public/homepage.php");
                    exit;
                } 
                
                // Check if email already exist
                if ($this->userModel->findbyEmail($email)){
                    $_SESSION['message'] = "Email already registered." ;
                    header("Location: ../../public/failed.php");
                    exit;
                }
            
                $_SESSION['google_signUp'] = [
                    'firstname' => $firstname,
                    'lastname'  => $lastname,
                    'email'     => $email,
                    'google_id' => $googleId
                ];

                header("Location: ../../public/signup/signUpGoogle.php");

                exit;

            } catch (Exception $e) {
                // Handle OAuth errors gracefully
                $_SESSION['message'] = "Google Sign-In failed: " . $e->getMessage();
                header("Location: ../../public/failed.php");
                exit;
            }


        }

   }

?>