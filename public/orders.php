<?php 

  session_start();

  include "includes/session.php";


  if (!isset($_SESSION['user_id'])) {
    header("Location: signIn.php");
    exit();
  }

  require_once __DIR__ . '/../config/helpers.php';
  require_once __DIR__ . '/../controllers/OrderController.php';

  $orderController = new OrderController();
  $userID = $_SESSION['user_id'];
  $orders = $orderController->fetchUserOrders($userID);

  $statusFilter = $_GET['status'] ?? '';
  

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | My Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/pages.css">

  <style>
    body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f9ecec, #ffffff); }
    .section-card { background: white; border-radius: 12px; padding: 30px; margin-bottom: 20px; box-shadow: 0 4px 18px rgba(0,0,0,0.06); }
    .status-pill { padding: 6px 14px; border-radius: 30px; font-size: 0.8rem; font-weight: 600; color: white; }
    .status-pending { background: #ffc107; color: #000; }
    .status-ready { background: #ff6207; }
    .status-completed { background: #28a745; }
    .status-cancelled { background: #d50f0f; }
    .order-box { border: 1px solid #ddd; border-radius: 10px; overflow: hidden; background: white; }
    .order-item img { width: 85px; height: 85px; border-radius: 8px; object-fit: cover; }

    .order-card {
      background: #fff;
      border-radius: 18px;
      transition: .25s ease;
    }

    .order-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .order-item:not(:last-child) {
      border-bottom: 1px solid #eee;
    }

    .bg-orange {
      background: #ff6a00;
      color: #fff;
    }

    .order-header {
      border-bottom: 1px dashed #eaeaea;
      padding-bottom: 10px;
    }

    .order-header .badge {
      font-size: 0.85rem;
      letter-spacing: 0.5px;
    }

    @media (max-width: 576px) {
      .order-item {
        flex-direction: column;
        align-items: flex-start;
      }
      .order-item img {
        margin-bottom: 8px;
      }
    }

  </style>
</head>

<body>
<?php include "includes/topnavbar.php" ?>

<main class="py-4">
  <div class="container col-md-11 col-lg-10 col-xl-9">

    <!-- ORDERS ONLY -->
    <div class="section-card">
      <!-- BACK -->
      <a href="homepage.php" 
          class="d-inline-flex align-items-center mb-3"
          style="color:#6c757d; font-weight:500; font-size:0.95rem; text-decoration:none;">
              <i class="bi bi-chevron-left" style="font-size: 1.1rem; margin-top: 1px; "></i>
              <span class="ms-1" style="letter-spacing:0.5px;">BACK</span>
      </a>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="fw-bold mb-4" style="font-size: 1.8rem;"><i class="bi bi-bag text-danger"></i> My Orders</h5>

      <form method="GET" class="d-flex">
        <select name="status" class="form-select form-select-sm text-danger border-danger" onchange="this.form.submit()"
                style="background-color:#fff0f0; font-weight:500;">
            <option value="">All Status</option>
            <option value="Pending" <?= (isset($_GET['status']) && $_GET['status']=="Pending") ? "selected" : "" ?>>Pending</option>
            <option value="Approved" <?= (isset($_GET['status']) && $_GET['status']=="Approved") ? "selected" : "" ?>>Approved</option>
            <option value="Ready to Pick Up" <?= (isset($_GET['status']) && $_GET['status']=="Ready to Pick Up") ? "selected" : "" ?>>Ready to Pick Up</option>
            <option value="Completed" <?= (isset($_GET['status']) && $_GET['status']=="Completed") ? "selected" : "" ?>>Completed</option>
            <option value="Cancelled" <?= (isset($_GET['status']) && $_GET['status']=="Cancelled") ? "selected" : "" ?>>Cancelled</option>
            <option value="Rejected" <?= (isset($_GET['status']) && $_GET['status']=="Rejected") ? "selected" : "" ?>>Rejected</option>
        </select>
    </form>
    </div>

      <?php if (!empty($orders['data'])): ?>
      <?php $hasResults = false; ?>

      <?php foreach ($orders['data'] as $order): ?>
      <?php
      if ($statusFilter && $order['order_status'] !== $statusFilter) {
          continue;
      }
      $hasResults = true;

      $status = $order['order_status'];
      if ($status == "Approved") $status = "Pending";

      $statusClass = match($status) {
        'Pending' => 'bg-warning text-dark',
        'Ready to Pick Up' => 'bg-orange',
        'Completed' => 'bg-success',
        default => 'bg-danger'
      };

      $items = $orderController->fetchUserOrderItems($userID, $order['order_id']);
      ?>

      <div class="order-card mb-4 p-4 rounded-4 shadow-sm border">

        <!-- ORDER HEADER -->
        <div class="order-header d-flex justify-content-between align-items-start mb-3">

          <div>
            <div class="text-muted small">Order Code</div>
            <div class="fw-bold fs-6"><?= htmlspecialchars($order['order_reference']) ?></div>
          </div>

          <div class="text-end">
            <small class="text-muted d-block mb-1">
              <i class="bi bi-clock"></i>
              <?= date('M d, Y h:i A', strtotime($order['created_at'])) ?>
            </small>
            <span class="badge <?= $statusClass ?> px-3 py-2 rounded-pill fw-semibold">
              <?= $status ?>
            </span>
          </div>

        </div>


        <!-- ITEMS -->
        <?php if (!empty($items['data'])): ?>
          <?php foreach ($items['data'] as $item): ?>
            <div class="d-flex align-items-center gap-3 py-2 border-bottom order-item">
              <img src="<?= !empty($item['image']) ? image($item['image']) : 'assets/images/img_placeholder.jpg' ?>"
                  class="rounded"
                  style="width:70px;height:70px;object-fit:cover;">

              <div class="flex-grow-1">
                <div class="fw-semibold"><?= htmlspecialchars($item['product_name']) ?></div>
                <small class="text-muted"><?= htmlspecialchars($item['variation_name']) ?></small>
              </div>

              <div class="text-end">
                <small class="text-muted"><?= $item['quantity'] ?> x ₱<?= number_format($item['price'],2) ?></small>
                <div class="fw-semibold">₱<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <!-- ORDER FOOTER -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <a href="orderdetails.php?id=<?= $order['order_reference'] ?>" class="btn btn-outline-danger btn-sm">
            View Details
          </a>
          <h6 class="mb-0">Total: ₱<?= number_format($order['total_amount'],2) ?></h6>
        </div>

      </div>

      <?php endforeach; ?>

      <?php if (!$hasResults): ?>
        <div class="text-center py-5">
          <i class="bi bi-box-seam" style="font-size:3rem;color:#ccc;"></i>
          <p class="mt-3 text-muted">No <?= $statusFilter ?> orders found.</p>
          <a href="products.php" class="btn btn-danger">Start Shopping</a>
        </div>
      <?php endif; ?>

      <?php else: ?>
      <div class="text-center py-5">
        <i class="bi bi-cart-x" style="font-size:3rem;color:#ccc;"></i>
        <p class="text-muted mt-3">You have no orders yet.</p>
        <a href="products.php" class="btn btn-danger">Shop Now</a>
      </div>
      <?php endif; ?>

    </div>

  </div>
</main>

<?php include "includes/botnavbar.php" ?>
<footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
  <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
