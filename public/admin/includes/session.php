<?php
    // Check if the user is logged in
    if ($_SESSION['loggedIn'] == true) {
        header("Location: /bsucart/public/officelogin.php");
        exit();
    }


    if (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin') {
        exit();
    }

?>