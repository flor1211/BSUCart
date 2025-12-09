<?php
    session_start();
    require_once __DIR__ . '/../../../controllers/ProductController.php';
    header('Content-Type: application/json');

    // Get data from POST
    if (!isset($_POST['data'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit;
    }

    $input = json_decode($_POST['data'], true);
    
    $productID = $input['id'];
    $productName = $input['name'];
    $productDescription = $input['description'];
    $productCategory = $input['category'];
    $newVariations = $input['newVariations'] ?? [];
    $updatedVariations = $input['updatedVariations'] ?? [];

    if (!$productID || !$productName || !$productCategory) {
        echo json_encode(['success' => false, 'message' => 'Product name and category are required']);
        exit;
    }   
    
    // echo "<pre>";
    // print_r($productID);
    // print_r($productName);
    // print_r($productDescription);
    // print_r($productCategory);
    // print_r($updatedVariations);
    // print_r($newVariations);
    // echo "</pre>";
    // exit;


    $controller = new ProductController();
    $response = $controller->updateProduct([
        'id' => $productID,
        'name' => $productName,
        'description' => $productDescription,
        'category' => $productCategory,
        'updatedVariations' => $updatedVariations,
        'newVariations' => $newVariations
    ]);

    echo json_encode($response);
    exit;

