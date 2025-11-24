<?php
    session_start();
    
    require_once __DIR__ . '/../../../controllers/PaymentController.php';
    require_once __DIR__ . '/../../../controllers/ProductController.php';
    require_once __DIR__ . '/../../../controllers/CartController.php';
    require_once __DIR__ . '/../../../controllers/OrderController.php';
    require_once __DIR__ . '/../../../controllers/EmailController.php';
    require_once __DIR__ . '/../../../controllers/SMSController.php';

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User not logged in']);
        exit();
    }

    if (!isset($_SESSION['checkout_session_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }

    $userID = $_SESSION['user_id'];
    $sessionID = $_SESSION['checkout_session_id'];
    unset($_SESSION['checkout_session_id']);
  
    $paymentController = new PaymentController();

    $response = $paymentController->fetchCheckoutPaymentDetails($sessionID);
    $data = $response['data']['attributes'];
    // echo "<pre>";
        $payments = $data['payments'];
        usort($payments, fn($a, $b) =>
            $b['attributes']['created_at'] <=> $a['attributes']['created_at'],
        );
        $latest = $payments[0];
        $status = $latest['attributes']['status'] . "\n";
        $sourceType = $latest['attributes']['source']['type'] ?? 'unknown';
        $paymentId = $latest['id'];
        
        $payment = $latest['attributes'];

        $paymentStatus = "";
        if ($payment['status'] == "paid"){
            $paymentStatus = "Success";
        } else {
            $paymentStatus = "Failed";
        }
        
        $data = [
            "order_reference" => $payment['metadata']['order_reference'],
            "transaction_id" => $paymentId,
            "type" => $sourceType,
            "amount" => $payment['amount'] / 100,
            "fee" => $payment['fee'] / 100,
            "net_amount" => $payment['net_amount'] / 100,
            "status" => $paymentStatus,
            "paid_at" => $payment['paid_at'],
            "raw_response" => $data,

        ];
        // print_r($payment);
    // echo json_encode([
    //     'success' => true,
    //     'data' => $data
    // ]);

    // exit();

    // Update Payment Info
    $result = $paymentController->saveOnlinePayment($data);

    if (!$result['success']){
    
        $_SESSION['message'] = $result['message'];
        $orderController = new OrderController(); 

        if ($payment['status'] == 'paid') {
            $_SESSION['message'] = "Order failed. Contact support for assistance if you have been charged.";
            $orderController->cancelPaidOrder($payment['metadata']['order_reference'], "Payment failed");
        } else {
            // Cancel Order
            $orderController->cancelOrder($payment['metadata']['order_reference'], "Payment failed");
        }


        echo json_encode([
            'success' => false, 
            'redirect' => '../../public/checkout/failedCheckout.php'
        ]);
        exit();
    }

    $_SESSION['message'] = $result['message'];

    if ($payment['status'] == 'paid') {
        // Accept Order
        $orderController = new OrderController();
        $orderController->acceptOrder($payment['metadata']['order_reference']);

    } else {
        // Cancel Order
        $orderController = new OrderController(); 
        $orderController->cancelOrder($payment['metadata']['order_reference'], "Payment failed");
        $_SESSION['message'] = "Payment failed.";
        echo json_encode([
            'success' => false,
            'redirect' => '../../public/checkout/failedCheckout.php'
        ]);
        exit();
    }
    // Update Product Stocks
    $productController = new ProductController(); 
    $update = $productController->updateProductStockCheckout($_SESSION['items']);
    unset($_SESSION['items']);

    // Clear cart or remove buy_now flag
    if (isset($_SESSION['buy_now'])) {
        unset($_SESSION['buy_now']);
    } else {
        $cartController = new CartController();
        $cartController->clearCartItems($userID);
    }
    
    
    $info = $_SESSION['orderInfo'];

    //Send Notifications
    $email = new EmailController();
    $name = $info['firstname'] . ' ' . $info['lastname'];
    $resultEmail = $email->sendOrderConfirmation($info['email'], $name, $payment['metadata']['order_reference']);
    
    // $sms = new SMSController();
    // $resultSMS = $sms->sendOrderConfirmation($info['mobile'], $name, $payment['metadata']['order_reference']);
    unset($_SESSION['orderInfo']);
    
    echo json_encode([
        'success' => true,
        'redirect' => '../../public/checkout/successCheckout.php'
    ]);

    exit();


?>
