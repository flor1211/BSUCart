<?php
    session_start();
    
    require_once '../../controllers/OrderController.php';
    require_once '../../controllers/CartController.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../signIn.php");
        exit();
    }

    $userID = $_SESSION['user_id'];
    $info = $_SESSION['orderInfo'];


    $cartController = new CartController();
    $cartItems = $cartController->fetchCartItems($userID);

    unset($_SESSION['orderInfo']);

    // echo "<pre>";
    // print_r($info);
    // print_r($items);
    // echo "</pre>";

    // exit();

    $controller = new OrderController();
    $response = $controller->addOrder($userID, $info, $cartItems);

    // if ($response['success']) {
    //     echo json_encode($response);
    //     exit();
    // }


    $_SESSION['message'] = $response['message'];
    $_SESSION['order_reference'] = $response['data']['order_reference'] ?? null;

    if (!$response['success']) {

        header("Location: ../../public/checkout/failedCheckout.php");

    } else {

        $clearCart = $cartController->clearCartItems($userID);
        header("Location: ../../public/checkout/successCheckout.php");
    }

    // echo json_encode($response);

    header('Content-Type: application/json');

    exit();
?>
