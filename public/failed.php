<?php
    session_start();

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | Your Cart</title>

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
 
  <link rel="stylesheet" href="assets/css/pages.css">

</head>

<body>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>

    <main >
        <div class="card shadow p-4 border-0">
            <div class="text-danger mb-3">
            <i class="bi bi-x-circle-fill" style="font-size: 4rem;"></i>
            </div>
            <h2 class="fw-bold text-danger">Failed</h2>
            <p class="text-muted"><?= $_SESSION['message'] ?></p>

            <div class="d-grid gap-2 mt-3">
            <a href="cart.php" class="btn btn-danger">
                <i class="bi bi-arrow-left"></i> Back to Cart
            </a>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-house"></i> Return Home
            </a>
            </div>
        </div>
    </main>

  <!-- Botton Navbar -->
  <?php include "includes/botnavbar.php" ?>
  
  <!-- FOOTER -->
  <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
    <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
