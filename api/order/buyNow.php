<?php
    session_start();

    require_once '../../controllers/ProductController.php';
    require_once '../../config/helpers.php';

    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../public/signIn.php");
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['variation_id'], $input['quantity'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Missing required parameters.'
        ]);
        exit;
    }

    $userID = $_SESSION['user_id'];
    $variationID = $input['variation_id'];
    $quantity = (int)$input['quantity'];

    $productController = new ProductController();
    $variation = $productController->fetchProductVariationInfobyId($variationID);
    
    if (!$variation) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid product variation.'
        ]);
        exit;
    }


    $_SESSION['buy_now'] = [
        'variation_id'   => $variation['data']['variation_id'],
        'quantity'       => $quantity,
    ];

    echo json_encode([
        'success' => true,
        'message' => 'Proceed to checkout.',
        'redirect' => '../public/checkout/checkout.php?buy_now=1'
    ]);
