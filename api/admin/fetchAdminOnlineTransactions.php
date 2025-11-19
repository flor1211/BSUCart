<?php
    header("Content-Type: application/json");
    require_once __DIR__ . '/../../controllers/TransactionController.php';
    require_once __DIR__ . '/../../config/helpers.php';

    $controller = new TransactionController();

    try {
        $response = $controller->fetchAdminOnlineTransactions();
        echo json_encode($response);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
