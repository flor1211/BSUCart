<?php

    session_start();


    if (!isset($_SESSION['user_id'])) {
        header("Location: ../signIn.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        print_r($_POST); // verification code entered

        echo "<pre>";
        print_r($_SESSION['orderInfo']);
        echo "</pre>";

        header("Location: saveOrder.php");

    } else {
        header("Location: ../../public/cart.php");
        exit();
    }


