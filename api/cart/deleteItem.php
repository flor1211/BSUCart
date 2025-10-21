<?php
    session_start();

    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User not authenticated']);
        exit;
    }

    $userID = $_SESSION['user_id'];

    if (!isset($_POST['item_id'])) {
        echo json_encode(['success' => false, 'message' => 'Missing product ID']);
        exit;
    }

    $itemId = $_POST['item_id'];

    require_once __DIR__ . '/../../controllers/CartController.php';

    $cartController = new CartController();
    $result = $cartController->deleteItem($userID, $itemId);

    echo json_encode($result);
