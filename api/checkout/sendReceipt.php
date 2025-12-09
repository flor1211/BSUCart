 
<?php
   session_start();
   require_once '../../controllers/SMSController.php';
   require_once '../../controllers/EmailController.php';
   require_once '../../controllers/OrderController.php';

   $controller = new OrderController();
   $items = $controller->fetchOrderItemsbyReference($_SESSION['order_reference']);

   $email = new EmailController();
   $name = $_SESSION['orderInfo']['firstname'] . ' ' . $_SESSION['orderInfo']['lastname'];
   $result = $email->sendOrderConfirmation($_SESSION['orderInfo']['email'], $_SESSION['orderInfo'], $items['data'], $_SESSION['order_reference']);

   $sms = new SMSController();
   $result = $sms->orderCompleted($_SESSION['orderInfo']['mobile'], $name, $_SESSION['order_reference']);
   
   unset($_SESSION['orderInfo']);
   unset($_SESSION['items']);

   header("Location: /bsucart/public/checkout/successCheckout.php");

   exit;