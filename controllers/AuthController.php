<?php
    require_once __DIR__  . '/../models/User.php';
    require_once __DIR__ . '/../config/helpers.php';
    // require_once __DIR__ . '/../services/GoogleAuthService.php';
    require_once __DIR__ . '/../services/GoogleSignInService.php';
    require_once __DIR__ . '/../services/GoogleSignUpService.php';
    require_once __DIR__ . '/../controllers/UserController.php';

   class AuthController {
        private $userModel; 

        public function __construct()
        {
            $this->userModel = new User();
        }


        public function findUserbyEmail($email){
            $user = $this->userModel->findbyEmail($email);

            if (!$user){
                return ['success' => false, 'message' => 'Email not found. Try again'];
            }

            return ['success' => true, 'message' => "Email is registered"];
        }

        // Student
        public function signIn($srcode, $password){
            // Check if Google Sign In
            $user = $this->userModel->signIn($srcode);

            if (!$user){
                return ['success' => false, 'message' => 'Account not found. Try to create an account'];
            }

            // Check password
            if (!password_verify($password, $user['user_password'])){
                return ['success' => false, 'message' => 'Invalid credentials.'];
            }
            
            // Check if activated
            $activated = $this->userModel->activationCheck($user['user_id']);
            
            if (!$activated){
                return ['success' => false, 'message' => 'This account is currently deactivated. Contact support@bsucart.com for assistance.'];
            }

            return ['success' => true, 'user' => ['id' => $user['user_id'], 'role' => $user['user_role']], 'message' => 'Success'];
            
        }

        // Office
        public function signInOffice($username, $password){
            
            // Check if Google Sign In
            $user = $this->userModel->signInOffice($username);

            if (!$user){
                return ['success' => false, 'message' => 'Account not found'];
            }


            // Check password
            if (!password_verify($password, $user['user_password'])){
                return ['success' => false, 'message' => 'Invalid credentials.'];
            }

            // Check if activated
            $activated = $this->userModel->activationCheck($user['user_id']);
            
            if (!$activated){
                return ['success' => false, 'message' => 'This account is currently deactivated. Contact support@bsucart.com for assistance.'];
            }

            return ['success' => true, 'user' => ['id' => $user['user_id'], 'role' => $user['user_role'], 'email' => $user['user_email']],  'message' => 'Success'];
            
        }

        public function signUp($srcode, $password, $lname, $fname, $email, $mobile){

            // Check if email already exist
            if ($this->userModel->findbyEmail($email)){
                return ['success' => false, 'message' => 'Email already registered.'];
            }

            // Check if number already exist
            if ($this->userModel->findbyNumber($mobile)){
                return ['success' => false, 'message' => 'Mobile already used.'];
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

        public function signUpGoogle($srcode, $lname, $fname, $email, $mobile, $googleID, $password){

            // Check if email already exist
            if ($this->userModel->findbyEmail($email)){
                return ['success' => false, 'message' => 'This email is already registered. Please log in instead.'];
            }

            // Check if number already exist
            if ($this->userModel->findbyNumber($email)){
                return ['success' => false, 'message' => 'This email is already registered. Please log in instead.'];
            }

            // Check if srcode already exist
            if ($this->userModel->findbySRCODE($srcode)){
                return ['success' => false, 'message' => 'SR Code already registered.'];
            }

            // Hash password
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);

            // Add User
            try {
                $userId = $this->userModel->createAccountGoogle($srcode, $lname, $fname, $email, $mobile, $googleID, $hashedPass);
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

        /*
            Google Sign In
        */
        public function googleSignIn() {

            $google = new GoogleSignInService();
            header("Location: " . $google->getAuthUrl());
            exit;
        }

        public function googleSignInCallBack($code){
            $google = new GoogleSignInService();
            
            try { 
                $googleUser = $google->getUserData($code);

                $email = $googleUser->email;
                $googleId = $googleUser->id;     

                // Check by GoogleID
                $user = $this->userModel->findbyGoogleID($googleId);
                if ($user) {   

                    // Check if activated
                    $activated = $this->userModel->activationCheck($user['user_id']);
                    
                    if (!$activated){
                        sweetAlert("error", "This account is currently deactivated. Contact support@bsucart.com for assistance.");
                        header("Location: '/bsucart/public/signIn.php");
                    }

                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_role'] = $user['user_role'];
                    $_SESSION['message'] = "Logged In";

                    if ($user['user_role'] === "student"){

                        $getProfile = new UserController();
                        $profile = $getProfile->fetchUserProfile($user['user_id']);

                        // echo "<pre>";
                        // print_r($profile);
                        // echo "</pre>";
                        // exit;

                        $_SESSION['loggedIn'] = true;
                        $_SESSION['user_fullname'] = $profile['data']['profile_firstname'] . " " . $profile['data']['profile_lastname'];

                        header("Location: ../../public/homepage.php");
                        exit;
                    } else if ($user['user_role'] === "staff"){

                        header("Location: ../../public/staff/dashboard.php");
                        exit;
                    } else if ($user['user_role'] === "admin"){

                        header("Location: ../../public/admin/dashboard.php");
                        exit;
                    } else {
                        session_destroy();
                        session_start();
                        notyfAlert("error", "An error occured. Try again!");
                        header("Location: ../../public/signIn.php");
                        exit;
                    }
                } 


                // Check by Email
                // $byEmail = $this->userModel->findbyEmail($email);
                // if ($byEmail) {
                //     $_SESSION['user_id'] = $user['user_id'];
                //     $_SESSION['user_role'] = $user['user_role'];
                //     $_SESSION['message'] = "Logged In";
                //     header("Location: ../../public/homepage.php");
                //     exit;
                // }

                notyfAlert("error", "Account Not Registered. Try to Sign Up");
                header("Location: ../../public/signIn.php");
                exit;

            } catch (Exception $e) {
                // Handle OAuth errors gracefully
                sweetAlert("warning", "Google Sign-In failed: " . $e->getMessage());
                header("Location: ../../public/signIn.php");
                exit;
            }
        }


        /*
            Google Sign Up
        */
        public function googleSignUp() {

            $google = new GoogleSignUpService();
            header("Location: " . $google->getAuthUrl());
            exit;
        }

        public function googleSignUpCallback($code){
            $google = new GoogleSignUpService();

            try {
                $googleUser = $google->getUserData($code);

                $email = $googleUser->email;
                $firstname = $googleUser->givenName;
                $lastname = $googleUser->familyName;
                $googleId = $googleUser->id;

                $byGoogleId = $this->userModel->findbyGoogleID($googleID);

                if ($byGoogleId) {
                    sweetAlert("error", "This email is already linked to a Google account. Please sign in with Google ton continue");
                    header("Location: ../../public/signUp.php");
                    exit;
                }

                $byEmail = $this->userModel->findbyEmail($email);

                if ($byEmail) {
                    sweetAlert("error", "This email is already registered. Please log in instead or use Google Sign-In.");
                    header("Location: ../../public/signUp.php");
                    exit;
                }

                // Store Google info temporarily for signup
                $_SESSION['google_signUp'] = [
                    'firstname' => $firstname,
                    'lastname'  => $lastname,
                    'email'     => $email,
                    'google_id' => $googleId
                ];


                if (strpos($email, "@g.batstate-u.edu.ph") === false) {
                    sweetAlert("error", "Invalid email address. Use BatStateU GSuite account only.");
                    unset($_SESSION['google_signUp']);
                    header("Location: /bsucart/public/signIn.php");
                    exit;

                };
            
                notyfAlert("success", "Success! Enter your other information to complete the registration."); 
                header("Location: ../../public/signUp.php");
                exit;

            } catch (Exeption $e) {
                sweetAlert("error", "Google Sign-Up failed: " . $e->getMessage());
                header("Location: ../../public/signIn.php");
                exit;
            }
        }


   }

?>