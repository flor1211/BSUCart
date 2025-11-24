<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../controllers/UserController.php');
    require_once __DIR__ . '/../../config/helpers.php';

    $controller = new UserController();

    try {
        $response = $controller->fetchUserStudents();

        $data = [];
        if (!empty($response['data'])) {
            foreach ($response['data'] as $row) {
                $data[] = $row;
            }
        }

        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        // exit;
        echo json_encode($data);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
