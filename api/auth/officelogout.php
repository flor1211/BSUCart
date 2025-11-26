<?php

    require_once __DIR__ . '/../../config/helpers.php';
    require_once __DIR__  .'/../../controllers/ActivityLogsController.php';

    session_start();

    $logActivity = new UserActivityLogs();
    $logActivity->logLogOut($_SESSION['user_id'], "User logged out (" . $_SERVER['HTTP_USER_AGENT'] . ").");

    session_unset();
    session_destroy();

    session_start();

    sweetAlert('success', 'Logout successfully!');
    header("Location: /bsucart/public/officelogin.php");
    // echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);

?>