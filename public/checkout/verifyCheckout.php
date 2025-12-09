<?php
    session_start();

    // echo "<pre>";
    // print_r($_SESSION['code']);
    // echo "</pre>";


    if (!isset($_SESSION['message'])){
        $_SESSION['message'] = '';
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BSU Cart | Checkout</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

     <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/css/pages.css">

        <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Notyf -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>


</head>
<body>
  <!-- NAVBAR -->
  <?php include "../includes/topnavbar.php" ?>

    <main class="d-flex align-items-center" style="min-height: 80vh;">

        <div class="row justify-content-center m-0 w-100">
            <div class="col-md-6 col-lg-5">
                <div class="verification-box p-4 shadow-sm border rounded bg-white">
                    <h2 class="mb-3 text-center"><strong>Verification</strong></h2>
                    <p class="text-muted small text-center">
                    We've sent a verification code to your email address. Please enter the code below to verify your checkout.
                    </p>

                    <form action="../../api/checkout/verifyCheckout.php" method="POST" id="codeVerifyForm">
                        <div class="mb-3">
                            <label for="verificationCode" class="form-label">Verification Code</label>
                            <input type="text" class="form-control" id="verificationCode" name="verification_code"
                                maxlength="6" pattern="^[0-9]{6}$" placeholder="Enter 6-digit code" required>
                            <div class="invalid-feedback">Please enter a valid 6-digit code.</div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-danger w-50">Verify</button>
                        </div>
                    </form>

                    <p style="color: red"><?= $_SESSION['message']?></p>

                    <div class="mt-3 text-center">
                        <span class="small text-muted">Didn’t receive the code?</span><br>
                        <a id="resendCode" class="small" style="text-decoration: underline; color: black">Resend Code</a>
                        <small id="countdownText" class="d-block text-muted mt-1"></small>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script>
        const notyf = new Notyf({
            duration: 2000,
            position: {
                x: 'right',
                y: 'top'
            },
            ripple: true,
            dismissible: false
        });
    </script>

    <script>
        const resendBtn = document.getElementById("resendCode");
        const countdownText = document.getElementById("countdownText");
        const cooldownSeconds = 30; // cooldown 
        let countdownInterval = null;

        function startCountdown(remaining) {
            resendBtn.disabled = true;
            resendBtn.textContent = "Please wait...";
            countdownText.textContent = `You can resend in ${remaining}s`;

            localStorage.setItem("resendCooldownUntil", Date.now() + remaining * 1000);

            countdownInterval = setInterval(() => {
                remaining--;
                countdownText.textContent = `You can resend in ${remaining}s`;

                if (remaining <= 0) {
                clearInterval(countdownInterval);
                localStorage.removeItem("resendCooldownUntil");
                resendBtn.disabled = false;
                resendBtn.textContent = "Resend Code";
                countdownText.textContent = "";
                }
            }, 1000);
        }


        const cooldownUntil = localStorage.getItem("resendCooldownUntil");
        if (cooldownUntil && Date.now() < cooldownUntil) {
            const remaining = Math.ceil((cooldownUntil - Date.now()) / 1000);
            startCountdown(remaining);
        }


        resendBtn.addEventListener("click", () => {
            resendBtn.disabled = true;
            resendBtn.textContent = "Sending...";

            fetch("../../api/checkout/sendCode.php", {
                method: "POST"
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                notyf.success("A new verification code has been sent!");
                startCountdown(cooldownSeconds);
                } else {
                notyf.error("Failed to resend code: " + data.message);
                resendBtn.disabled = false;
                resendBtn.textContent = "Resend Code";
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "An error occured. Try again later!",
                    timer: 2000,
                    showConfirmButton: false
                });
                resendBtn.disabled = false;
                resendBtn.textContent = "Resend Code";
            });
        });
    </script>

    
    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>