<?php
    require_once __DIR__  . '/../models/Cart.php';
    require_once __DIR__ . '/../config/helpers.php';

    class CartController {
        private $cartModel; 

        public function __construct() {

            $this->cartModel = new Cart();

        }

        public function addProductToCart($userID, $productID, $quantity){

            $cart = $this->cartModel->getCartId($userID);

            if (!$cart) {
                return ['success' => false, 'message' => 'Cart not found for user.'];
            }

            $cartID = $cart['cart_id'];

            // Check if item is existing
            $exist = $this->cartModel->getCartItem($cartID, $productID);

            if ($exist) {
                $newQuantity = $quantity + $exist['quantity'];
                $result = $this->cartModel->updateQuantity($cartID, $exist['items_id'], $newQuantity);
            } else if (!$exist){
                $result = $this->cartModel->addtoCart($cartID, $productID, $quantity);
            }

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to add product to cart.'];
            }

            return ['success' => true, 'message' => 'Product added to cart successfully.'];
        }

        
        public function updateQuantity($userID, $productID, $quantity){

            $cart = $this->cartModel->getCartId($userID);

            if (!$cart) {
                return ['success' => false, 'message' => 'Cart not found for user.'];
            }

            $cartID = $cart['cart_id'];



            $result = $this->cartModel->updateQuantity($cartID, $productID, $quantity);
            
            if (!$result) {
                return ['success' => false, 'message' => 'Failed to update quantity.'];
            }

            return ['success' => true, 'message' => 'Product quantity updated successfully.'];
        }

        public function deleteItem($userID, $productID){

            $cart = $this->cartModel->getCartId($userID);

            if (!$cart) {
                return ['success' => false, 'message' => 'Cart not found for user.'];
            }

            $cartID = $cart['cart_id'];

            $result = $this->cartModel->deleteCartItem($cartID, $productID);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to delete item.'];
            }

            return ['success' => true, 'message' => 'Item deleted successfully.'];
        }



        public function fetchCartItems($userID){
            // fetch all categories
            $items = $this->cartModel->getCartItems($userID);

            if (!$items){
                return ['success' => false, 'message' => 'There is no items in cart.'];
            }

            return ['success' => true, 'data' => $items]; 
            
        }

        public function clearCartItems($userID){

            $cart = $this->cartModel->getCartId($userID);

            if (!$cart) {
                return ['success' => false, 'message' => 'Cart not found for user.'];
            }

            $cartID = $cart['cart_id'];

            $result = $this->cartModel->clearCart($cartID);

            if (!$result) {
                return ['success' => false, 'message' => 'Failed to clear cart.'];
            }

            return ['success' => true, 'message' => 'Cart cleared successfully.'];
        }

    }
?>
