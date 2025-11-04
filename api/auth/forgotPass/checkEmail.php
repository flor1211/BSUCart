<?php
    require_once __DIR__ . '../../../../controllers/AuthController.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $email = trim($data['email'] ?? '');

    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit;
    }

    $auth = new AuthController();

    $user = $auth->findUserbyEmail($email);

    if ($user['success']) {
        echo json_encode(['success' => true, 'message' => 'Email exists']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No account found with that email']);
    }

