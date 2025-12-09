<?php

    session_start();
    require_once __DIR__ . '/../../config/helpers.php';

    if (isset($_SESSION['forgotPassPAGE'])) {
        header("Location: resetPass.php");
        exit();
    }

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

    <!-- <link rel="stylesheet" href="/bsucart/public/assets/css/signstyles.css"> -->

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    
    <style>
        body{
            font-family: 'Nunito Sans', sans-serif;
            background-color: #fff;
        }

        a {
            text-decoration: none;
            color: rgb(220, 53, 68);
            transition: color 0.3s ease;
        }

        a:hover {
            text-decoration: underline;
            color: rgb(220, 53, 68);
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
                               >
                    </div>

                    <button class="btn btn-custom btn-lg w-100 mb-3" id="btnNext">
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

        function sweetAlert(type, message, title = '') {
            const config = {
                icon: type,
                title: title || (type.charAt(0).toUpperCase() + type.slice(1)),
                text: message,
                showConfirmButton: true,
                confirmButtonColor: '#d33'
            };
            Swal.fire(config);
        }


    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const verifyEmailBtn = document.getElementById('btnNext');

        verifyEmailBtn.addEventListener('click', async function(e) {
            e.preventDefault();
            const emailInput = document.querySelector('input[name="Email"]').value.trim();
            if (!emailInput) {
                // alert('Please enter your email first.');
                notyfAlert('error', 'Pelase enter your email address first');
                return;
            }


            verifyEmailBtn.disabled = true;
            const originalText = verifyEmailBtn.innerHTML;
            verifyEmailBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                NEXT
            `;


            try {
                const checkResponse = await fetch('/bsucart/api/auth/forgotPass/checkEmail.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ email: emailInput })
                });

                const checkData = await checkResponse.json();

                if (!checkData.success) {
                    notyfAlert('error', checkData.message || 'Email not found.');
                    // alert(checkData.message || 'Email not found.');
                    return;
                }

                const sendResponse = await fetch('/bsucart/api/auth/forgotPass/sendCode.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ type: 'email', value: emailInput })
                });

                const sendData = await sendResponse.json();

                if (sendData.success) {
                    const emailModal = new bootstrap.Modal(document.getElementById('verifyEmailModal'));
                    emailModal.show();

                } else {
                    // alert(sendData.message || 'Failed to send verification code. Please try again.');
                    notyfAlert('error', sendData.message || 'Failed to send verification code. Please try again.');
                }
            } catch (error) {
                // alert('Error verifying email. Please try again.');
                notyfAlert('error', 'Error verifying email address. Please try again.');
                console.error(error);
            } finally {
                verifyEmailBtn.disabled = false;
                verifyEmailBtn.innerHTML = originalText;
            }
        });


        });
    </script>

    <?php include __DIR__ . '/../../config/alerts.php'; ?>
</body>
</html>