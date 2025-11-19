<?php
    require_once __DIR__  . '/../models/Staff.php';

    class StaffController {
        private $staffModel; 

        public function __construct() {

            $this->staffModel = new Staff();

        }

        public function addStaff($data){

            // Add Staff

            // $name = trim($name);
            // $name = trim($name);
            // $name = trim($name);
            // $name = trim($name);
            // if(empty($name) || empy){
            //     return ['success' => false, 'message' => 'Invalid input'];
            // }

            // Check duplicate
            // $notExist = $this->staffModel->findCategory($name);
            // if(!$notExist){
            //     return ['success' => false, 'message' => 'Staff already exists'];
            // }

            $lname = $data["staffLastName"];
            $fname = $data["staffFirstName"];
            $email = $data["staffEmail"];
            $mobile = $data["staffMobile"];

            $fullname = $fname . " " . $lname;
            $username = "staff_" . trim(strtolower($lname));
            $password = "RGO_" . $lname[0] . $fname[0] . random_int(10000, 99999);
            // echo $username;
            // echo $password;
            // exit();

            // Hash password
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);

            try {
                $result = $this->staffModel->createStaff($lname, $fname, $email, $mobile, $username, $hashedPass);
                if ($result) {
                    return ['success' => true, 'message' => 'Successfully added.', 'data' => ['username' => $username, 'password' => $password, 'fullname' => $fullname, 'email' => $email]];
                } else {
                    return ['success' => false, 'message' => 'An error occured. Try again!'];
                }

            } catch (Exception $e) {
                // Error
                return ['success' => false, 'message' => 'An error occured. ' . $e->getMessage()];
            }

        }

        public function fetchUserStaff(){
            $students = $this->staffModel->getUserStaff();

            if (!$students) {
                return ['success' => false, 'message' => 'There is no staff user available.'];
            }

            return ['success' => true, 'data' => $students];
        }

    }
?>
