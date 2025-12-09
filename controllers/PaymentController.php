<?php

    require_once __DIR__ . '/../services/PayMongoService.php';
    require_once __DIR__ . '/../models/Payment.php';
    require_once __DIR__ . '/../controllers/OrderController.php';

    class PaymentController {
        private $service;

        public function __construct() {
            $this->service = new PayMongoService();
            $this->paymentModel = new Payment();
            $this->orderController = new OrderController();

        }

        public function createIntent($amount, $description) {
            return $this->service->createPaymentIntent($amount, $description);
        }

        public function createCheckout($orderRef, $amount, $description, $successUrl, $cancelUrl) {
            return $this->service->createCheckout($orderRef, $amount, $description, $successUrl, $cancelUrl);
        }

        public function fetchCheckoutPaymentDetails($sessionID){
            return $this->service->fetchCheckoutSession($sessionID);
        }

        public function saveCheckoutSession($orderRef, $sessionID, $checkoutURL){
            // check if exist 
            $exist = $this->orderController->fetchOrderbyReference($orderRef);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to process order. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // save checkoutr
            $result = $this->paymentModel->saveCheckoutSession($orderID, $sessionID, $checkoutURL);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to save checkout details'];
            }

            return ['success' => true, 'message' => 'Checkout details successfully saved']; 


        }

        public function saveOnlinePayment($data){

            // check if exist 
            $exist = $this->orderController->fetchOrderbyReference($data['order_reference']);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to updated payment. Order not found'];
            }

            $orderID = $exist['data']['order_id'];
            
            try {
                $result = $this->paymentModel->saveOnlinePayment($orderID, $data, $_SESSION['user_fullname']);

                if ($result) {
                    return ['success' => true, 'message' => 'Payment updated successfully.'];
                } else {
                    return ['success' => false, 'message' => 'Failed to update payment.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }  
        }

        public function refundPayment($orderRef, $amount, $method, $referenceNo, $user){
            // check if exist 
            $exist = $this->orderController->fetchOrderbyReference($orderRef);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to process refund. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            try {
                $result = $this->paymentModel->refundPayment($orderID, $amount, $method, $referenceNo, $user);

                if ($result) {
                    return ['success' => true, 'message' => 'Refund recorded successfully.'];
                } else {
                    return ['success' => false, 'message' => 'Failed to record refund.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }  
        }


    }


