<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../services/SMSService.php';

// Get phone number and message from POST
$to = $_POST['to'] ?? '';
$message = $_POST['message'] ?? '';

// Validate inputs
if (empty($to) || empty($message)) {
    echo json_encode([
        'success' => false,
        'response' => 'Phone number and message are required.'
    ]);
    exit;
}

// Create SMS service instance
$smsService = new SMSService();

// Send the SMS (auto-whitelisting for demo accounts)
$result = $smsService->send($to, $message);

// Return result as JSON
echo json_encode($result);
