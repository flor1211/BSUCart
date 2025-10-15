<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../controllers/CategoryController.php');
    require_once __DIR__ . '/../../config/helpers.php';

    $controller = new CategoryController();

    try {
        $response = $controller->fetchAdminCategories();

        $data = [];
        if (!empty($response['data'])) {
            foreach ($response['data'] as $row) {
                $row['category_image'] = image($row['category_image']);
                $data[] = $row;
            }
        }

        echo json_encode($data);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
