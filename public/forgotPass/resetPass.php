<?php


    session_start();

    if (!isset($_SESSION['forgotPassPAGE']) == true) {
        header("Location: ../signIn.php");
        exit();
    }

    $message = $_SESSION['message'] ?? null;


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Change Password</title>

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
                        <h3 class="fw-bold">Create New Password</h3>
                        <p class="text-secondary">Enter new password</p>
                    </div>

                    <!-- <button class="btn btn-custom w-100 mb-3">
                        <i class='bi bi-google me-2 fs-5'></i>
                        Log in with Google
                    </button> -->

                    <form id="resetPasswordForm" method="POST">

                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class='bx bx-lock-alt'></i></span>
                                <input type="password" class="form-control" placeholder="New Password" name="newpassword" id="newPassword" required>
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

                        <button type="submit" class="btn btn-custom btn-lg w-100 mb-3" id="resetBtn">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
                            <span id="btnText">Save Password</span>
                        </button>
                    </form>

                    <div class="text-center <?php if($message != null) echo 'mb-3' ?>">
                        <p id="resetPasswordError" class="text-center small" style="color:red;">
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
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    <script>
      
        // New Password toggle
        const toggleNewPassword = document.querySelector("#toggleNewPassword");
        const newPasswordInput = document.querySelector("#newPassword");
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
      const resetForm = document.getElementById("resetPasswordForm");
      const resetBtn = document.getElementById("resetBtn");
      const errorEl = document.getElementById("resetPasswordError");

      resetForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        errorEl.textContent = "";

        const newPassword = document.getElementById("newPassword").value.trim();
        const confirmPassword = document.getElementById("confirmPassword").value.trim();

        if (newPassword !== confirmPassword) {
          errorEl.textContent = "Passwords do not match.";
          return;
        }

        // Show loading spinner in button
        resetBtn.disabled = true;
        resetBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...`;

        try {
          const response = await fetch("../../api/auth/forgotPass/resetPass.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ newpass: newPassword })
          });

          const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Reset Password',
                    text: 'Password reset successfully!',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = "/bsucart/public/signIn.php";
                });

            } else {
                errorEl.textContent = data.message || "Failed to reset password.";
            }
        } catch (err) {
          console.error(err);
                Swal.fire({
                    icon: 'success',
                    title: 'Error',
                    text: 'Error resetting password. Please try again.',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
        } finally {
          resetBtn.disabled = false;
          resetBtn.innerHTML = "Save Password";
        }
      });
    </script>


</body>
</html>
