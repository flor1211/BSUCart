<?php

    session_start();

    require_once __DIR__  .'/../../controllers/AuthController.php';
    require_once __DIR__  .'/../../controllers/UserController.php';
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $username = $_POST['username'];
        // $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($username) || empty($password)){
            $_SESSION['message'] = "Invalid credentials";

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

                header("Location: /bsucart/public/staff/dashboard.php");

            } else if ($result['user']['role'] === "admin"){
                $getProfile = new UserController();
                $profile = $getProfile->fetchAdminProfile($result['user']['id']);
                $_SESSION['loggedIn'] = true;
                $_SESSION['user_fullname'] = $profile['data']['account_firstname'] . " " . $profile['data']['account_lastname'];


                header("Location: /bsucart/public/admin/dashboard.php");
            } else {
                $_SESSION['message'] = "Invalid account credentials. Try again";
                header("Location: /bsucart/public/officelogin.php");
            }

        } else {
            $_SESSION['message'] = $result['message'];

            header("Location: /bsucart/public/officelogin.php");
        }
    
    }

?>

