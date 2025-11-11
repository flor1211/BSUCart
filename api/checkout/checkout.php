<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../signIn.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['orderInfo'] = $_POST;

        $payment = $_SESSION['orderInfo']['payment'] ?? null;

        $date = date('Y-m-d', strtotime($_SESSION['orderInfo']['date']));
        $_SESSION['orderInfo']['date'] = $date;

        // Check stocks
        if ($payment === 'onsite') {

            $sendCode = include 'sendCode.php';

            // if (!$sendCode['success']){
            //     $_SESSION['message'] = "Failed to send verification code. Try again!";
            //     unset($_SESSION['orderInfo']);
            //     unset($_SESSION['buy_now']);
            //     header("Location: ../../public/checkout/failedCheckout.php");  
            //     exit();
            // } 

            header("Location: ../../public/checkout/verifyCheckout.php");
            exit();

        } elseif ($payment === 'online') {
            header("Location: ../../public/checkout/onlinePayment.php");
            exit();

        } else {
            header("Location: ../../public/cart.php");
            exit();
        }

    } else {
        header("Location: ../../public/cart.php");
        exit();
    }
?>
