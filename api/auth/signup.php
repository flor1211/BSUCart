<?php

    session_start();
    
    require_once __DIR__ . '/../../config/helpers.php';
    require_once __DIR__  .'/../../controllers/AuthController.php';
    require_once __DIR__  .'/../../controllers/UserController.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $auth = new AuthController();
        $user = new UserController();


        $googleSignUp = $_SESSION['google_signUp']['google_id'] ?? null;

            $srcode = $_POST['srcode'];
            $lname = $_SESSION['google_signUp']['lastname'];
            $fname = $_SESSION['google_signUp']['firstname'];
            $email = $_SESSION['google_signUp']['email'];
            $mobile = $_POST['mobilenum'];
            $googleID = $_SESSION['google_signUp']['google_id'];
            $password = $_POST['confirmpassword'];

            $exist = $user->findSRCODE($srcode);
            if (!$exist['success']){
                $result = ['success' => false, 'message' => $exist['message']];
                exit();
            }

            $result = $auth->signUpGoogle($srcode, $lname, $fname, $email, $mobile, $googleID, $password);
    
        if ($result['success']){

            session_destroy();
            session_start();
            sweetAlert("success", $result['message']);
            // $_SESSION['message'] = $result['message'];
            header("Location: /bsucart/public/signIn.php");
            exit();
    
        } else {
            session_destroy();
            session_start();
            // $_SESSION['message'] = $result['message'];
            sweetAlert("error", $result['message']);
            header("Location: /bsucart/public/signIn.php");
        }
    
    }

?>

