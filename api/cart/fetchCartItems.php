<?php

    session_start();

    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../controllers/CartController.php');

    $controller = new CartController();

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'error' => 'User not logged in.']);
        exit;
    }

    $userID = $_SESSION['user_id'];

    try {
        $response = $controller->fetchCartItems($userID);

        if (!isset($response['success'])) {
            $response = [
                "success" => false,
                "data" => [],
                "message" => "No items in cart"
            ];
        } else if (!isset($response['data'])) {
            $response['data'] = [];
        }

        if (!empty($response['data'])) {
            foreach ($response['data'] as &$item) {
                $item['image_url'] = "../api/fetchImage.php?product_id=" . $item['product_id'];
            }
        }

        echo json_encode($response);

    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "data" => [],
            "message" => $e->getMessage()
        ]);
    }


