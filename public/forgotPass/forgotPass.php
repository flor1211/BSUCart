<?php
  session_start();

    if (isset($_SESSION['forgotPassPAGE']) == true) {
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
            width: 500px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .back-link {
            text-decoration: none;
            color: black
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
            <h2 class="text-center mb-4">Forgot Password</h2>

            <form method="POST" class="w-100 m-3">
                <input type="email" class="form-control mb-4" placeholder="Email address" name="Email" id="email" required>
                <button type="submit" class="btn btn-danger w-100 mb-3" id="btnNext">NEXT</button>
            </form>

            <a href="../signIn.php" class="back-link">Back to Log In</a>
            
        </div>  
    </main>
    <!-- VERIFY MODALS -->
    <?php include 'verifyCode.php'; ?>
    

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>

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

        btnNext.disabled = true;
        const originalText = btnNext.innerHTML;
        btnNext.innerHTML = `
          <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          NEXT
        `;

        try {
          const checkResponse = await fetch('../../api/auth/forgotPass/checkEmail.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ email: emailInput })
          });

          const checkData = await checkResponse.json();

          if (!checkData.success) {
            alert(checkData.message || 'Email not found.');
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
        }
      });


      });
    </script>


</body>
</html>