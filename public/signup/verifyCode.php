<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Reset Password</title>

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
            <!-- <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#"> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"> About</a>
                    </li>
                </ul>
            </div> -->
        </div>
    </nav>

    <main>
        <div class="main-container d-flex flex-column justify-content-center align-items-center m-3">
            <h2 class="text-center mb-3">Enter Verification Code</h2>

            <p class="text-center small">
              We have sent a verification code to your email address & mobie number. Please enter the code below to verify your account.
            </p>


            <form action="createPassword.php" method="POST" class="w-100 m-3">
              <input type="text" class="form-control mb-4" placeholder="Verification code" name="verificationcode" id="verificationcode" required>
              <button type="submit" class="btn btn-danger w-100">Verify</button>
            </form>

            <p class="text-center small">
              Didn't receive the code? <a href="createPassword.php">Resend</a>
            </p>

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