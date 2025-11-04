<?php
    session_start();

    require_once __DIR__ . '/../../controllers/AuthController.php';

    $auth = new AuthController();

    if (isset($_GET['action']) && $_GET['action'] == 'callback' && isset($_GET['code'])){
        $auth->googleSignUpCallBack($_GET['code']);
    } else {
        $auth->googleSignUp();
    }

?>