<?php

    session_start();

    require_once '../../controllers/OrderController.php';
    require_once '../../controllers/CartController.php';
    require_once '../../controllers/ProductController.php';
    require_once '../../controllers/SMSController.php';
    require_once '../../controllers/EmailController.php';

    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User not logged in']);
        exit();
    }

    $userID = $_SESSION['user_id'];
    $info = $_SESSION['orderInfo'] ?? null;

    if (!$info) {
        echo json_encode(['success' => false, 'message' => 'Missing order info']);
        exit();
    }

    unset($_SESSION['orderInfo']);

    if (isset($_SESSION['buy_now'])) {
        $productController = new ProductController();
        $variation = $productController->fetchProductVariationInfobyId($_SESSION['buy_now']['variation_id']);
        
        // Check stock 
        if ($variation['data']['variation_stock'] < $_SESSION['buy_now']['quantity']){
            unset($_SESSION['buy_now']);

            $_SESSION['message'] = "Not enough stock for {$variation['data']['product_name']}.";

            echo json_encode([
            'success' => false,
            'redirect' => '../../public/checkout/failedCheckout.php'
            ]);
            exit();
        
        }

        $items['data'] = [
            [
                'product_id' => $variation['data']['product_id'],
                'variation_id' => $variation['data']['variation_id'],
                'variation_price' => $variation['data']['variation_price'],
                'variation_stock' => $variation['data']['variation_stock'],
                'quantity' => $_SESSION['buy_now']['quantity']
            ]
        ];

    } else {
        $cartController = new CartController();
        $items = $cartController->fetchCartItems($userID);

        // Check stock
        if (!empty($items['data']) && is_array($items['data'])) {
            foreach ($items['data'] as $item) {
                if ($item['quantity'] > $item['variation_stock']) {
                    $_SESSION['message'] = "Not enough stock for {$item['product_name']}.";
                    echo json_encode([
                        'success' => false,
                        'redirect' => '../../public/checkout/failedCheckout.php'
                    ]);
                    exit();
                }
            }
        }

    }

    $controller = new OrderController();
    $response = $controller->addOrder($userID, $info, $items);

    $_SESSION['message'] = $response['message'];

    if (!$response['success']) {
        
        echo json_encode([
            'success' => false,
            'data' => $response ?? null,
            'redirect' => '../../public/checkout/failedCheckout.php'
        ]);
        
        exit();
    }

    $_SESSION['order_reference'] = $response['data']['order_reference'] ?? null;

    // Update Product Stocks
    $productController = new ProductController(); 
    $update = $productController->updateProductStockCheckout($items);

    // Clear cart or remove buy_now flag
    if (isset($_SESSION['buy_now'])) {
        unset($_SESSION['buy_now']);
    } else {
        $cartController->clearCartItems($userID);
    }

    // Send Notifications
    // $email = new EmailController();
    // $name = $info['firstname'] . ' ' . $info['lastname'];
    // $email->sendOrderConfirmation($info['email'], $name, $response['data']['order_reference']);

    // $sms = new SMSController();
    // $sms->sendOrderConfirmation($info['mobile'], $name, $response['data']['order_reference']);

    echo json_encode([
        'success' => true,
        'redirect' => '../../public/checkout/successCheckout.php'
    ]);

    exit();

?>
