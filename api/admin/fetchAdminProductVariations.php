<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../controllers/ProductController.php');
    require_once __DIR__ . '/../../config/helpers.php';

    $controller = new ProductController();

    try {
        $response = $controller->fetchAdminProductVariations();

        echo json_encode($response['data']);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
