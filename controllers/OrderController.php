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


        // Staff

        public function fetchOrderDetails($orderID){
            // fetch order detauls
            $order = $this->orderModel->getOrderDetails($orderID);

            if (!$order){
                return ['success' => false, 'message' => 'No order found.'];
            }

            return ['success' => true, 'data' => $order]; 
             
        }
    }
?>