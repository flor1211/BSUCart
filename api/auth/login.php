<?php

    session_start();

    require_once __DIR__  .'/../../controllers/ActivityLogsController.php';
    require_once __DIR__  .'/../../controllers/AuthController.php';
    require_once __DIR__  .'/../../controllers/UserController.php';
    require_once __DIR__ . '/../../config/helpers.php';
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $srcode = $_POST['srcode'];
        // $email = $_POST['email'];
        $password = $_POST['password'];

        $auth = new AuthController();
        $result = $auth->signIn($srcode, $password);


        if ($result['success']){
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_role'] = $result['user']['role'];
            
            if ($result['user']['role'] === "student"){

                $getProfile = new UserController();
                $profile = $getProfile->fetchUserProfile($result['user']['id']);
                $_SESSION['loggedIn'] = true;
                $_SESSION['user_fullname'] = $profile['data']['profile_firstname'] . " " . $profile['data']['profile_lastname'];

                $logActivity = new UserActivityLogs();
                $logActivity->logLogin($profile['data']['user_id'], "User logged in (" . $_SERVER['HTTP_USER_AGENT'] . ").");

                sweetAlert('success', $result['message']);
                header("Location: /bsucart/public/homepage.php");
            } else {
                notyfAlert('error', 'Invalid account credentials. Try again');
                header("Location: /bsucart/public/signIn.php");
            }

        } else {
            notyfAlert('error', $result['message']);
            header("Location: ../../public/signIn.php");
        }
    
    }

?>

