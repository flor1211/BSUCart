<?php
    session_start();

    require_once __DIR__ . '/../../../controllers/PaymentController.php';

    $controller = new PaymentController();
    

    $orderRef = $_SESSION['order_reference'];
    $amount = $_SESSION['total_amount'];
    $description = $_SESSION['order_reference'];
    $successUrl = 'http://localhost/BSUCART/public/checkout/processOnlineOrder.php';
    $cancelUrl = 'http://localhost/BSUCART/public/checkout/failedCheckout.php';

    $response = $controller->createCheckout($orderRef, $amount, $description, $successUrl, $cancelUrl);

    $result = $controller->saveCheckoutSession($orderRef, $response['data']['id'], $response['data']['attributes']['checkout_url']);
    if (!$result['success']){
        echo json_encode([
            'success' => false,
            'data' => $result ?? null,
            'redirect' => '../../../public/checkout/failedCheckout.php'
        ]);
        
        exit();
    }    

    $_SESSION['checkout_session_id'] = $response['data']['id']; 

    unset($_SESSION['total_amount']);

    header('Location: ' . $response['data']['attributes']['checkout_url']);
    exit;