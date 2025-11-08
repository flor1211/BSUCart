<?php

    session_start();
    
    header('Content-Type: application/json');

    require_once '../../../controllers/EmailController.php';
    require_once '../../../controllers/SMSController.php';

    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    $rawData = file_get_contents('php://input');
    $data = json_decode($rawData, true);

    if (!$data || !isset($data['type'], $data['value'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit;
    }

    $type = $data['type'];
    $value = trim($data['value']);

    $email = new EmailController();
    $sms = new SMSController();
    
    if ($type === 'email') {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address']);
            exit;
        }
        
        // Generate a 6-digit verification code
        $code = random_int(100000, 999999);

        $send = $email->sendChangePassVerification($value, $code);

        if ($send['success']){
            if (!isset($_SESSION['code'])) {
                $_SESSION['code'] = [];
            }
            $_SESSION['code'][$value] = $code;
            $_SESSION['email'] = $value;


            
            echo json_encode(['success' => true, 'message' => $send['message']]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $send['message']]);   
        }

    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid type']);
        exit;
    }

?>