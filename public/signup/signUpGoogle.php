<?php

    session_start();

    require_once __DIR__  . '/../../controllers/AuthController.php';

    $prefill = $_SESSION['google_signUp'] ?? [
        'firstname' => '',
        'lastname'  => '',
        'email'     => ''
    ];

    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Sign Up</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/signstyles.css">

    <style> 

      main {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 120px); 
      }

      .main-container {
        background: #fff;
        padding: 40px;
        border-radius: 10px;
        width: 500px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      }

      .divider {
        display: flex;
        align-items: center;
        text-align: center;
        color: #666;
        font-size: 14px;
      }

      .divider::before,
      .divider::after {
        content: "";
        flex: 1;
        border-bottom: 1px solid #ccc;
      }

      .divider:not(:empty)::before {
        margin-right: .75em;
      }

      .divider:not(:empty)::after {
        margin-left: .75em;
      }

  </style>

</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg py-1">
        <div class="container">
            <a class="navbar-brand nav-link text-white" href="../homepage.php"><i class="bi bi-cart3"></i> BSU Cart</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#"> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"> About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
      <div class="main-container d-flex flex-column justify-content-center align-items-center m-3">
        <h3 class="mb-4 text-center">Create an Account</h3>
        <form action="../../api/auth/signup.php" method="POST" class="w-100">
          <input type="text" class="form-control mb-3" name="firstname" placeholder="First Name" value="<?= htmlspecialchars($prefill['firstname']) ?>"disabled>
          <input type="text" class="form-control mb-3" name="lastname" placeholder="Last Name" value="<?= htmlspecialchars($prefill['lastname']) ?>" disabled>
          <input type="text" class="form-control mb-3" name="srcode" placeholder="SR-Code" required>
          <input type="text" class="form-control mb-3" name="mobilenum" placeholder="Mobile Number (09xxxxxxxxx)" required>
          <input type="email" class="form-control mb-5" name="email" placeholder="Email" value="<?= htmlspecialchars($prefill['email']) ?>" disabled>
          <button type="submit" class="btn btn-danger w-100 mb-1">Sign Up</button>

        </form>
      </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>