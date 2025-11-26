<?php
    require_once __DIR__ . '/../../../controllers/ActivityLogsController.php';

    $userID = $_GET['id'] ?? '';

    $logsController = new UserActivityLogs();
    $logs = $logsController->fetchUserActivityLogs($userID);

    if (!empty($logs['data'])) {
        echo json_encode([
            "data" => $logs['data']
        ]);
    } else {
        echo json_encode([
            "data" => []
        ]);
    }
