<?php
    session_start();

    require_once __DIR__ . '/../controllers/OrderController.php';
    require_once __DIR__ . '/../config/helpers.php';

    $id = $_GET['id'];

    $controller = new OrderController();
    $result = $controller->fetchOrderDetails($id);
    // echo "<pre>";
    // print_r($result);
    // echo "</pre>";
    // exit;
    $details = $result['data'];

    $itemResult = $controller->fetchOrderItemsbyReference($id);

    $items = $itemResult['data'];

    $historyResult = $controller->fetchOrderStatusHistory($id);
    
    $statusHistory = $historyResult['data'];
    if (isset($statusHistory['status'])) {
        $statusHistory = [$statusHistory];
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Home Page</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/pages.css">

    <style>
        body {
            background-color: #fafafa;
        }

        .section-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.20);

        }

        .order-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .status-dot {
            width: 16px;
            height: 16px;
            background: #00d12b;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
        }

        .title-line {
            border-bottom: 2px solid #dcdcdc;
            margin-bottom: 10px;
        }

        .status-dot {
            width: 36px;
            height: 36px;
            background: #00d12b; /* green circle */
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-size: 18px; /* icon size */
        }

        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            }

        .status-line {
            height: 4px;
            background-color: #dee2e6;
            flex-grow: 1;
            max-width: 80px;
            min-width: 30px;
            align-self: center;
        }


        @media (max-width: 768px) {
            .mobile-stack {
                margin-bottom: 15px;
            }
        }
    </style>

</head>
<body>
    <!-- NAVBAR -->
    <?php include "includes/topnavbar.php" ?>

    <main>
        <div class="container my-4 px-2">

        <div class="mb-4">
            <!-- BACK -->
            <a href="orders.php" 
                class="d-inline-flex align-items-center"
                style="color:#6c757d; font-weight:500; font-size:0.95rem; text-decoration:none;">
                    <i class="bi bi-chevron-left" style="font-size: 1.1rem; margin-top: 1px;"></i>
                    <span class="ms-1" style="letter-spacing:0.5px;">BACK</span>
            </a>
            <!-- ORDER DETAILS -->
            <h2 class="fw-bold mb-0 mt-2">Order Details</h2>
        </div>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>

  <main>
    <div class="container py-4 px-5">

    <div class="mb-4">

    <!-- BACK -->
    <a href="order.php" 
        class="d-inline-flex align-items-center"
        style="color:#6c757d; font-weight:500; font-size:0.95rem; text-decoration:none;">
            <i class="bi bi-chevron-left" style="font-size: 1.1rem; margin-top: 1px;"></i>
            <span class="ms-1" style="letter-spacing:0.5px;">BACK</span>
    </a>

        <!-- Order Header -->
         
        <div class="mb-4 p-1 bg-white d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3 gap-md-4">
            <div class="flex-grow-1">
                <h5 class="mb-1 fw-bold">Order Reference: <span id="orderReference" class="text-primary order-reference"><strong><?= $details['order_reference'] ?></strong></span></h5>
                <small class="text-muted">Placed on <?= date('F d, Y h:i A', strtotime($details['order_date'])) ?></small>
            </div>
            <?php
                // echo "<pre>";
                // print_r($details);
                // echo "</pre>";
            ?>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="d-flex align-items-center">
                    <span class="fw-semibold me-2 fs-6">Status:</span>
                    <?php
                        $badgeClass = '';
                        switch ($details['order_status']) {
                            case 'Pending':
                                $badgeClass = 'bg-warning text-dark';
                                break;
                            case 'Paid': 
                                $circleClass = 'bg-secondary text-white'; 
                                $icon = 'bi-credit-card'; 
                                break;
                            case 'Ready to Pickup':
                                $badgeClass = 'bg-info text-dark';
                                break;
                            case 'Completed':
                                $badgeClass = 'bg-success';
                                break;
                            case 'Cancelled':
                                $badgeClass = 'bg-danger';
                                break;
                            case 'Rejected':
                                $badgeClass = 'bg-danger';
                                break;
                            default:
                                $badgeClass = 'bg-secondary';
                        }
                    ?>
                    <span class="badge <?= $badgeClass ?> fs-6 p-2">
                        <?= htmlspecialchars($details['order_status']) ?>
                    </span>

                </div>

                <!-- Action Buttons -->
                <div class="ms-auto d-flex gap-2 flex-wrap">

                    <?php 
                        if ($details['order_status'] == "Pending") {
                    ?>
                        <div class="vr mx-2"></div>
                        <button class="btn btn-success" id="acceptOrderBtn">
                            <i class="bi bi-check-lg me-1"></i> Accept
                        </button>
                        <button class="btn btn-danger" id="rejectOrderBtn">
                            <i class="bi bi-x-lg me-1"></i> Reject
                        </button>
                    <?php 
                        } else if ($details['order_status'] != "Completed" && $details['order_status'] != "Cancelled" && $details['order_status'] != "Rejected") {
                    ?>
                        <div class="vr mx-2"></div>
                        <button class="btn btn-danger" id="cancelOrderBtn">
                            <i class="bi bi-x-lg me-1"></i> Cancel Order
                        </button>
                    <?php 
                        }
                    ?>

    <div class="row g-4">

        <!-- LEFT SIDE - ORDER ITEMS + STATUS -->
        <div class="col-lg-8">

            <!-- ORDER PRODUCTS -->
            <div class="section-card mb-4 p-3 ">

                <h5 class="fw-bold mb-3">Order No. 5602749</h5>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td><img src="assets/images/mini_fan.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU Mini Fan</p>
                                    <small class="text-muted">Color: Pink</small>
                                </td>
                                <td>₱150.00</td>
                                <td>2</td>
                                <td>₱300.00</td>
                            </tr>

                            <tr>
                                <td><img src="assets/images/CollegeID.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU ID Lace</p>
                                    <small class="text-muted">Type: Version 1</small>
                                </td>
                                <td>₱60.00</td>
                                <td>1</td>
                                <td>₱60.00</td>
                            </tr>

                            <tr>
                                <td><img src="assets/images/pins.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU Pins</p>
                                    <small class="text-muted">Type: Version 1</small>
                                </td>
                                <td>₱50.00</td>
                                <td>1</td>
                                <td>₱50.00</td>
                            </tr>

                            <tr>
                                <td><img src="assets/images/vacuum_flask.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU Vacuum Flask</p>
                                    <small class="text-muted">Color: Black | Customized Name: Cassie</small>
                                </td>
                                <td>₱250.00</td>
                                <td>1</td>
                                <td>₱250.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <?php 
            $statusCount = !empty($statusHistory) ? count($statusHistory) : 0;
            $colStatus = $statusCount > 4 ? 'col-12' : 'col-8';
            $colActions = $statusCount > 4 ? 'col-12' : 'col-4';
        ?>


        <!-- TWO MAIN COLUMNS -->
        <div class="row g-3 mb-4">

        <!-- LEFT SIDE (60%) -->
        <div class="col-12 col-lg-7 d-flex flex-column gap-3">
            <!-- Order Products -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Order Products</h6>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 80px;">Image</th>
                                    <th>Product Name</th>
                                    <th style="width: 120px;">Price</th>
                                    <th style="width: 100px;">Qty</th>
                                    <th style="width: 120px;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($items)): ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= !empty($item['image']) ? image($item['image']) : '../assets/images/img_placeholder.jpg' ?>" 
                                                    alt="<?= htmlspecialchars($item['product_name'] ?? '') ?>" 
                                                    class="img-fluid rounded shadow-sm"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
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
                                        <td colspan="5" class="text-center text-muted py-4">No items found for this order.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if (!empty($items)): ?>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Total:</td>
                                    <td class="fw-bold text-success">₱<?= number_format($details['total_amount'], 2) ?></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Order Status History -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Order Status History</h6>
                        <div class="history-box d-flex align-items-start p-3 mb-3 rounded shadow-sm bg-white">
                            <div class="icon-circle bg-info text-white me-3">
                                <i class="bi bi-bag-check"></i>
                            </div>
                            <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Order Placed</span>
                                <small class="text-muted"><?= date('F d, Y h:i A', strtotime($details['order_date'])) ?></small>
                            </div>
                            <div class="text-muted small">Order <strong><?= htmlspecialchars($details['order_reference']) ?></strong> successfully placed</div>
                            </div>
                        </div>
                        <?php if (!empty($statusHistory)): ?>
                        <?php foreach ($statusHistory as $status): 
                            $circleClass = '';
                            $icon = '';
                            $reason = !empty($status['remarks']) ? htmlspecialchars($status['remarks']) : 'No additional details';

                            switch ($status['status']) {
                            case 'Pending': 
                                $circleClass = 'bg-warning text-dark'; 
                                $icon = 'bi-clock'; 
                                break;
                            case 'Approved': 
                                $circleClass = 'bg-primary text-white'; 
                                $icon = 'bi-check-circle'; 
                                break;
                            case 'Paid': 
                                $circleClass = 'bg-info text-dark'; 
                                $icon = 'bi-credit-card'; 
                                break;
                            case 'Ready to Pick Up': 
                                $circleClass = 'bg-info text-dark'; 
                                $icon = 'bi-box-seam'; 
                                break;
                            case 'Claimed': 
                                $circleClass = 'bg-success text-white'; 
                                $icon = 'bi-check-lg'; 
                                break;
                            case 'Completed': 
                                $circleClass = 'bg-success text-white'; 
                                $icon = 'bi-check-lg'; 
                                break;
                            case 'Cancelled': 
                                $circleClass = 'bg-danger text-white'; 
                                $icon = 'bi-x-circle'; 
                                break;
                            case 'Rejected': 
                                $circleClass = 'bg-danger text-white'; 
                                $icon = 'bi-x-lg'; 
                                break;
                            default: 
                                $circleClass = 'bg-secondary text-white'; 
                                $icon = 'bi-info-circle'; 
                            }
                        ?>
                        <div class="history-box d-flex align-items-start p-3 mb-3 rounded shadow-sm bg-white">
                            <div class="icon-circle <?= $circleClass ?> me-3">
                                <i class="bi <?= $icon ?>"></i>
                            </div>
                            <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold"><?= htmlspecialchars($status['status']) ?></span>
                                <small class="text-muted"><?= date('F d, Y h:i A', strtotime($status['created_at'])) ?></small>
                            </div>
                            <div class="text-muted small"><?= $reason ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <p class="text-muted mb-0">No order history available.</p>
                        <?php endif; ?>
                </div>
            </div>
        </div>


        <!-- RIGHT SIDE (40%) -->
        <div class="col-12 col-lg-5 d-flex flex-column gap-3">

            <!-- Order Status -->
            <!-- Order Status -->
<div class="card shadow-sm">
    <div class="card-body d-flex align-items-center">
        
        <!-- Icon (Left) -->
        <i class="bi bi-box-seam ms-4 me-5" style="font-size:70px;"></i>

        <!-- Text (Right) -->
        <div>
            <h5 class="fw-bold mb-1">Order Completed</h5>
            <p class="mb-0">ID: <?= htmlspecialchars($details['order_reference']) ?></p>
            <p class="text-muted mb-0">Payment Mode: <?= htmlspecialchars(ucfirst($details['payment_type'])) ?></p>
        </div>

    </div>
</div>

            <!-- Student Info -->
            <div class="card shadow-sm">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="card-title fw-bold mb-3">Student Information</h6>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Full Name:</span>
                            <span><?= htmlspecialchars($details['profile_firstname'] . " " . $details['profile_lastname']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Email:</span>
                            <span><?= htmlspecialchars($details['user_email']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">SR Code:</span>
                            <span><?= htmlspecialchars($details['profile_srcode']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">Mobile:</span>
                            <span><?= htmlspecialchars($details['profile_number']) ?></span>
                        </div>
                    </div>
        <!-- RIGHT SIDE - STATUS + CUSTOMER + PAYMENT -->
        <div class="col-lg-4">

            <!-- ORDER STATUS BOX -->
            <div class="section-card mobile-stack mb-4 ">
                <h5 class="fw-bold mb-3">Order Status</h5>
                <div class="text-center">
                    <i class="bi bi-box-seam" style="font-size:70px;"></i>
                    <h5 class="fw-bold mt-3">Order Completed</h5>
                    <p class="mb-0">ID: 12345678</p>
                    <p class="text-muted">Payment Mode: Online Payment</p>
                </div>
            </div>

            <!-- Order Info -->
            <div class="card shadow-sm">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-title fw-bold mb-0">Order Information</h6>
                        <?php
                            if ($details['payment_status'] == "Pending" && $details['order_status'] == "Ready to Pick Up"
                                && $details['payment_type'] == "onsite" && $details['pickup_status'] == "Pending"
                            ) {
                        ?>
                            <button class="btn btn-danger btn-sm" id="editPaymentBtn">
                                <i class="bi bi-pencil-square"></i> Pay
                            </button>
                        <!-- </?php
                            } else if ($details['pickup_status'] == null) {
                        ?>
                            <button class="btn btn-info text-dark btn-sm" id="editPickUpBtn">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button> -->
                        <?php
                            }
                        ?>

                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Order Date:</span>
                            <span><?= date('F d, Y h:i A', strtotime($details['order_date'])) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Payment Type:</span>
                            <span><?= ucfirst(htmlspecialchars($details['payment_type'])) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Total Amount:</span>
                            <span class="fw-bold text-success total-amount">₱<?= number_format($details['total_amount'], 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Payment Status:</span>
                            <span class="badge <?php 
                                if ($details['payment_status'] == 'Success'){
                                    echo 'bg-success';
                                } else if ($details['payment_status'] == 'Failed'){
                                    echo 'bg-danger';
                                } else {
                                    echo 'bg-warning text-dark';
                                }
                                ?>
                            ">
                                <?= htmlspecialchars($details['payment_status']) ?>
                            </span>
                        </div>
                        <div class="mb-2">
                            <span class="fw-semibold">Notes:</span>
                            <p class="mb-0 order-note"><?= nl2br(htmlspecialchars($details['note'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pick up Info -->
            <div class="card shadow-sm">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-title fw-bold mb-0">Claiming Information</h6>

                        <?php
                            if ($details['pickup_status'] == "Pending" && $details['order_status'] == "Ready to Pick Up"
                                && $details['payment_status'] == "Success") {
                        ?>
                            <button class="btn btn-danger btn-sm" id="claimOrderBtn">
                                <i class="bi bi-box-seam"></i> Claim
                            </button>
                        <?php
                            } else if ($details['pickup_status'] == null && $details['order_status'] == "Approved") {
                        ?>
                            <button class="btn btn-danger btn-sm" id="editPickUpBtn">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                        <?php
                            }
                        ?>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Pickup Date:</span>
                            <span><?= !empty($details['pickup_date']) ? date('F d, Y', strtotime($details['pickup_date'])) : 'N/A' ?></span>

                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">Status:</span>
                        <span class="badge 
                            <?php
                                if ($details['pickup_status'] == 'Claimed'){
                                    echo 'bg-success';
                                } else if ($details['pickup_status'] == 'Cancelled'){
                                    echo 'bg-danger';
                                } else {
                                    echo 'bg-warning text-dark';
                                }
                            ?>">
                            <?= !empty($details['pickup_status']) 
                                ? htmlspecialchars($details['pickup_status']) 
                                : 'N/A' ?>
                        </span>

                        </div>
                        <div class="mb-2">
                            <span class="fw-semibold">Notes:</span>
                            <p class="mb-0 pickup-note"><?= nl2br(htmlspecialchars($details['pickup_note'])) ?></p>
                        </div>
                        <div class="mb-2">
                            <span class="fw-semibold">Claimed Date & Time:</span>
                            <span><?= !empty($details['claimed_at']) ? date('F d, Y h:i A', strtotime($details['claimed_at'])) : 'N/A' ?></span>
                        </div>
                    </div>
                </div>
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

