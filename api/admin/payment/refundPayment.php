<?php

    session_start();
    
    header('Content-Type: application/json');
    require_once __DIR__ . '/../../../controllers/PaymentController.php';
    require_once __DIR__ . '/../../../controllers/SMSController.php';
    require_once __DIR__ . '/../../../controllers/EmailController.php';

    $controller = new PaymentController();

    if (empty($_POST)) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }


    if (empty($_POST['orderRef']) || !isset($_POST['amount']) || empty($_POST['method']) || empty($_POST['referenceNo'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
        exit();
    }

    $orderReference = $_POST['orderRef'];
    $amount = $_POST['amount'];
    $method = $_POST['method'];
    $referenceNo = $_POST['referenceNo'];

    $response = $controller->refundPayment($orderReference, $amount, $method, $referenceNo, $_SESSION['user_fullname']);

    if (!is_array($response)) {
        $response = ['success' => false, 'message' => 'Unexpected error occurred'];
    }

    // Send Notifications
    // $email = new EmailController();
    // $name = $info['firstname'] . ' ' . $info['lastname'];
    // $email->sendOrderConfirmation($info['email'], $name, $response['data']['order_reference']);

    // $sms = new SMSController();
    // $sms->sendOrderConfirmation($info['mobile'], $name, $response['data']['order_reference']);

    // Order log - accept by admin
    echo json_encode($response);
    exit();
