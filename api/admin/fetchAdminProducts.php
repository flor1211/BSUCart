<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../controllers/ProductController.php');
    require_once __DIR__ . '/../../config/helpers.php';

    $controller = new ProductController();

    try {
        $response = $controller->fetchAdminProducts();

        $data = [];
        if (!empty($response['data'])) {
            foreach ($response['data'] as $row) {
                $row['image'] = image($row['image']);
                $data[] = $row;
            }
        }

        echo json_encode($data);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
