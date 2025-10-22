<?php
    require_once __DIR__  . '/../models/Order.php';
    require_once __DIR__ . '/../config/helpers.php';

    class OrderController {
        private $orderModel; 

        public function __construct() {

            $this->orderModel = new Order();

        }

        public function addOrder($userID, $info, $cartItems) {

            if (empty($info) || empty($cartItems)) {
                return ['success' => false, 'message' => 'Info and items are required.'];
            }

            $items = [];
            
            if (isset($cartItems['data']) && is_array($cartItems['data'])) {
                foreach ($cartItems['data'] as $item) {
                    $items[] = [
                        'item_id'    => $item['items_id'],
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
                    return ['success' => false, 'message' => 'Failed to place order.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
        }

        

    }
?>
