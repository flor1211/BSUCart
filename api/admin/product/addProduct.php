<?php
    session_start();
    require_once __DIR__ . '/../../../controllers/ProductController.php';

    $controller = new ProductController();


    $response = $controller->addProduct($_POST, $_FILES);

    if ($response['success']) {
        $_SESSION['product_status'] = 'success';
        $_SESSION['product_message'] = $response['message'];
        header("Location: ../../../public/admin/products.php");
        exit();
    } 

    $_SESSION['product_status'] = 'error';
    $_SESSION['product_message'] = $response['message'];
    header("Location: ../../../public/admin/products.php");

    exit();
?>
