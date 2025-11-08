<?php

    header('Content-Type: application/json');
 
    require_once '../../../controllers/CategoryController.php';

    $controller = new CategoryController();

    if(isset($_POST['categoryName']) && isset($_FILES['categoryImage'])){
        $response = $controller->addCategory($_POST['categoryName'], $_FILES['categoryImage']);
        echo json_encode($response);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
    }

?>

