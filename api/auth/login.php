<?php

    session_start();

    require_once __DIR__  .'/../../controllers/AuthController.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $srcode = $_POST['srcode'];
        $password = $_POST['password'];

        $auth = new AuthController();
        $result = $auth->signIn($srcode, $password);
    
        if ($result['success']){
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_role'] = $result['user']['role'];

            header("Location: ../../public/account.php");
        } else {
            $_SESSION['message'] = $result['message'];

            header("Location: ../../public/failed.php");
        }
    
    }

?>

