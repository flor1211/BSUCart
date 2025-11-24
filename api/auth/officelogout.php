<?php

    session_start();
    session_unset();
    session_destroy();


    header("Location: /bsucart/public/officelogin.php");
    echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);

?>