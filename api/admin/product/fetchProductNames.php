<?php
    require_once __DIR__ . '/../../../controllers/ProductController.php';
    header('Content-Type: application/json');

    
    $search = isset($_GET['q']) ? $_GET['q'] : '';
    
    $controller = new ProductController();
    $names = $controller->fetchProductNames($search);

    if ($names) {
        echo json_encode(['success' => true, 'data' => $names['data']]);
    } else {
        echo json_encode(['success' => false, 'data' => []]);
    }
