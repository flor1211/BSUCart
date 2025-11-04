<?php
    require_once __DIR__ . '/../services/EmailService.php';

    class EmailController {
        private $emailService;

        public function __construct() {
            $this->emailService = new EmailService();
        }

        // Account verification
        public function sendAccountEmailVerification($to, $code) {
            $subject = "Account Email Verification - BatStateU Cart";
            $body = "Verification Code: {$code}";
            return $this->emailService->send($to, $subject, $body);
        }

        // Change password verification
        public function sendChangePassVerification($to, $code) {
            $subject = "Change Password Verification - BatStateU Cart";
            $body = "Verification Code: {$code}";
            return $this->emailService->send($to, $subject, $body);
        }

        // Password updated notification
        public function sendPasswordChangedNotif($to) {
            $subject = "Password Updated - BatStateU Cart";
            $body = "Your password has been updated successfully.";
            return $this->emailService->send($to, $subject, $body);
        }

        // Order Checkout Verification
        public function sendOrderCheckoutVerification($to, $code){
            $subject = "Checkout Verification - BatStateU Cart";
            $body = "You are about to checkout an item/s. Verification Code: {$code}.";
            return $this->emailService->send($to, $subject, $body);  
        }

        // Order confirmation
        public function sendOrderConfirmation($to, $name, $orderReference) {
            $subject = "Order Confirmation - BatStateU Cart";
            $body = "Hello" . ($name ? " {$name}" : "") . ",<br><br>"
                . "Your order has been successfully placed with BSU Cart.<br><br>"
                . "<strong>Order Reference:</strong> {$orderReference}<br><br>"
                . "We’ll notify you once it’s ready for pickup.<br><br>"
                . "Thank you for shopping with us!<br><br>"
                . "— The BSU Cart Team";
            return $this->emailService->send($to, $subject, $body);
        }
    }
