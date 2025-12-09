<?php
    require_once __DIR__ . '/../services/SMSService.php';

    class SMSController {
        private $smsService;

        public function __construct() {
            $this->smsService = new SMSService();
        }

        // Sign-up verification
        public function sendSignUpVerCode($to, $code) {
            $type = "Sign Up Verification";
            $message = "Verification Code: {$code}";
            return $this->smsService->send($to, $type, $message);
        }

        // Order confirmation
        public function sendOrderConfirmation($number, $name, $orderReference) {
            $type = "Order Confirmation";
            $message = "Hi" . ($name ? " {$name}" : "") . "!\n"
                . "Order placed successfully at BSU Cart.\n"
                . "Ref: {$orderReference} \n"
                . "We'll notify you once it's ready for pickup.\n"
                . "Thanks for shopping!\n"
                . "- BSU Cart Team";

            return $this->smsService->send($number, $type, $message);
        }

        public function orderCompleted($number, $name, $orderReference){
            $type = "Order Completed";
            $message = "Good day," . ($name ? " {$name}" : "") . "!\n"
                    . "Order completed. Order Reference: " . $orderReference . ".\n"
                    . "Thank you for shopping!";
                    
            return $this->smsService->send($number, $type, $message);
        }
    }
