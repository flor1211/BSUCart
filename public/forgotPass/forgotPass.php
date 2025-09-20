<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Sign In</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/signstyles.css">

    <style>
main {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 80px);
}

.main-container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    width: 400px;          /* responsive width */
    max-width: 700px;    /* cap so it won’t be too wide */
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.main-container h3 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 25px;
    color: #000;
}

.back-link {
    display: block;
    font-size: 14px;
    text-decoration: none;
    color: #000;
    font-weight: 500;
    margin-top: 5px;
}

.back-link:hover {
    text-decoration: underline;
}
    </style>

</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg py-1">
        <div class="container">
            <a class="navbar-brand nav-link text-white" href="../index.php"><i class="bi bi-cart3"></i> BSU Cart</a>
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
        <div class="main-container d-flex flex-column justify-content-center align-items-center">
            <h3 class="mb-4 text-center">Forgot Password</h3>
            <form action="login.php" method="POST" class="w-100">
                <input type="email" class="form-control mb-3" placeholder="Email address" name="Email" required>
                <button type="submit" class="btn btn-danger w-100 mb-3">NEXT</button>
                <a href="login.php" class="back-link">Back to Log In</a>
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