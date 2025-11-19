<?php
    header('Content-Type: application/json');
    require_once __DIR__ . '/../../../controllers/OrderController.php';

    $controller = new OrderController();

    if (empty($_POST)) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }

    if (empty($_POST['order_reference'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid order reference']);
        exit();
    }

    if (empty($_POST['reason'])) {
        echo json_encode(['success' => false, 'message' => 'Reason canot be empty']);
        exit();
    }

    $orderRef = $_POST['order_reference'];
    $reason = $_POST['reason'] ?? '';

    $response = $controller->cancelOrder($orderRef, $reason);
    

    if (!is_array($response)) {
        $response = ['success' => false, 'message' => 'Unexpected error occurred'];
    }

    echo json_encode($response);
    exit();
