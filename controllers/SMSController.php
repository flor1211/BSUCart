<?php

    require_once __DIR__ . '/../services/SMSService.php';

    class SMSController {
        private $service;

        public function __construct(){
            $this->service = new SMSService();
        }

        public function sendOTP($to) {
            $otp = random_int(100000, 999999);
            $message = "Your OTP code is $otp. DEDMA sayo.";
            return $this->service->send($to, $message);
        }

        public function sendNotif($to, $message) {
            return $this->service->send($to, $message);
        }
    }

?>