<?php
    // Check if the user is logged in

    if ($_SESSION['loggedIn'] != true) {
        header("Location: /bsucart/public/officelogin.php");
        exit();
    }

    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'admin') {
        header("Location: /bsucart/public/officelogin.php");
        exit();
    }
?>