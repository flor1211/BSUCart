<?php
    session_start();

    require_once __DIR__ . '../../../../controllerS/AccountController.php';
    require_once __DIR__ . '../../../../controllers/EmailController.php';
    require_once __DIR__ . '../../../../controllers/SMSController.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $email = $_SESSION['email'];
    $password = trim($input['newpass']);

    $account = new AccountController();
    $emailService = new EmailController();
    $sms = new SMSController();

    $user = $account->changePassword($email, $password);

    if ($user['success']) {
        $emailService->sendPasswordChangedNotif($email);
        session_destroy();
        echo json_encode(['success' => true, 'message' => $user['message']]);
    } else {
        echo json_encode(['success' => false, 'message' => $user['message']]);
    }

?>