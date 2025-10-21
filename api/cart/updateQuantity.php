<?php
    session_start();
    require_once __DIR__ . '/../../controllers/CartController.php';

    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'User not authenticated']);
        exit;
    }

    $userID = $_SESSION['user_id'];

    if (!isset($_POST['item_id']) || !isset($_POST['quantity'])) {
        echo json_encode(['success' => false, 'message' => 'Missing parameters']);
        exit;
    }

    $itemID = intval($_POST['item_id']);
    $quantity = intval($_POST['quantity']);

    if ($quantity < 1) $quantity = 1;

    $cartController = new CartController();

    $result = $cartController->updateQuantity($userID, $itemID, $quantity);

    if ($result['success']) {
        echo json_encode(['success' => true, 'message' => 'Quantity updated']);
    } else {
        echo json_encode(['success' => false, 'message' => $result['message']]);
    }
