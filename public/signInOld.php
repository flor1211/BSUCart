    <?php
    
    session_start();

    // echo "<pre>";
    // print_r ($_SESSION);
    // echo "</pre>";

    $message = $_SESSION['message'] ?? null;

    session_unset();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Sign In</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/signstyles.css">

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
        width: 400px;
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
            <a class="navbar-brand nav-link text-white" href="homepage.php"><i class="bi bi-cart3"></i> BSU Cart</a>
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
            <h3 class="mb-4 text-center">Login</h3>
        
            <form action="../api/auth/login.php" method="POST" class="w-100">
                <input type="text" class="form-control mb-3" placeholder="SR-Code " name="srcode" required>
                <!-- <input type="password" class="form-control mb-2" placeholder="Password" name="password" required> -->
                <div class="input-group mb-4">
                <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
                    <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                    <i class="bi bi-eye" id="toggleIcon"></i>
                    </span>
                </div>

                <a href="forgotPass/forgotPass.php" class="d-block text-end mb-3 small text-primary">
                    Forgot your password?
                </a>

                <button type="submit" class="btn btn-danger w-100 mb-1" id="loginBtn">
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
                    <span id="btnText">LOGIN</span>
                </button>

                <div class="divider my-3">
                <span>OR</span>
                </div>

                <a href="../api/auth/googleSignIn.php" class="btn btn-light w-100 border d-flex align-items-center justify-content-center mb-3" id="googleSignInBtn">
                    <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" width="20" class="me-2">
                    Log In with Google
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="btnGoogleSpinner"></span>
                </a>

            </form>
        
            <p class="text-center mt-2 small">
                Don't have an account? <a href="signUp.php">Sign Up</a>
            </p>
            
            <p class="text-center small" style="color:red;">
                <?= htmlspecialchars($message) ?>
            </p>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script>

        const togglePassword = document.querySelector("#togglePassword");
        const passwordInput = document.querySelector("#password");
        const toggleIcon = document.querySelector("#toggleIcon");

        togglePassword.addEventListener("click", () => {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);

            toggleIcon.classList.toggle("bi-eye");
            toggleIcon.classList.toggle("bi-eye-slash");
        });

    </script>

    <script>
        const form = document.querySelector('form');
        const loginBtn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');

        form.addEventListener('submit', () => {
            // Disable button to prevent multiple clicks
            loginBtn.disabled = true;
            
            // btnText.classList.add('d-none');
            btnSpinner.classList.remove('d-none');
        });


        // const googleBtn = document.getElementById('googleSignInBtn');
        // const googleSpinner = document.getElementById('btnGoogleSpinner');

        // googleBtn.onclick = function() {
        //     googleBtn.disabled = true;
        //     console.log('hey');
        //     googelBtn.style.backgroundColor = 'red';
        //     // googleSpinner.classlist.remove('d-none');
        // };

    </script>


</body>
</html>