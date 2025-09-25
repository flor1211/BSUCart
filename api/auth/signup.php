<?php

    session_start();

    require_once __DIR__  .'/../../controllers/AuthController.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $srcode = $_SESSION['srcode'];
        $password = $_POST['password'];
        $lname = $_SESSION['lastname'];
        $fname = $_SESSION['firstname'];
        $email = $_SESSION['email'];
        $mobile = $_SESSION['mobilenum'];

        $auth = new AuthController();
        $result = $auth->signUp($srcode, $password, $lname, $fname, $email, $mobile);
    
        if ($result['success']){
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_role'] = $result['user']['role'];
            $_SESSION['message'] = $result['message'];
            session_destroy();
            header("Location: ../../public/signIn.php");
        } else {
            $_SESSION['message'] = $result['message'];
            session_destroy();
            header("Location: ../../public/failed.php");
        }
    
    }

?>

