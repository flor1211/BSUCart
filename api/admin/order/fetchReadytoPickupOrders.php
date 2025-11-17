<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../../controllers/OrderController.php');
    require_once __DIR__ . '/../../../config/helpers.php';

    $controller = new OrderController();

    try {
        $response = $controller->fetchReadytoPickupOrders();

        $data = [];
        if (!empty($response['data'])) {
            foreach ($response['data'] as $row) {
                $data[] = $row;
            }
        }

        echo json_encode($data);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
