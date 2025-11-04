<?php
    session_start();

    require_once __DIR__ . '/../../controllers/CartController.php';
    require_once __DIR__ . '/../../controllers/ProductController.php';
    header('Content-Type: application/json');

    $input = json_decode(file_get_contents("php://input"), true);


    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'error' => 'User not logged in.']);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $variationId = $input['variation_id'] ?? null;
    $quantity = $input['quantity'] ?? null;

    if (!$userId || !$variationId || !$quantity) {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required fields.'
        ]);
        exit;
    }

    $productController = new ProductController();
    $variation = $productController->fetchProductVariationInfobyId($variationId);

    // Check stock 
    if ($variation['data']['variation_stock'] < $quantity){

        echo json_encode([
            'success' => false,
            'message' => 'Not enough stocks.'
        ]);
        exit;
    }


    $controller = new CartController();

    $response = $controller->addProductToCart($userId, $variationId, $quantity);

    // if ($response['success']) {
    //     $_SESSION['message'] = $response['message'];
    //     exit;
    // } 


    echo json_encode($response);
?>
