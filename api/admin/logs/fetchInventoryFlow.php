<?php
    header("Content-Type: application/json");
    require_once '../../../controllers/LogsController.php';

    $controller = new LogsController();

    try {
        $response = $controller->fetchInventoryFlow();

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
