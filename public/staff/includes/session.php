<?php

    if ($_SESSION['loggedIn'] != true) {
        header("Location: /bsucart/public/officelogin.php");
        exit();
    }

    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'staff') {
        header("Location: /bsucart/public/officelogin.php");
        exit();
    }

?>