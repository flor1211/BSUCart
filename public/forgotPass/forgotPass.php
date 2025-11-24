<?php
/*
  session_start();

    if (isset($_SESSION['forgotPassPAGE']) == true) {
        header("Location: resetPass.php");
        exit();
    }
*/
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
    <div class="container">
        <a class="navbar-brand nav-link text-white" href="../homepage.php">
            <i class="bi bi-cart3"></i> BSU Cart
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#"> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#"> About</a></li>
            </ul>
        </div>
    </div>
</nav> -->

<div class="row vh-100 g-0">

    <!-- Left Image Section -->
    <div class="col-lg-6 position-relative d-none d-lg-block">
        <div class="bg-holder" style="background-image:url('/BSUCart/public/assets/images/bsu background.jpg');"></div>
    </div>

    <!-- Forgot Password Form Section -->
    <div class="col-lg-6">
        <div class="row align-items-center justify-content-center h-100 g-0 px-4 px-sm-0">
            <div class="col col-sm-6 col-lg-7 col-xl-6">

                <div class="text-center mb-5">
                    <h3 class="fw-bold">Forgot Password</h3>
                    <p class="text-secondary">Enter your email address to reset your password.</p>
                </div>

                <form method="POST">
                    <div class="input-group mb-4">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" 
                               class="form-control form-control-lg fs-6" 
                               placeholder="23-xxxxx@g.batstate-u.edu.ph" 
                               name="Email" 
                               id="email" 
                               required>
                    </div>

                    <button type="submit" class="btn btn-custom btn-lg w-100 mb-3" id="btnNext">
                        NEXT
                    </button>
                </form>

                <div class="text-center">
                    <small><a href="../signIn.php">Back to Log In</a></small>
                </div>

            </div>
        </div>
    </div>

</div>

    <!-- VERIFY MODALS -->
    <?php include 'verifyCode.php'; ?>
    

    <!-- FOOTER -->
    <!-- <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer> -->

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const verifyEmailBtn = document.getElementById('btnNext');

      verifyEmailBtn.addEventListener('click', async function() {
        const emailInput = document.querySelector('input[name="Email"]').value.trim();
        if (!emailInput) {
          alert('Please enter your email first.');
          return;
        }

        let click = 0;

        btnNext.disabled = true;
        const originalText = btnNext.innerHTML;
        btnNext.innerHTML = `
          <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          NEXT
        `;
        click = 1;

        if (click == 1){
            return;
        }

        try {
          const checkResponse = await fetch('../../api/auth/forgotPass/checkEmail.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ email: emailInput })
          });

          const checkData = await checkResponse.json();

          if (!checkData.success) {
            alert(checkData.message || 'Email not found.');
            click = 0;
            return;
          }

          const sendResponse = await fetch('../../api/auth/forgotPass/sendCode.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ type: 'email', value: emailInput })
          });

          const sendData = await sendResponse.json();

          if (sendData.success) {
            const emailModal = new bootstrap.Modal(document.getElementById('verifyEmailModal'));
            emailModal.show();

          } else {
            alert(sendData.message || 'Failed to send verification code. Please try again.');
          }
        } catch (error) {
            alert('Error verifying email. Please try again.');
            console.error(error);
        } finally {
            btnNext.disabled = false;
            btnNext.innerHTML = originalText;
            click = 0;
        }
      });


      });
    </script>


</body>
</html>