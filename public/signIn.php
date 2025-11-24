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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Log In</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Boxicons & Bootstrap Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Nunito Sans', sans-serif;
            background-color: #fff;
        }

        a {
            text-decoration: none;
            color: rgb(220, 53, 680);
            transition: color 0.3s ease;
        }

        a:hover {
            text-decoration: underline;
            color: rgb(220, 53, 680);
        }

        .btn {
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn i {
            vertical-align: middle;
            margin-right: 6px;
        }

        .btn-custom {
            background-color: rgb(220, 53, 68);
            color: #fff;
            border: none;
        }

        .btn-custom:hover {
            background-color: rgb(200, 47, 61);
            color: #fff;
        }

        .btn-outline-custom {
            color: rgb(220, 53, 68);
            border: 2px solid rgb(220, 53, 68);
            background-color: #fff;
        }

        .btn-outline-custom:hover {
            background-color: rgba(220, 53, 68, 0.1);
            color: rgb(190, 43, 60);
            border-color: rgb(190, 43, 60);
        }

        .bg-holder {
            position: absolute;
            width: 100%;
            min-height: 100%;
            top: 0;
            left: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .divider-content-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 0 0.5rem;
            background-color: #fff;
            font-size: 0.8rem;
            font-weight: 500;
            color: #999;
        }

        .divider {
            margin: 2rem 0;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-right: 0;
            color: #555;
        }

        .form-control:focus {
            border-color: rgb(220, 53, 68);
            box-shadow: 0 0 0 0.1rem rgba(220, 53, 68, 0.25);
        }

        .text-center.mb-5 h3 {
            font-size: 1.8rem;
            color: rgb(220, 53, 68);
        }
    </style>

</head>
<body>

        <!-- NAVBAR -->
    <!-- <nav class="navbar navbar-expand-lg py-1">
        <div class="container bg-danger">
            <a class="navbar-brand nav-link text-white" href="../homepage.php"><i class="bi bi-cart3"></i> BSU Cart</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

        </div>
    </nav> -->

    <div class="row vh-100 g-0">

        <div class="col-lg-6 position-relative d-none d-lg-block">
            <div class="bg-holder" style="background-image:url('/bsucart/public/assets/images/bsu background.jpg')"></div>
        </div>


        <div class="col-lg-6">
            <div class="row align-items-center justify-content-center h-100 g-0 px-4 px-sm-0">
                <div class="col col-sm-6 col-lg-7 col-xl-6">

                    <div class="text-center mb-5">
                        <h3 class="fw-bold">Log In</h3>
                        <p class="text-secondary">Student</p>
                    </div>

                    <!-- <button class="btn btn-custom w-100 mb-3">
                        <i class='bi bi-google me-2 fs-5'></i>
                        Log in with Google
                    </button> -->

                    <a href="/bsucart/api/auth/googleSignIn.php" class="btn btn-custom w-100 mb-3" id="googleSignInBtn">
                        <i class='bi bi-google me-2 fs-5'></i>
                        Log In with Google
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="btnGoogleSpinner"></span>
                    </a>

                    <div class="position-relative">
                        <hr class="text-secondary-divider">
                        <div class="divider-content-center">or</div>
                    </div>

                    <form action="/bsucart/api/auth/login.php" method="POST">
                        <div class="input-group mb-3 pt-3">
                            <span class="input-group-text"><i class='bx bx-user'></i></span>
                            <input type="text" class="form-control form-control-lg fs-6" name="srcode" placeholder="SR Code" required>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-lock-alt'></i></span>
                            <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
                            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                    </span>
                        </div>

                        <div class="input-group mb-3 d-flex justify-content-end">
                            <!-- <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="formCheck">
                                <label for="formCheck" class="form-check-label text-secondary"><small>Remember me</small></label>
                            </div> -->
                            <div><small><a href="/bsucart/public/forgotpass/forgotpass.php">Forgot Password?</a></small></div>
                        </div>

                        <button type="submit" class="btn btn-custom btn-lg w-100 mb-3" id="loginBtn">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
                            <span id="btnText">LOGIN</span>
                        </button>
                    </form>

                    <div class="text-center">
                        <small>Don't have an account? <a href="/bsucart/public/signup.php">Sign Up</a></small>
                    </div>

                    <div class="text-center <?php if($message != null) echo 'mb-3' ?>">
                        <p class="text-center small" style="color:red;">
                            <?= htmlspecialchars($message) ?>
                        </p>
                    </div>

                    
                </div>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <!-- <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer> -->

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            const loginBtn = document.getElementById('loginBtn');
            const btnSpinner = document.getElementById('btnSpinner');
            loginBtn.disabled = false;

            btnSpinner.classList.add('d-none');

            if (btnSpinner.classList.contains('d-none')){
                console.log("hi");
            }

        });
    </script>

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
            // loginBtn.disabled = true;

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
