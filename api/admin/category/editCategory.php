<?php
    session_start();
    require_once __DIR__ . '/../../../controllers/CategoryController.php';
    header('Content-Type: application/json');

    // Get data from POST
    if (!isset($_POST['data'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit;
    }

    $input = json_decode($_POST['data'], true);
    
    $categoryID = $input['id'];
    $categoryName = $input['name'];
    // $productImage = $input['image'];

    if (!$categoryID || !$categoryName) {
        echo json_encode(['success' => false, 'message' => 'Product name and image are required']);
        exit;
    }


    $controller = new CategoryController();
    $response = $controller->updateCategory($categoryID, $categoryName);

    echo json_encode($response);
    exit;

