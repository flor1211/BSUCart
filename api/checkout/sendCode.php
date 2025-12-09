<?php

    require_once '../../controllers/EmailController.php';
    require_once '../../controllers/SMSController.php';

    function sendVerificationCode() {
        $emailController = new EmailController();
        $smsController = new SMSController();

        $email = $_SESSION['orderInfo']['email'] ?? null;

        if (!$email) {
            return ['success' => false, 'message' => 'No email found in session.'];
        }

        // Generate 6-digit code
        $code = random_int(100000, 999999);

        $_SESSION['code'][$email] = $code;

        $send = $emailController->sendOrderCheckoutVerification($email, $code);

        if ($send['success']) {
            if (!isset($_SESSION['code'])) {
                $_SESSION['code'] = [];
            }
            $_SESSION['code'][$email] = $code;

            return ['success' => true, 'message' => 'Verification code sent successfully.'];
        } else {
            return ['success' => false, 'message' => $send['message']];
        }
    }


    if (basename(__FILE__) !== basename($_SERVER['SCRIPT_FILENAME'])) {
        return sendVerificationCode();
    }

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    $result = sendVerificationCode();
    http_response_code($result['success'] ? 200 : 500);
    echo json_encode($result);
    exit;
