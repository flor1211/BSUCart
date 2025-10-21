<?php
    session_start();

    echo "<pre>";
    print_r ($_SESSION);
    echo "</pre>";

    if (!isset($_SESSION['user_id'])) {
        header("Location: signIn.php");
        exit();
    }

    require_once __DIR__ . '/../controllers/UserController.php';
    
    $userController = new UserController();

    $userID = $_SESSION['user_id'];

    $profile = $userController->fetchUserProfile($userID);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | My Account</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/pages.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
    }
    
    main { padding: 30px 0; }
    .navbar { background: #b10000; }
    .navbar-brand { font-weight: 700; font-size: 1.4rem; }
    .navbar .nav-link { color: #fff !important; font-weight: 500; }
    .section-card {
      background: #fff;
      border-radius: 12px;
      padding: 30px;
      margin-bottom: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      position: relative;
      z-index: 1;
    }

    .section-card h5 {
      font-weight: 700;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 1.3rem;
    }
    .section-card h5 i { font-size: 3.3rem; color: #b10000; }
    .form-control {
      border-radius: 6px;
      padding: 6px 12px;
      font-size: 0.9rem;
      width: 100%;
      max-width: 100%;
    }
    .section-card.account-section { padding: 30px; }
    .section-card.account-section form {
      padding: 50px;              
      background: #fff;
      border: 1px solid #fff;
      border-radius: 8px;
    }
    .section-card.account-section label {
      display: block;
      font-weight: 500;
      margin: 12px 0 5px;
    }
    .section-card.account-section .form-control {
      margin-bottom: 12px;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 0.9rem;
    }
    .profile-header {
      justify-content: space-between;
      align-items: center;
      display: flex;
      padding: 12px 16px;
      background: #fff;
      border-bottom: 1px solid #ccc;
      position: relative;
    }
    .profile-header strong {
      font-weight: 600;
      background: #fff;
      padding: 0 6px;
      position: relative;
      top: 4px;
    }

    .profile-item form label.form-label {
      font-weight: 400 !important;
      font-size: 0.9rem;
    }
    .order-box, .profile-box {
      border: 1px solid #999;
      border-radius: 8px;
      padding: 0;
      margin-bottom: 20px;
      background: #fff;
      overflow: hidden;
    }
    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px;
      font-size: 0.95rem;
      border-bottom: 1px solid #ccc;
      background: #fff;
    }
    .order-header strong { font-weight: 600; }
    .status-pill {
      padding: 5px 12px;
      font-size: 0.8rem;
      border-radius: 20px;
      font-weight: 600;
      color: #fff;
      white-space: nowrap;
    }
    .status-ready { background: #28a745; }
    .status-completed { background: #ffc107; color: #000; }
    .order-item {
      display: flex;
      gap: 12px;
      align-items: center;
      padding: 25px;
      border-bottom: 1px solid #ddd;
    }
    .order-item img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #ddd;
      flex-shrink: 0;
    }
    .order-item:last-child { border-bottom: none; }
    .order-item strong { font-size: 1.05rem; }
    .order-item small { display: block; font-size: 0.9rem; color: #555; }
    .order-footer {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      padding: 12px 15px;
      border-top: 1px solid #ccc;
      background: #fff;
    }
    .order-footer .total {
      font-weight: 600;
      color: #000;
      font-size: 0.95rem;
    }
    .cart-section .order-item {
      display: flex !important;
      flex-direction: row !important;
      flex-wrap: nowrap;
      align-items: center;
      gap: 16px;
      padding: 20px;
    }
    .cart-section .order-item > div { flex: 1; }
    .cart-section .order-item img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #ddd;
      flex-shrink: 0;
    }
    .cart-section .order-header { flex-wrap: nowrap; }
    .cart-section .order-footer { justify-content: flex-end; padding: 12px 15px; }
    @media (max-width: 992px) {
      .cart-section .order-item { padding: 18px; gap: 14px; }
      .cart-section .order-item img { width: 100px; height: 100px; }
      .cart-section .order-item strong { font-size: 0.98rem; }
      .cart-section .order-item small { font-size: 0.85rem; }
      .cart-section .order-footer .total { font-size: 0.92rem; }
      .cart-section .order-header { font-size: 0.95rem; }
      .cart-section .status-pill { padding: 5px 10px; }
    }
    @media (max-width: 768px) {
      .cart-section .order-item { padding: 12px; gap: 10px; }
      .cart-section .order-item img { width: 80px; height: 80px; }
      .cart-section .order-item strong { font-size: 0.9rem; }
      .cart-section .order-item small { font-size: 0.78rem; }
      .cart-section .order-footer .total { font-size: 0.9rem; }
      .cart-section .status-pill { font-size: 0.72rem; padding: 4px 8px; }
    }
    @media (max-width: 480px) {
      .cart-section .order-item { padding: 10px; gap: 8px; }
      .cart-section .order-item img { width: 60px; height: 60px; }
      .cart-section .order-item strong { font-size: 0.82rem; }
      .cart-section .order-item small { font-size: 0.72rem; }
      .cart-section .order-footer .total { font-size: 0.82rem; }
      .cart-section .status-pill { font-size: 0.68rem; padding: 3px 6px; }
    }
    .footer { background: #ffffff !important; color: #000; padding: 15px; }
  </style>
</head>
<body>
  <?php include "includes/topnavbar.php" ?>
  <main>
    <div class="container">
      <div class="section-card account-section">
        <h5><i class="bi bi-person-circle"></i> My Account</h5>
        <div class="profile-box">
          <div class="profile-header">
            <strong>PROFILE INFORMATION</strong>
            <span class="ms-auto">
             <button class="btn btn-sm btn-danger"> <i class="bi bi-person"></i> Edit Profile</button>
          </div>
          <div class="profile-item" style="flex-direction: column; align-items: stretch;">
            <form class="row g-3 w-100">
              <div class="col-md-6" style="margin: 0;">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($profile['data']['profile_firstname'])?>" disabled>
              </div>
              <div class="col-md-6" style="margin: 0;">
                <label class="form-label">Last Name</label> 
                <input type="text" class="form-control" value= "<?= htmlspecialchars($profile['data']['profile_lastname'])?>" disabled>
              </div>
              <div class="col-md-6" style="margin: 0;">
                <label class="form-label">Mobile Number</label>
                <input type="text" class="form-control" value= "<?= htmlspecialchars($profile['data']['profile_number'])?>" disabled>
              </div>
              <div class="col-md-6" style="margin: 0;">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value= "<?= htmlspecialchars($profile['data']['user_email'])?>" disabled>
              </div>
              <div class="col-md-6" style="margin: 0;">
                <label class="form-label">SR-Code</label>
                <input type="text" class="form-control" value= "<?= htmlspecialchars($profile['data']['profile_srcode'])?>" disabled>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="section-card">
        <h5><i class="bi bi-bag"></i> My Orders</h5>
        <div class="order-box">
          <div class="order-header">
            <div><strong>Order #264813672</strong></div>
            <div class="status-pill status-ready">Ready to Pick Up</div>
          </div>
          <div class="order-item">
            <img src="assets/images/CollegeBlouse.jpg" alt="College Blouse">
            <div>
              <strong>Women’s Classic Fit College Uniform Blouse in Premium Cotton Fabric</strong>
              <small>Color: Classic White &nbsp; Size: Medium</small>
              <small>₱380.00</small>
            </div>
          </div>
          <div class="order-item">
            <img src="assets/images/id_lace.jpg" alt="ID Lace">
            <div>
              <strong>BatStateU ID Lace</strong>
              <small>Type: Version 1</small>
              <small>₱60.00</small>
            </div>
          </div>
          <div class="order-footer">
            <span class="total">Total: ₱440.00</span>
          </div>
        </div>
        <div class="order-box">
          <div class="order-header">
            <div><strong>Order #264813165</strong></div>
            <div class="status-pill status-completed">Completed</div>
          </div>
          <div class="order-item">
            <img src="assets/images/pins.jpg" alt="Pin">
            <div>
              <strong>BatStateU Pin</strong>
              <small>Type: Version 2</small>
              <small>₱65.00</small>
            </div>
          </div>
          <div class="order-footer">
            <span class="total">Total: ₱65.00</span>
          </div>
        </div>
      </div>
    </div>
  </main>
  <?php include "includes/botnavbar.php" ?>
  <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
    <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
