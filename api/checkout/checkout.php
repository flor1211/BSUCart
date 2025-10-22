<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../signIn.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['orderInfo']= $_POST;

        if ($_SESSION['orderInfo']['payment'] === 'onsite') {
            header("Location: ../../public/checkout/verifyCheckout.php");
        } else if ($_SESSION['orderInfo']['payment'] === 'online') {
            header("Location: ../../public/checkout/onlinePayment.php");
        } else {
            header("Location: ../../public/cart.php");
        }


    } else {
        header("Location: ../../public/cart.php");
        exit();
    }

?>
