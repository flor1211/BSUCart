<?php

    require_once __DIR__ . '/../../controllers/UserController.php';
    require_once __DIR__ . '/../../config/helpers.php';

    session_start();

    $controller = new UserController;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $user_id = $_POST['userId'];
        $number = $_POST['mobile'];

        $result = $controller->updateProfileMobileNumber($user_id, $number);
        if ($result['success']){
            notyfAlert('success', $result['message']);
            header("Location: /bsucart/public/account.php");
            exit();
        }

        notyfAlert('error', $result['message']);
        header("Location: /bsucart/public/account.php");
        exit();
    }
?>
