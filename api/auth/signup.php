<?php

    session_start();

    require_once __DIR__  .'/../../controllers/AuthController.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){


        $auth = new AuthController();

        $googleSignUp = $_SESSION['google_signUp']['google_id'] ?? null;

        if ($googleSignUp){
            $srcode = $_POST['srcode'];
            $lname = $_SESSION['google_signUp']['lastname'];
            $fname = $_SESSION['google_signUp']['firstname'];
            $email = $_SESSION['google_signUp']['email'];
            $mobile = $_POST['mobilenum'];
            $googleID = $_SESSION['google_signUp']['google_id'];
        
            $result = $auth->signUpGoogle($srcode, $lname, $fname, $email, $mobile, $googleID);

        } else {
            $srcode = $_SESSION['srcode'];
            $password = $_POST['password'];
            $lname = $_SESSION['lastname'];
            $fname = $_SESSION['firstname'];
            $email = $_SESSION['email'];
            $mobile = $_SESSION['mobilenum'];

            $result = $auth->signUp($srcode, $password, $lname, $fname, $email, $mobile);

        }
    
        if ($result['success']){
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_role'] = $result['user']['role'];
            $_SESSION['message'] = $result['message'];
            session_destroy();
            header("Location: ../../public/signIn.php");
        } else {
            session_destroy();
            session_start();
            $_SESSION['message'] = $result['message'];
            header("Location: ../../public/failed.php");
        }
    
    }

?>

