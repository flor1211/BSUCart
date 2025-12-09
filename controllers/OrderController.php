<?php
    require_once __DIR__  . '/../models/Order.php';
    require_once __DIR__ . '/../config/helpers.php';


    class OrderController {
        private $orderModel; 
        private $sms;

        public function __construct() {

            $this->orderModel = new Order();
        }

        public function fetchUserOrders($userID){
            // fetch all orders
            $orders = $this->orderModel->getUserOrders($userID);

            if (!$orders){
                return ['success' => false, 'message' => 'There is no orders.'];
            }

            return ['success' => true, 'data' => $orders]; 
            
        }

        public function fetchUserOrderItems($userID, $orderID){
            // fetch all items
            $items = $this->orderModel->getUserOrderItems($userID, $orderID);

            if (!$items){
                return ['success' => false, 'message' => 'There is no items.'];
            }

            return ['success' => true, 'data' => $items]; 
            
        }

        public function fetchOrderbyReference($reference){
            // fetch order
            $order = $this->orderModel->getOrderbyReference($reference);

            if (!$order){
                return ['success' => false, 'message' => 'There is no order found with this reference.'];
            }

            return ['success' => true, 'data' => $order];   
        }

        public function fetchOrderItemsbyReference($reference){
            // fetch order items
            $order = $this->orderModel->getOrderItemsbyReference($reference);

            if (!$order){
                return ['success' => false, 'message' => 'There is no order found with this reference.'];
            }

            return ['success' => true, 'data' => $order];   
        }

        
        public function fetchOrderPickupDetails($reference){
            // fetch order pickup details
            $details = $this->orderModel->getOrderPickupDetails($reference);

            if (!$details){
                return ['success' => false, 'message' => 'There is no pickup details found with this reference.'];
            }

            return ['success' => true, 'data' => $details];   
        }

        public function addOrder($userID, $info, $cartItems) {

            if (empty($info) || empty($cartItems)) {
                return ['success' => false, 'message' => 'Info and items are required.'];
            }

            $items = [];
            
            if (isset($cartItems['data']) && is_array($cartItems['data'])) {
                foreach ($cartItems['data'] as $item) {
                    $items[] = [
                        'product_id' => $item['product_id'],
                        'variation_id' => $item['variation_id'],
                        'price'      => $item['variation_price'],
                        'quantity'   => $item['quantity']
                    ];
                }
            } else {
                return ['success' => false, 'message' => 'No items in cart.'];
            }

            try {
                $result = $this->orderModel->createOrder($userID, $info, $items);

                if ($result['data']){
                    return ['success' => true, 'message' => 'Order placed successfully.', 'data' => $result['data']];
                } else {
                    return ['success' => false, 'message' => 'Failed to place order. Try again' . $result['error']];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
        }

        
        // Admin
        public function fetchAdminOrders(){
            $orders = $this->orderModel->getAdminOrders();

            if (!$orders) {
                return ['success' => false, 'message' => 'There is no orders available.'];
            }

            return ['success' => true, 'data' => $orders];
        }

        public function fetchPendingOrders(){
            $orders = $this->orderModel->getPendingOrders();

            if (!$orders) {
                return ['success' => false, 'message' => 'There is no pending orders available.'];
            }

            return ['success' => true, 'data' => $orders];
        }


        public function fetchApprovedOrders(){
            $orders = $this->orderModel->getApprovedOrders();

            if (!$orders) {
                return ['success' => false, 'message' => 'There is no ready to pick up orders available.'];
            }

            return ['success' => true, 'data' => $orders];
        }

        public function fetchReadytoPickUpOrders(){
            $orders = $this->orderModel->getReadytoPickUpOrders();

            if (!$orders) {
                return ['success' => false, 'message' => 'There is no ready to pick up orders available.'];
            }

            return ['success' => true, 'data' => $orders];
        }

        public function fetchCompletedOrders(){
            $orders = $this->orderModel->getCompletedOrders();

            if (!$orders) {
                return ['success' => false, 'message' => 'There is no completed orders available.'];
            }

            return ['success' => true, 'data' => $orders];
        }

        public function fetchRejectedOrders(){
            $orders = $this->orderModel->getRejectedOrders();

            if (!$orders) {
                return ['success' => false, 'message' => 'There is no rejected orders available.'];
            }

            return ['success' => true, 'data' => $orders];
        }

        public function fetchCancelledOrders(){
            $orders = $this->orderModel->getCancelledOrders();

            if (!$orders) {
                return ['success' => false, 'message' => 'There is no cancelled orders available.'];
            }

            return ['success' => true, 'data' => $orders];
        }


        
        public function fetchOrderStatusHistory($reference){
            // fetch order detauls
            $order = $this->orderModel->getOrderStatusHistory($reference);

            if (!$order){
                return ['success' => false, 'message' => 'No history found.'];
            }

            return ['success' => true, 'data' => $order]; 
             
        }


        // Staff

        public function fetchOrderDetails($orderID){
            // fetch order detauls
            $order = $this->orderModel->getOrderDetails($orderID);

            if (!$order){
                return ['success' => false, 'message' => 'No order found.'];
            }

            return ['success' => true, 'data' => $order]; 
             
        }
    

        public function acceptOrder($reference){

            // check if exist 
            $exist = $this->fetchOrderbyReference($reference);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to accept order. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // reject order
            $result = $this->orderModel->acceptOrder($orderID);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to accept order'];
            }

            return ['success' => true, 'message' => 'Order successfully accepted']; 
             
        }

        public function rejectOrder($reference, $reason){

            // check if exist 
            $exist = $this->fetchOrderbyReference($reference);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to reject order. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // reject order
            $result = $this->orderModel->rejectOrder($orderID, $reason);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to reject order'];
            }

            return ['success' => true, 'message' => 'Order successfully rejected']; 
             
        }

        public function cancelOrder($reference, $reason){

            // check if exist 
            $exist = $this->fetchOrderbyReference($reference);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to cancel order. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // cancelOrder
            $result = $this->orderModel->cancelOrder($orderID, $reason);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to cancel order'];
            }

            return ['success' => true, 'message' => 'Order successfully cancelled']; 
             
        }

        public function cancelPaidOrder($reference, $reason){

            // check if exist 
            $exist = $this->fetchOrderbyReference($reference);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to cancel order. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // cancelOrder
            $result = $this->orderModel->cancelPaidOrder($orderID, $reason);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to cancel order'];
            }

            return ['success' => true, 'message' => 'Order successfully cancelled']; 
             
        }

        public function updateOrderPickup($reference, $date, $note){
            // check if exist 
            $exist = $this->fetchOrderbyReference($reference);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to update pickup details. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // update order details
            $result = $this->orderModel->updateOrderPickup($orderID, $date, $note);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to update pickup details'];
            }

            return ['success' => true, 'message' => 'Pickup details successfully updated']; 
             
        }

        public function payOnsite($reference, $amount, $user){
            // check if exist 
            $exist = $this->fetchOrderbyReference($reference);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to process onsite payment. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // update payment details
            $result = $this->orderModel->payOnsite($orderID, $amount, $user);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to process onsite payment details'];
            }

            return ['success' => true, 'message' => 'Onsite payment details successfully processed']; 
             
        }

        public function claimOrder($reference){

            // check if exist 
            $exist = $this->fetchOrderbyReference($reference);
            if (!$exist['success']){
                return ['success' => false, 'message' => 'Failed to confirm claiming order. Order not found'];
            }

            $orderID = $exist['data']['order_id'];

            // reject order
            $result = $this->orderModel->claimOrder($orderID);

            if (!$result){
                return ['success' => false, 'message' => 'Failed to update order status'];
            }

            return ['success' => true, 'message' => 'Order status successfully updated']; 
             
        }



    }
?>