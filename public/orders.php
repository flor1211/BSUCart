<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: signIn.php");
    exit();
}

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../controllers/OrderController.php';

$orderController = new OrderController();
$userID = $_SESSION['user_id'];
$orders = $orderController->fetchUserOrders($userID);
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

      <!-- FILTER -->
      <form method="GET" class="d-flex">
        <select name="status" class="form-select form-select-sm text-danger border-danger" onchange="this.form.submit()"
                style="background-color:#fff0f0; font-weight:500;">
            <option value="">All Status</option>
            <option value="Pending" <?= (isset($_GET['status']) && $_GET['status']=="Pending") ? "selected" : "" ?>>Pending</option>
            <option value="Approved" <?= (isset($_GET['status']) && $_GET['status']=="Approved") ? "selected" : "" ?>>Approved</option>
            <option value="Ready to Pick Up" <?= (isset($_GET['status']) && $_GET['status']=="Ready to Pick Up") ? "selected" : "" ?>>Ready to Pick Up</option>
            <option value="Completed" <?= (isset($_GET['status']) && $_GET['status']=="Completed") ? "selected" : "" ?>>Completed</option>
        </select>
    </form>
    </div>


      <?php if (!empty($orders['data'])): ?>
        <?php foreach ($orders['data'] as $order): ?>

          <div class="order-box mb-3">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
              <strong>Order Code: <?= htmlspecialchars($order['order_reference']) ?></strong>
              <span class="status-pill 
                <?php
                  $status = $order['order_status'];
                  if ($status == "Approved") $status = "Pending";
                  echo $status == "Pending" ? "status-pending" :
                       ($status == "Ready to Pick Up" ? "status-ready" :
                       ($status == "Completed" ? "status-completed" : "status-cancelled"));
                ?>
              ">
                <?= htmlspecialchars($status) ?>
              </span>
            </div>

            <?php
              $items = $orderController->fetchUserOrderItems($userID, $order['order_id']);
            ?>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 100px;">Image</th>
                            <th>Product Name</th>
                            <th style="width: 120px;">Price</th>
                            <th style="width: 100px;">Qty</th>
                            <th style="width: 120px;">Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($items['data'])): ?>
                            <?php foreach ($items['data'] as $item): ?>
                                <tr>
                                    <td>
                                        <img src="<?= !empty($item['image']) ? image($item['image']) : 'assets/images/img_placeholder.jpg' ?>"
                                            alt="<?= htmlspecialchars($item['product_name']) ?>"
                                            class="img-fluid rounded shadow-sm"
                                            style="width: 60px; height: 60px; object-fit: cover; margin-left: 10px;">
                                    </td>

                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($item['product_name']) ?></div>
                                        <div class="text-muted small"><?= htmlspecialchars($item['variation_name']) ?></div>
                                    </td>

                                    <td>₱<?= number_format($item['price'], 2) ?></td>
                                    <td><?= (int)$item['quantity'] ?></td>
                                    <td>₱<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No items found for this order.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($items['data'])): ?>
                    <?php endif; ?>
                </table>
            </div>


            <div class="d-flex justify-content-between p-3">
              <a href="orderdetails.php?id=<?= $order['order_reference'] ?>" class="text-dark text-decoration-none fw-semibold">View Details</a>
              <strong>Total: ₱<?= htmlspecialchars($order['total_amount']) ?></strong>
            </div>
          </div>

        <?php endforeach; ?>
      <?php else: ?>

        <div class="text-center py-5">
          <i class="bi bi-cart-x" style="font-size: 3rem; color: #ccc;"></i>
          <p class="mt-3 mb-0 text-muted">You have no orders yet.</p>
          <a href="products.php" class="btn btn-danger mt-3">Start Shopping</a>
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
