<?php
    require_once __DIR__  . '/../models/User.php';

    class UserController {
        private $userModel; 

        public function __construct() {

            $this->userModel = new User();

        }

        public function findNumber($mobile){
            $exist = $this->userModel->findbyNumber($mobile);

            if ($exist) {
                return ['success' => false, 'message' => 'Mobile number already used. Try another number.'];
            }

            return ['success' => true];
        }

        
        public function findSRCODE($srcode){
            $exist = $this->userModel->findbySRCODE($srcode);

            if ($exist) {
                return ['success' => false, 'message' => 'SRCode already registered.'];
            }

            return ['success' => true];
        }

        public function updateProfileMobileNumber($userID, $number){
            $profile = $this->userModel->updateProfileMobileNumber($userID, $number);

            if (!$profile) {
                return ['success' => false, 'message' => 'Failed to update mobile number.'];
            }

            return ['success' => true, 'message' => 'Mobile number updated successfully.'];
        }
        
        public function fetchUserProfile($userID){
            $profile = $this->userModel->getUserProfile($userID);

            if (!$profile) {
                return ['success' => false, 'message' => 'User profile not found.'];
            }

            return ['success' => true, 'data' => $profile];
        }

        public function fetchStaffProfile($userID){
            $profile = $this->userModel->getStaffProfile($userID);

            if (!$profile) {
                return ['success' => false, 'message' => 'User profile not found.'];
            }

            return ['success' => true, 'data' => $profile];
        }

        public function fetchAdminProfile($userID){
            $profile = $this->userModel->getAdminProfile($userID);

            if (!$profile) {
                return ['success' => false, 'message' => 'User profile not found.'];
            }

            return ['success' => true, 'data' => $profile];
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
