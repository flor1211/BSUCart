<?php
    require_once __DIR__ . '/../../../controllers/OrderController.php';

    $userID = $_GET['id'] ?? '';

    $orderController = new OrderController();
    $orders = $orderController->fetchUserOrders($userID);

    if (!empty($orders['data'])) {
        echo json_encode([
            "data" => $orders['data']
        ]);
    } else {
        echo json_encode([
            "data" => []
        ]);
    }
