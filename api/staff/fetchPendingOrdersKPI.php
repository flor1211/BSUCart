<?php
    header('Content-Type: application/json');
    
    require_once __DIR__ . '/../../controllers/KPIController.php';

    $KPIcontroller = new KPIController();

    try {
        $data = $KPIcontroller->getPendingOrdersKPI();
        echo json_encode($data);

    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
