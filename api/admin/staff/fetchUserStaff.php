<?php
    header("Content-Type: application/json");
    require_once(__DIR__ . '/../../../controllers/StaffController.php');
    require_once __DIR__ . '/../../../config/helpers.php';

    $controller = new StaffController();

    try {
        $response = $controller->fetchUserStaff();

        $data = [];
        if (!empty($response['data'])) {
            foreach ($response['data'] as $row) {
                $data[] = $row;
            }
        }

        echo json_encode($data);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
