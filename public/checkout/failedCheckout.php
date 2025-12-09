<?php
    session_start();

    // if (!isset($_SESSION['user_id'])) {
    //     header("Location: ../signIn.php");
    //     exit();
    // }

    // if (!isset($_SESSION['message'])){
    //     $_SESSION['message'] = '';
    // }
    
    $message = $_SESSION['message'];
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
            color: #ee2222ff;
        }
    </style>
    </head>
<body>

    <!-- NAVBAR -->
    <?php include "../includes/topnavbar.php"; ?>

    <div class="container d-flex justify-content-center align-items-center success-container">
        <div class="text-center p-4 col-md-6">
            <div class="check-icon mb-3">
                <i class="bi bi-x-circle-fill"></i>
            </div>

                <h2 class="mb-2">Order Failed!</h2>
                <p class="text-muted mb-4">Unfortunately, your order could not be processed. Please try again later.</p>
                <p style="color: red"><?= $message ?></p>
            <a href="/bsucart/public/orders.php" class="btn btn-outline-danger">Go to My Orders</a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
