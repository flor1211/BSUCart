<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Sign Up</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/signstyles.css">

    <style> 
     body {
    background: url('your-bg-image.jpg') no-repeat center center/cover;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px 10px;
  }

  .main-container {
    background: #fff;
    max-width: 400px;
    width: 100%;
    padding: 15px 20px;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    text-align: center;
  }

  .main-container h2 {
    margin-bottom: 12px;
    font-size: 22px;
    font-weight: bold;
    color: #333;
  }

  .main-container input {
    width: 100%;
    padding: 8px;
    margin: 4px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 13px;
  }

  /* ✅ Input with VERIFY link */
  .input-group {
    display: flex;
    align-items: center;
    margin: 6px 0;
  }

  .input-group input {
    flex: 1;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 13px;
  }

  .verify-btn {
  background: none;
  border: none;
  color: #007bff; /* blue */
  font-size: 12px;
  font-weight: bold;
  cursor: pointer;
  margin-left: 15px;  /* ⬅️ added more space before VERIFY */
  padding: 0;
}

.verify-btn:hover {
  text-decoration: underline;
}
  .login-text {
    font-size: 13px;
    margin: 6px 0;
  }
  .login-text a {
    color: #0056b3;
    text-decoration: none;
  }
  .login-text a:hover {
    text-decoration: underline;
  }

  .divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 10px 0;
  }
  .divider::before,
  .divider::after {
    content: "";
    flex: 1;
    border-bottom: 1px solid #ccc;
  }
  .divider span {
    margin: 0 10px;
    font-size: 12px;
    color: #666;
  }

  .google-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 20px;
    font-size: 13px;
    background: white;
    cursor: pointer;
    transition: background 0.3s ease;
  }
  .google-btn:hover {
    background: #f5f5f5;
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
        <div class="main-container my-5">
            <h2>Create Account</h2>
      <form>
        <input type="text" placeholder="First Name" required>
        <input type="text" placeholder="Last Name" required>
        <input type="text" placeholder="Sr-code" required>

        <!-- ✅ Mobile with VERIFY text -->
        <div class="input-group">
          <input type="text" placeholder="Mobile Number" required>
          <button type="button" class="verify-btn">VERIFY</button>
        </div>

        <!-- ✅ Email with VERIFY text -->
        <div class="input-group">
          <input type="email" placeholder="Email" required>
          <button type="button" class="verify-btn">VERIFY</button>
        </div>

        <button type="submit" class="btn btn-danger w-100 mb-3">SIGN UP</button>
      </form>

      <div class="login-text">
        Already have an account? <a href="#">Log in</a>
      </div>

      <div class="divider"><span>or</span></div>
 
      <button class="google-btn">
       <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" width="20" class="me-2">
                Continue with Google

      </button>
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