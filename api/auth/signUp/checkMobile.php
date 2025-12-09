<?php
    header('Content-Type: application/json');
    require_once __DIR__ . '/../../../controllers/UserController.php';

    $model = new UserController();

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || empty($data['mobile'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid mobile number']);
        exit();
    }

    $number = trim($data['mobile']);

    $response = $model->findNumber($number);

    if (!$response['success']) {
        $result = ['success' => false, 'message' => 'Unexpected error occurred'];
        echo json_encode($result);
        exit();
    }

    $result = ['success' => true];
    echo json_encode($result);
    exit();
