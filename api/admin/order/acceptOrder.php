<?php
    header('Content-Type: application/json');
    require_once __DIR__ . '/../../../controllers/OrderController.php';
    require_once __DIR__ . '/../../../controllers/SMSController.php';
    require_once __DIR__ . '/../../../controllers/EmailController.php';

    $controller = new OrderController();

    if (empty($_POST)) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }

    if (empty($_POST['order_reference'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid order reference']);
        exit();
    }

    $orderRef = $_POST['order_reference'];

    $response = $controller->acceptOrder($orderRef);

    if (!is_array($response)) {
        $response = ['success' => false, 'message' => 'Unexpected error occurred'];
    }
    
    echo json_encode($response);
    exit();
