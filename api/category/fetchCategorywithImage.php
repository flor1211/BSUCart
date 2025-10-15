<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../controllers/CategoryController.php');

    $controller = new CategoryController();

    try {
        $response = $controller->fetchCategorieswithImage();

        if (!isset($response['success'])) {
            $response = [
                "success" => false,
                "data" => [],
                "message" => "No categories found."
            ];
        } else if (!isset($response['data'])) {
            $response['data'] = [];
        }

        echo json_encode($response);

    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "data" => [],
            "message" => $e->getMessage()
        ]);
    }


