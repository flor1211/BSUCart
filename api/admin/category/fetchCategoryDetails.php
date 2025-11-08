<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../../controllers/CategoryController.php');
    require_once __DIR__ . '/../../../config/helpers.php';

    $controller = new CategoryController();

    try {

        $category = $controller->fetchCategorybyId($_GET['id']);

        echo json_encode([
        'success' => true,
        'data' => [
            'category_id' => $category['data']['category_id'] ?? null,
            'category_name' => $category['data']['category_name'] ?? null,
            ]
        ]);
        
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
