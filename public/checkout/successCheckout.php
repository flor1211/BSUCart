<?php
    session_start();

    // if (!isset($_SESSION['user_id'])) {
    //     header("Location: ../signIn.php");
    //     exit();
    // }

    // echo "<pre>";
    // print_r($_SESSION);
    // echo "</pre>";

    // if (!isset($_SESSION['order_reference']) && !isset($_SESSION['message'])){
    //     header("Location:../homepage.php");
    //     exit();
    // }

    $order_reference = $_SESSION['order_reference'];
    $message = $_SESSION['message'];
    unset($_SESSION['order_reference']);
    unset($_SESSION['message']);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Order Successful</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/pages.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffffff;
        }

        .success-container {
            min-height: 80vh;
        }

        .check-icon {
            font-size: 5rem;
            color: #28a745;
        }
    </style>
    </head>
<body>

    <!-- NAVBAR -->
    <?php include "../includes/topnavbar.php"; ?>

    <div class="container d-flex justify-content-center align-items-center success-container">
        <div class="text-center p-4 col-md-9">
            <div class="check-icon mb-3">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <h2 class="mb-2">Order Placed Successfully!</h2>
            <p class="text-muted mb-4">Thank you for shopping with BSU Cart. Your order has been placed.</p>

            <div class="text-center mb-3">
                <p><strong>Order Reference:</strong> <?= htmlspecialchars($order_reference) ?></p>

            </div>

            <a href="../account.php" class="btn btn-outline-danger">Go to My Orders</a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
