<?php
    require_once __DIR__  . '/../models/User.php';

    class UserController {
        private $userModel; 

        public function __construct() {

            $this->userModel = new User();

        }

        public function fetchUserStudents(){
            $students = $this->userModel->getUserStudents();

            if (!$students) {
                return ['success' => false, 'message' => 'There is no student user available.'];
            }

            return ['success' => true, 'data' => $students];
        }
    }
?>
