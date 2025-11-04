<?php

    session_start();

    require_once __DIR__  .'/../../controllers/AuthController.php';
    require_once __DIR__  .'/../../controllers/UserController.php';
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $srcode = $_POST['srcode'];
        // $email = $_POST['email'];
        $password = $_POST['password'];

        $auth = new AuthController();
        $result = $auth->signIn($srcode, $password);


        if ($result['success']){
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_role'] = $result['user']['role'];

            // $getProfile = new UserController();
            // $profile = $getProfile->fetchUserProfile($result['user']['id']);

            // $_SESSION['user_fullname'] = $profile['data']['profile_firstname'] . " " . $profile['data']['profile_lastname'];
            if ($result['user']['role'] === "student"){

                $getProfile = new UserController();
                $profile = $getProfile->fetchUserProfile($result['user']['id']);
                $_SESSION['loggedIn'] = true;
                $_SESSION['user_fullname'] = $profile['data']['profile_firstname'] . " " . $profile['data']['profile_lastname'];

                header("Location: ../../public/homepage.php");
            }
            else if ($result['user']['role'] === "staff"){

                header("Location: ../../public/staff/dashboard.php");
            } else if ($result['user']['role'] === "admin"){

                header("Location: ../../public/admin/dashboard.php");
            }

        } else {
            $_SESSION['message'] = $result['message'];

            header("Location: ../../public/signIn.php");
        }
    
    }

?>

