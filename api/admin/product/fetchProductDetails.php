<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../../controllers/ProductController.php');
    require_once __DIR__ . '/../../../config/helpers.php';

    $controller = new ProductController();

    try {

        $product = $controller->fetchProductDetails($_GET['id']);
        $variations = $controller->fetchAdminProductVariationsbyId($_GET['id']);

        $productData = $product['data'] ?? null;

        echo json_encode([
        'success' => true,
        'data' => [
            'product_id' => $productData['product_id'] ?? null,
            'product_name' => $productData['product_name'] ?? null,
            'product_description' => $productData['product_description'] ?? null,
            'category_id' => $productData['category_id'] ?? null,
            'variations' => $variations 
            ]
        ]);
        
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
