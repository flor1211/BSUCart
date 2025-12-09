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
    $updatedVariations = $input['updatedVariations'] ?? [];

    if (!$productID) {
        echo json_encode(['success' => false, 'message' => 'An error occured.']);
        exit;
    }   

    $name = $_SESSION['user_fullname'];
    
    // echo "<pre>";
    // print_r($updatedVariations);
    // echo "</pre>";
    // exit;


    $controller = new ProductController();
    $response = $controller->updateStock([
        'id' => $productID,
        'updatedVariations' => $updatedVariations,
        'user_name' => $name
    ]);

    // Log

    echo json_encode($response);
    exit;

