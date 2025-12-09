<?php
    header('Content-Type: application/json');
    require_once __DIR__ . '/../../../controllers/OrderController.php';
    require_once __DIR__ . '/../../../controllers/EmailController.php';

    $controller = new OrderController();

    if (empty($_POST)) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }

    if (empty($_POST['order_reference'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid order reference']);
        exit();
    }

    if (empty($_POST['pickup_date'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid pickup date']);
        exit();
    }

    $orderRef = $_POST['order_reference'];
    $pickupDate = $_POST['pickup_date'];
    $notes = $_POST['pickup_note'];

    $response = $controller->updateOrderPickup($orderRef, $pickupDate, $notes);

    if (!is_array($response)) {
        $response = ['success' => false, 'message' => 'Unexpected error occurred'];
        echo json_encode($response);
        exit();
    }

    // Send Notifications
    $result = $controller->fetchOrderDetails($orderRef);
    $details = $result['data'];
    $to = $details['user_email'];
    $name =  $details['profile_firstname'] . ' ' . $details['profile_lastname'];
    $date = $details['pickup_date'];
    $formattedDate = date('F j, Y', strtotime($date));
    $note = $details['pickup_note'];

    $email = new EmailController();
    $result = $email->readytoPickupNotice($to, $name, $orderRef, $formattedDate, $note);



    echo json_encode($response);
    exit();
