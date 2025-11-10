<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../../controllers/OrderController.php');
    require_once __DIR__ . '/../../../config/helpers.php';

    $controller = new OrderController();

    try {

        $order = $controller->fetchOrderDetails($_GET['id']);
        // echo "<pre>";
        // print_r($order);
        // echo "</pre>";
        // $orderItems = $controller->fetchOrderItems($_GET['id']);

        $orderInfo = $order['data'];

        echo json_encode([
        'success' => true,
        'data' => [
            'details' => $orderInfo
            ]
        ]);
        
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
