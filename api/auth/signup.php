<?php

    session_start();

    require_once __DIR__  .'/../../controllers/AuthController.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){


        $auth = new AuthController();

        $googleSignUp = $_SESSION['google_signUp']['google_id'] ?? null;

        // if ($googleSignUp){
            $srcode = $_POST['srcode'];
            $lname = $_SESSION['google_signUp']['lastname'];
            $fname = $_SESSION['google_signUp']['firstname'];
            $email = $_SESSION['google_signUp']['email'];
            $mobile = $_POST['mobilenum'];
            $googleID = $_SESSION['google_signUp']['google_id'];
            $password = $_POST['confirmpassword'];
        
            $result = $auth->signUpGoogle($srcode, $lname, $fname, $email, $mobile, $googleID, $password);

        // } else {
        //     $srcode = $_POST['srcode'];
        //     $password = $_POST['password'];
        //     $lname = $_POST['lastname'];
        //     $fname = $_POST['firstname'];
        //     $email = $_POST['email'];
        //     $mobile = $_POST['mobilenum'];

        //     $result = $auth->signUp($srcode, $password, $lname, $fname, $email, $mobile);
        // }
    
        if ($result['success']){

            // echo "<script>
            //         let timerInterval;
            //         Swal.fire({
            //         title: 'Verification',
            //         html: '" . $result['message'] ."',
            //         timer: 2000,
            //         timerProgressBar: true,
            //         didOpen: () => {
            //             Swal.showLoading();
            //             const timer = Swal.getPopup().querySelector('b');
            //             timerInterval = setInterval(() => {
            //             timer.textContent = `${Swal.getTimerLeft()}`;
            //             }, 100);
            //         },
            //         willClose: () => {
            //             clearInterval(timerInterval);
            //         }
            //         });
            
            // </script>";

            session_destroy();
            session_start();
            $_SESSION['message'] = $result['message'];
            header("Location: /bsucart/public/signIn.php");
            exit();
    
        } else {
            session_destroy();
            session_start();
            $_SESSION['message'] = $result['message'];
            header("Location: /bsucart/public/signIn.php");
        }
    
    }

?>

