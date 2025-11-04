<?php
    session_start();

    header('Content-Type: application/json');

    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || !isset($input['type'], $input['value'], $input['code'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
        exit;
    }

    $type = trim($input['type']);  
    $value = trim($input['value']);
    $code  = trim($input['code']); 

    if (!isset($_SESSION['code'][$value])) {

        echo json_encode(['success' => false, 'message' => 'Invalid verification method']);
        exit;
    }

    // Verify the code
    if ($_SESSION['code'][$value] == $code) {

        $_SESSION[$type . '_verified'] = true;
        $_SESSION[$type] = $value;

        unset($_SESSION['code']);

        $_SESSION['forgotPassPAGE'] = true;
       
        echo json_encode([
            'success' => true,
            'message' => ucfirst($type) . ' verified successfully.'
        ]);
        exit;

    } else {
        echo json_encode(['success' => false, 'message' => 'Incorrect verification code.']);
        exit;
    }
