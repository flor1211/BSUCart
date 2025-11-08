<?php

    if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'admin')) {
        header("Location: ../signIn.php");
        exit();
    }

    // if ($_SESSION['user_role'] !== 'admin') {
    //     header("Location: ../signIn.php");
    //     exit();
    // }

?>