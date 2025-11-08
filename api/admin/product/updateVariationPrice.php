<?php
    session_start();
    require_once __DIR__ . '/../../../controllers/ProductController.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    }

    $id = $_POST['id'] ?? null;
    $newPrice = $_POST['newPrice'] ?? null;
    $reason = $_POST['reason'] ?? '';

    if (!$id || $newPrice === null) {
        echo json_encode(['success' => false, 'message' => 'Missing parameters']);
        exit;
    }

    $controller = new ProductController();

    try {
        $response = $controller->updateVariationPrice($id, $newPrice);
        echo json_encode($response);
    
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
