<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>BSU Cart | Product</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

     <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/signstyles.css">
    <link rel="stylesheet" href="assets/css/pages.css">

    <style> 
      body {
        font-family: 'Poppins', sans-serif;
        background: #f8f9fa;
        margin: 0;
      }

      .navbar {
        background: #b10000;
      }
      .navbar-brand {
        font-weight: 700;
        font-size: 1.4rem;
      }
      .navbar .nav-link {
        color: #fff !important;
        font-weight: 500;
      }

      main {
        padding: 30px 0;
      }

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

      .section-card h5 i {
        font-size: 3.3rem;
        color: #b10000;
      }

      /* Input fields smaller */
      .form-control {
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 0.9rem;
        width: 450px;
        max-width: 500px;
      }

      /* Add spacing inside the My Account section */
      .section-card.account-section {
        padding: 30px 90px;
      }

      /* Optional: space between label and input */
      .section-card.account-section .form-control {
        margin-bottom: 15px;
      }

      /* Orders */
      .order-box {
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
        background: #fff;
      }

      .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1rem;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
      }

      .order-header strong {
        font-weight: 600;
      }

      .order-header .status {
        font-weight: 600;
        color: #b10000;
      }

      .order-item {
        display: flex;
        gap: 15px;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
      }
      .order-item img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #ddd;
      }
      .order-item:last-child {
        border-bottom: none;
      }

      .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
      }
      .order-footer .total {
        font-weight: 600;
        color: #b10000;
        font-size: 1.1rem;
      }

      .btn-red {
        background: #b10000;
        color: #fff;
        border-radius: 30px;
        font-weight: 600;
        padding: 8px 18px;
        border: none;
        transition: 0.3s;
        text-decoration: none;
      }
      .btn-red:hover {
        background: #8a0000;
      }

      footer {
        background: #b10000;
        color: #fff;
        padding: 15px;
        text-ali
    }
    
    </style>

</head>
<body>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>

    <main>
    <div class="container">

      <!-- Profile Section -->
      <div class="section-card account-section">
        <h5><i class="bi bi-person-circle"></i> My Account</h5>
        <form class="row g-3">
          <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Mobile Number</label>
            <input type="text" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email Account</label>
            <input type="email" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">SR-Code</label>
            <input type="text" class="form-control">
          </div>
        </form>
      </div>

      <!-- Orders Section -->
      <div class="section-card">
        <h5><i class="bi bi-bag"></i> My Orders</h5>

        <!-- Order -->
        <div class="order-box">
          <!-- Order header -->
          <div class="order-header">
            <div><strong>Order #1615416515165161</strong></div>
            <div class="status">Ready for Pick up</div>
          </div>

          <!-- Items -->
          <div class="order-item">
            <img src="assets/images/CollegeBlouse.jpg" alt="College Blouse">
            <div>
              <strong>College Blouse</strong><br>
              <small>Uniform & Textile</small><br>
              <small>Size: S</small><br>
              <small>Qty: 1</small>
            </div>
          </div>
          <div class="order-item">
            <img src="assets/images/LaceBallpen.jpg" alt="Lace Ballpen">
            <div>
              <strong>Lace Ballpen</strong><br>
              <small>Accessories</small><br>
              <small>Qty: 2</small>
            </div>
          </div>

          <!-- Footer -->
          <div class="order-footer">
            <span class="total">₱1,200.00</span>
            <a href="order-details.php" class="btn-red">View Details</a>
          </div>
        </div>
      </div>
    </div>
  </main>

    <!-- Botton Navbar -->
    <?php include "includes/botnavbar.php" ?>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>


    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


</body>
</html>