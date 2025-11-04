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
            $message = "Hello" . ($name ? " {$name}" : "") . "!\n\n"
                . "Your order has been successfully placed with BSU Cart.\n\n"
                . "Order Reference: {$orderReference}\n\n"
                . "We’ll notify you once it’s ready for pickup.\n\n"
                . "Thank you for shopping with us!\n\n"
                . "— The BSU Cart Team \n\n";

            return $this->smsService->send($number, $type, $message);
        }
    }
