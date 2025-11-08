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

    if (!$productID || !$productName || !$productCategory) {
        echo json_encode(['success' => false, 'message' => 'Product name and category are required']);
        exit;
    }


    $controller = new ProductController();
    $response = $controller->updateProduct([
        'id' => $productID,
        'name' => $productName,
        'description' => $productDescription,
        'category' => $productCategory,
        'newVariations' => $newVariations
    ]);

    echo json_encode($response);
    exit;

    ?>
