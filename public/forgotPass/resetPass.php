<?php

  session_start();

    if (!isset($_SESSION['forgotPassPAGE']) == true) {
        header("Location: ../signIn.php");
        exit();
    }


  echo "<pre>";
  print_r($_SESSION);
  echo "</pre>";

?>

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
            <h2 class="mb-3 text-center">New Password</h2>

            <form id="resetPasswordForm" method="POST" class="w-100 m-3">

              <div class="input-group mb-3">
                <input type="password" class="form-control" placeholder="Enter New Password" name="newpassword" id="newPassword" required>
                <span class="input-group-text" id="toggleNewPassword" style="cursor: pointer;">
                  <i class="bi bi-eye" id="toggleNewIcon"></i>
                </span>
              </div>

              <div class="input-group mb-4">
                <input type="password" class="form-control" placeholder="Confirm Password" name="confirmpassword" id="confirmPassword" required>
                <span class="input-group-text" id="toggleConfirmPassword" style="cursor: pointer;">
                  <i class="bi bi-eye" id="toggleConfirmIcon"></i>
                </span>
              </div>

              <button type="submit" id="resetBtn" class="btn btn-danger w-100 mb-2">Save Password</button>

            </form>

            <p id="resetPasswordError" style="color: red"></p>


        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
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
            alert("Password reset successfully!");
            window.location.href = "../signIn.php";
          } else {
            errorEl.textContent = data.message || "Failed to reset password.";
          }
        } catch (err) {
          console.error(err);
          errorEl.textContent = "Error resetting password. Please try again.";
        } finally {
          resetBtn.disabled = false;
          resetBtn.innerHTML = "Save Password";
        }
      });
    </script>


</body>
</html>