<?php
    session_start();
    require_once __DIR__ . '/../../../controllers/ProductController.php';

    $controller = new ProductController();

    $response = $controller->addProduct($_POST, $_FILES);


    if ($response['success']) {
        $_SESSION['message'] = $response['message'];
        header("Location: ../../../public/admin/products.php");
        exit();
    } 

    header('Content-Type: application/json');

    exit();
?>
