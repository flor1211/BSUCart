<?php

    session_start();

    require_once __DIR__ . '/../config/helpers.php';
    require_once __DIR__  . '/../controllers/AuthController.php';


    // echo "<pre>";
    // print_r($_SESSION['google_signUp']);
    // echo "</pre>";

    // $message = $_SESSION['message'] ?? "";
    // unset($_SESSION['message']);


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

    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/bsucart/public/assets/css/signstyles.css">

        <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        <div class="container">
            <a class="navbar-brand nav-link text-white" href="../homepage.php"><i class="bi bi-cart3"></i> BSU Cart</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

        </div>
    </nav> -->

 <div class="row vh-100 g-0">

    <!-- Left Image Section -->
    <div class="col-lg-6 position-relative d-none d-lg-block">
        <div class="bg-holder" style="background-image:url('/bsucart/public/assets/images/bsu background.jpg')"></div>
    </div>
    <!-- Signup Form Section -->
    <div class="col-lg-6">
        <div class="row align-items-center justify-content-center h-100 g-0 px-4 px-sm-0">
            <div class="col col-sm-6 col-lg-7 col-xl-6">

                <div class="text-center mb-5">
                    <h3 class="fw-bold">Create an Account</h3>
                    <p class="text-secondary">Get started by creating your account.</p>
                </div>

                <?php if (empty($_SESSION['google_signUp'])){ ?>
                  <div class="mb-3">
                    <a href="/bsucart/api/auth/googleSignUp.php" class="btn btn-custom w-100 mb-3 fs-" id="googleSignInBtn">
                        <i class='bi bi-google me-2 fs-5'></i>
                        Sign Up with Google
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="btnGoogleSpinner"></span>
                    </a>
                  </div>

                    <!-- <div class="text-center <?php if($message != null) echo 'mb-3' ?>">
                        <p class="text-center small" style="color:red;">
                            </?= htmlspecialchars($message) ?>
                        </p>
                    </div> -->

                  <div class="text-center">
                      <small>Already have an account? <a href="signIn.php">Log In</a></small>
                  </div>
                <?php } else if (!empty($_SESSION['google_signUp'])){ ?>
                    <form action="/bsucart/api/auth/signup.php" method="POST">
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-user'></i></span>
                            <input type="text" class="form-control" name="firstname" placeholder="First Name" value="<?= htmlspecialchars($_SESSION['google_signUp']['firstname']) ?>" readonly>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-user'></i></span>
                            <input type="text" class="form-control" name="lastname" placeholder="Last Name" value="<?= htmlspecialchars($_SESSION['google_signUp']['lastname']) ?>" readonly>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-envelope'></i></span>
                            <input type="email" class="form-control" name="email" placeholder="Email" value="<?= htmlspecialchars($_SESSION['google_signUp']['email']) ?>" readonly>
                        </div>

                        <div class="divider my-4 position-relative">
                            <hr class="text-secondary-divider">
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-id-card'></i></span>
                            <input type="text" class="form-control" name="srcode" placeholder="SR-Code (23-xxxxx)" required>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-phone'></i></span>
                            <input type="text" class="form-control" id="mobilenum" name="mobilenum" max-length="10" placeholder="Mobile Number (9xxxxxxxxx)" 
                                value="<?= htmlspecialchars($_SESSION['mobile'] ?? '') ?>"
                                <?= (isset($_SESSION['mobile_verified']) && $_SESSION['mobile_verified']) ? 'readonly' : '' ?>
                                required>
                            <button class="btn btn-outline-danger" id="verifyMobilebtn" type="button" style="<?= (isset($_SESSION['mobile_verified']) && $_SESSION['mobile_verified']) ? 'display:none;' : '' ?>">Verify
                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="verifySpinner"></span> 
                            </button>
                        </div>

                        <div class="divider my-4 position-relative">
                            <hr class="text-secondary-divider">
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-lock-alt'></i></span>
                            <input type="password" class="form-control" placeholder="Enter Password" name="password" id="Password" required>
                            <span class="input-group-text" id="toggleNewPassword" style="cursor: pointer;">
                                <i class="bi bi-eye" id="toggleNewIcon"></i>
                            </span>
                        </div>

                        <div class="input-group mb-4">
                            <span class="input-group-text"><i class='bx bx-lock-alt'></i></span>
                            <input type="password" class="form-control" placeholder="Confirm Password" name="confirmpassword" id="confirmPassword" required>
                            <span class="input-group-text" id="toggleConfirmPassword" style="cursor: pointer;">
                                <i class="bi bi-eye" id="toggleConfirmIcon"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn btn-custom btn-lg w-100 mb-3" id="signUpBtn">
                            <span id="signUpText">Register</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="signUpSpinner"></span>
                        </button>

                        <div class="text-center mt-2">
                            <small>
                                <a href="/bsucart/public/signIn.php" class="fw-semibold">
                                    Cancel Registration
                                </a>
                            </small>
                        </div>  

                    </form>
                <?php } ?>

            </div>
        </div>


    </div>

</div>

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        const notyf = new Notyf({
            duration: 3500,
            position: {
                x: 'right',
                y: 'top',
            },
            ripple: true,
            dismissible: false
        });

        function notyfAlert(type, message) {
            if (type === "success") {
                notyf.success(message);
            } else if (type === "error") {
                notyf.error(message);
            } else {
                notyf.open({
                    type: type,
                    message: message
                });
            }
        }
    </script>

    <script>
        // New Password toggle
        const toggleNewPassword = document.querySelector("#toggleNewPassword");
        const newPasswordInput = document.querySelector("#Password");
        const toggleNewIcon = document.querySelector("#toggleNewIcon");

        toggleNewPassword.addEventListener("click", () => {
            const type = newPasswordInput.getAttribute("type") === "password" ? "text" : "password";
            newPasswordInput.setAttribute("type", type);

            toggleNewIcon.classList.toggle("bi-eye");
            toggleNewIcon.classList.toggle("bi-eye-slash");
        });

        // Confirm Password toggle
        const toggleConfirmPassword = document.querySelector("#toggleConfirmPassword");
        const confirmPasswordInput = document.querySelector("#confirmPassword");
        const toggleConfirmIcon = document.querySelector("#toggleConfirmIcon");

        toggleConfirmPassword.addEventListener("click", () => {
            const type = confirmPasswordInput.getAttribute("type") === "password" ? "text" : "password";
            confirmPasswordInput.setAttribute("type", type);

            toggleConfirmIcon.classList.toggle("bi-eye");
            toggleConfirmIcon.classList.toggle("bi-eye-slash");
        });
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const verifyMobileBtn = document.getElementById('verifyMobilebtn');
        const verifySpinner = document.getElementById('verifySpinner');

        verifyMobileBtn.addEventListener('click', async function() {
            const mobileInput = document.getElementById('mobilenum').value.trim();
            if (!mobileInput) {
                notyfAlert("error", "Please enter your mobile number first.");
                return;
            }

            if (!/^9\d{9}$/.test(mobileInput)) {
                notyfAlert("error", "Invalid mobile number.");
                return;
            }

            verifyMobileBtn.disabled = true;
            verifySpinner.classList.remove('d-none');

            try {
                    const checkMobile = await fetch('/bsucart/api/auth/signup/checkMobile.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ mobile: mobileInput })
                    });

                    const check = await checkMobile.json();

                    if (check.success) {

                        try {
                            const response = await fetch('../api/auth/signup/sendCode.php', {
                                method: 'POST',
                                headers: {'Content-Type': 'application/json'},
                                body: JSON.stringify({ type: 'mobile', value: mobileInput })
                            });

                            const data = await response.json();

                            if (data.success) {
                                const mobileModal = new bootstrap.Modal(document.getElementById('verifyMobileModal'));
                                mobileModal.show();
                                verifySpinner.classList.add('d-none');
                                verifyMobileBtn.disabled = false;
                            } else {
                                notyfAlert("error", data.message || 'Failed to send verification code. Please try again.');
                            }
                        } catch (error) {
                            notyfAlert("error", 'Error sending verification code. Please try again.');
                            verifySpinner.classList.add('d-none');
                            verifyMobileBtn.disabled = false;
                        }

                    } else {
                        notyfAlert("error", check.message || 'Mobile number already used. Try another one');4
                        verifySpinner.classList.add('d-none');
                        verifyMobileBtn.disabled = false;
                    }


            } catch (error) {
                notyfAlert("error", 'Error verifying mobile number. Try again!');
                verifySpinner.classList.add('d-none');
                verifyMobileBtn.disabled = false;
                console.error(error);
            }


        });
      });
    </script>

    <?php include 'signup/verifyMobile.php'; ?>
    <?php require_once __DIR__ . '/../config/alerts.php'; ?>
</body>
</html>