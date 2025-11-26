<?php

    session_start();

    require_once __DIR__  .'/../../controllers/ActivityLogsController.php';
    require_once __DIR__  .'/../../controllers/AuthController.php';
    require_once __DIR__  .'/../../controllers/UserController.php';
    require_once __DIR__ . '/../../config/helpers.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $username = $_POST['username'];
        // $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($username) || empty($password)){
            sweetAlert('error', "Invalid credentials");
            header("Location: /bsucart/public/officelogin.php");
            exit;
        }

        $auth = new AuthController();
        $result = $auth->signInOffice($username, $password);


        if ($result['success']){
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_role'] = $result['user']['role'];

            if ($result['user']['role'] === "staff"){

                $getProfile = new UserController();
                $profile = $getProfile->fetchStaffProfile($result['user']['id']);

                $_SESSION['loggedIn'] = true;
                $_SESSION['user_fullname'] = $profile['data']['account_firstname'] . " " . $profile['data']['account_lastname'];
                $_SESSION['user_email'] = $result['user']['email']; 

                $logActivity = new UserActivityLogs();
                $logActivity->logLogin($profile['data']['user_id'], "User logged in (" . $_SERVER['HTTP_USER_AGENT'] . ").");


                sweetAlert('success', 'Welcome, ' . $_SESSION['user_fullname']);
                header("Location: /bsucart/public/staff/orders.php");
                exit();

            } else if ($result['user']['role'] === "admin"){
                $getProfile = new UserController();
                $profile = $getProfile->fetchAdminProfile($result['user']['id']);
                $_SESSION['loggedIn'] = true;
                $_SESSION['user_fullname'] = $profile['data']['account_firstname'] . " " . $profile['data']['account_lastname'];
                $_SESSION['user_email'] = $result['user']['email']; 
                
                $logActivity = new UserActivityLogs();
                $logActivity->logLogin($profile['data']['user_id'], "User logged in (" . $_SERVER['HTTP_USER_AGENT'] . ").");

                sweetAlert('success', 'Welcome, ' . $_SESSION['user_fullname']);
                header("Location: /bsucart/public/admin/dashboard.php");
                exit();

            } else {
                notyfAlert('error', "Invalid account credentials. Try again.");
                header("Location: /bsucart/public/officelogin.php");
                exit();
            }

        } else {
            notyfAlert('error', $result['message']);
            header("Location: /bsucart/public/officelogin.php");
            exit();
        }
    
    }

?>

