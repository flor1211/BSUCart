<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../signIn.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $enteredCode = trim($_POST['verification_code'] ?? '');

        $orderInfo = $_SESSION['orderInfo'] ?? null;
        $email = $orderInfo['email'] ?? null;

        if (!$orderInfo || !$email) {
            $_SESSION['message'] = "Order information is missing. Please try again.";
            header("Location: ../../public/cart.php");
            exit();
        }

        if (!isset($_SESSION['code'][$email])) {
            $_SESSION['message'] = "No verification code found. Please request a new one.";
            header("Location: ../../public/checkout/verifyCheckout.php");
            exit();
        }

        $storedCode = $_SESSION['code'][$email];

        if ($enteredCode === (string)$storedCode) {

            unset($_SESSION['code'][$email]);
            unset($_SESSION['code']);
            header("Location: ../../public/checkout/processOrder.php");
            exit();

        } else {
            $_SESSION['message'] = "Invalid verification code. Please try again.";
            header("Location: ../../public/checkout/verifyCheckout.php");
            exit();
        }

    } else {
        header("Location: ../../public/cart.php");
        exit();
    }
?>
