<?php
    session_start();
    require_once __DIR__ . '/../../../controllers/StaffController.php';

    $controller = new StaffController();

    $response = $controller->addStaff($_POST);

    // if ($response['success']) {
    //     echo json_encode($response);
    // }

    echo json_encode($response);
    exit();
?>



