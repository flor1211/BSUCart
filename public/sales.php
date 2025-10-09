<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusCart | Sales Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
   
   <style>
    html, body {
      height: 100%;
    }
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      background-color: #fff;
      margin: 0;
      padding: 0;
    }
    main {
      flex: 1;
    }

    /* Navbar */
    .navbar {
      background-color: #b10000;
    }
    .navbar-brand {
      color: #fff;
      font-weight: 700;
      font-size: 1.5rem;
    }
    .navbar-brand:hover {
      color: #fff;
    }
    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 500;
    }

    /* Summary Cards */
    .stat-card {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      text-align: left;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    .stat-card h4 {
      font-weight: 700;
      margin-bottom: 8px;
    }
    .stat-card small {
      color: gray;
    }
    .growth {
      font-size: 0.9rem;
      font-weight: 500;
    }

    .chart-box {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      height: 100%;
    }
    .chart-box h5 {
      font-weight: 700;
    }

    /* Info Boxes */
    .info-box {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    .info-box h5 {
      font-weight: bold;
      margin-bottom: 15px;
    }

    /* Product images in Top Products */
    .product-img {
      width: 50px;
      height: 50px;
      border-radius: 8px;
      object-fit: cover;
      margin-right: 10px;
    }

    /* Footer */
    .footer {
      background: #ffffff !important;
      color: #000;
      padding: 15px;
      text-align: center;
      margin-top: 30px;
    }

    /* Chart Placeholder */
    .chart-placeholder {
      height: 350px;
      background: repeating-linear-gradient(
        45deg,
        #f1f1f1,
        #f1f1f1 10px,
        #fafafa 10px,
        #fafafa 20px
      );
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #aaa;
      font-weight: 500;
    }

    .view-more-btn {
      background-color: #b10000;
      color: #fff;
      border: none;
      padding: 2px 10px;
      border-radius: 6px;
      font-weight: 500;
      text-decoration: none;
      transition: all 0.3s ease;
      display: inline-block;
    }

    .view-more-btn:hover {
      background-color: #fff;
      color: #b10000;
      border: 2px solid #b10000;
      transform: scale(1.05);
    }

    .cart-actions .btn:hover {
      background: #fff;
      color: rgb(220, 53, 69);
      border: 1px solid rgb(220, 53, 69);
    }

    @media (max-width: 768px) {
      .stat-card { text-align: center; }
      .chart-placeholder { height: 220px; }
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>

  <!-- Main Dashboard -->
  <main class="container my-4 flex-grow-1">
    <h2 class="mb-4"><strong>Sales Dashboard</strong></h2>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card border-start border-4 border-success">
          <h4>$23,569.00</h4>
          <small>REVENUE</small>
          <div class="growth text-success mt-1"><i class="bi bi-arrow-up"></i> 12.5%</div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card border-start border-4 border-primary">
          <h4>3,435</h4>
          <small>SALES</small>
          <div class="growth text-success mt-1"><i class="bi bi-arrow-up"></i> 8.2%</div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card border-start border-4 border-info">
          <h4>1,245</h4>
          <small>CUSTOMERS</small>
          <div class="growth text-success mt-1"><i class="bi bi-arrow-up"></i> 5.7%</div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card border-start border-4 border-danger">
          <h4>47.0%</h4>
          <small>BOUNCE RATE</small>
          <div class="growth text-danger mt-1"><i class="bi bi-arrow-down"></i> 2.1%</div>
        </div>
      </div>
    </div>

    <!-- Sales Overview and Traffic Sources -->
    <div class="row g-3 mb-4">
      <div class="col-lg-8 col-md-12">
        <div class="chart-box">
          <h5>Sales Overview</h5>
          <div class="chart-placeholder">[Sales Chart Placeholder]</div>
        </div>
      </div>
      <div class="col-lg-4 col-md-12">
        <div class="chart-box">
          <h5>Traffic Sources</h5>
          <div class="chart-placeholder">[Donut Chart Placeholder]</div>
        </div>
      </div>
    </div>

    <!-- Recent Activity + Top Products Row -->
<div class="row g-3 align-items-stretch">
  <!-- Recent Activity (30%) -->
  <div class="col-lg-4 col-md-12">
    <div class="info-box h-100">
      <h5>Recent Activity</h5>
      <ul class="list-group">
        <li class="list-group-item d-flex align-items-start">
          <i class="bi bi-bag-check text-success me-3 fs-3"></i>
          <div>
            <div>New order received</div>
            <small class="text-muted">2 minutes ago</small>
          </div>
        </li>
        <li class="list-group-item d-flex align-items-start">
          <i class="bi bi-person-plus text-primary me-3 fs-3"></i>
          <div>
            <div>New customer registered</div>
            <small class="text-muted">16 minutes ago</small>
          </div>
        </li>
        <li class="list-group-item d-flex align-items-start">
          <i class="bi bi-exclamation-circle text-danger me-3 fs-3"></i>
          <div>
            <div>Low stock alert (SKU #789)</div>
            <small class="text-muted">1 hour ago</small>
          </div>
        </li>
        <li class="list-group-item d-flex align-items-start">
          <i class="bi bi-star text-warning me-3 fs-3"></i>
          <div>
            <div>New review posted</div>
            <small class="text-muted">1 hour ago</small>
          </div>
        </li>
      </ul>
    </div>
  </div>

  <!-- Top Products (70%) -->
<div class="col-lg-8 col-md-12">
  <div class="info-box h-100">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">Top Products</h5>
      <a href="products.php" class="view-more-btn">View More</a>
    </div>
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>PRODUCT</th>
          <th>SALES</th>
          <th>REVENUE</th>
          <th>STATUS</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <div class="d-flex align-items-center">
              <img src="assets/images/CollegeBlouse.jpg" alt="College Blouse" class="rounded me-3" width="50" height="50">
              <span>College Blouse</span>
            </div>
          </td>
          <td>245</td>
          <td>120.00</td>
          <td><span class="badge bg-success">In Stock</span></td>
        </tr>
        <tr>
          <td>
            <div class="d-flex align-items-center">
              <img src="assets/images/CollegePE.jpg" alt="College PE" class="rounded me-3" width="50" height="50">
              <span>College PE</span>
            </div>
          </td>
          <td>189</td>
          <td>150.00</td>
          <td><span class="badge bg-success">In Stock</span></td>
        </tr>
        <tr>
          <td>
            <div class="d-flex align-items-center">
              <img src="assets/images/CollegeBottle.jpg" alt="College Bottle" class="rounded me-3" width="50" height="50">
              <span>College Bottle</span>
            </div>
          </td>
          <td>156</td>
          <td>120.00</td>
          <td><span class="badge bg-warning text-dark">Low Stock</span></td>
        </tr>
        <tr>
          <td>
            <div class="d-flex align-items-center">
              <img src="assets/images/CollegeID.jpg" alt="College ID" class="rounded me-3" width="50" height="50">
              <span>College ID</span>
            </div>
          </td>
          <td>98</td>
          <td>65.00</td>
          <td><span class="badge bg-success">In Stock</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
  </main>

  <!-- Botton Navbar -->
  <?php include "includes/botnavbar.php" ?>

  <!-- FOOTER -->
  <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
    <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
