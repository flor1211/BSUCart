<?php
    // Check if the user is logged in

    if ($_SESSION['loggedIn'] != true) {
        header("Location: /bsucart/public/signIn.php");
        exit();
    }

    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'student') {
        header("Location: /bsucart/public/signIn.php");
        exit();
    }
?>