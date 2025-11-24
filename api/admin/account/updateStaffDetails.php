<?php
    header('Content-Type: application/json');
    require_once __DIR__ . '/../../../controllers/AccountController.php';
    require_once __DIR__ . '/../../../controllers/SMSController.php';
    require_once __DIR__ . '/../../../controllers/EmailController.php';

    $controller = new AccountController();

    if (empty($_POST)) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }

    if (empty($_POST['staffID'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid account ID']);
        exit();
    }

    if (!isset($_POST['firstname']) || !isset($_POST['lastname']) || !isset($_POST['mobile']) || !isset($_POST['email'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit();
    }

    $studentID = $_POST['staffID'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];

    $response = $controller->updateStaffDetails($studentID, $firstname, $lastname, $mobile, $email);

    if (!is_array($response)) {
        $response = ['success' => false, 'message' => 'Unexpected error occurred'];
    }

    // Send Notifications
    // $email = new EmailController();
    // $name = $info['firstname'] . ' ' . $info['lastname'];
    // $email->sendOrderConfirmation($info['email'], $name, $response['data']['order_reference']);

    // $sms = new SMSController();
    // $sms->sendOrderConfirmation($info['mobile'], $name, $response['data']['order_reference']);

    // Order log - accept by admin
    echo json_encode($response);
    exit();
