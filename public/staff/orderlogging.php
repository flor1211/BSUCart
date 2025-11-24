<?php
    session_start();
    include "includes/session.php";
    
    require_once __DIR__ . '/../../controllers/OrderController.php';
    require_once __DIR__ . '/../../config/helpers.php';

    if ($_GET['id'] == null){
        header('Location: /bsucart/public/staff/orders.php');
    }

    $id = $_GET['id'];

    $controller = new OrderController();
    $result = $controller->fetchOrderDetails($id);
    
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Products</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/staff/newstaff.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/9y9sgvu4boelofvul63l2fknzx3njz1zgcwzz9dcygqenqmf/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- <style>
        .main-content {
            margin-top: 70px;
            padding: 1.5rem;
            background: #ffffffff;
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
        }

        .content {
            background: #ffffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        /* ====== PAGE STYLING ====== */

        .container {
            padding: 20px 20px 20px 20px;
        }
        .order-box {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 30px;
        background-color: #fff;
        }

        .order-items img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 5px;
        }

        .btn-red {
        background-color: #a80000;
        color: #fff;
        font-weight: 500;
        border-radius: 20px;
        padding: 5px 18px;
        }

        .btn-red:hover {
        background-color: #7a0000;
        color: #fff;
        }

        .order-logging-title {
        font-weight: 700;
        font-size: 1.8rem;
        }

        .order-subtitle {
        font-size: 1rem;
        color: #555;
        }

        .order-box {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 30px;
        margin-bottom: 20px;
        background-color: #fff;
        }

        .order-items img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 5px;
        }

        .label-title {
        font-weight: 600;
        }

        .btn-red {
        background-color: #a80000;
        color: #fff;
        font-weight: 500;
        border-radius: 20px;
        padding: 5px 18px;
        }

        .btn-red:hover {
        background-color: #7a0000;
        color: #fff;
        }

        .amount-due {
        background-color: #f5f5f5;
        border-radius: 4px;
        padding: 5px 10px;
        }

        /* Each order item has its own box with separator */
        .order-item-box {
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 12px;
        background-color: #fff;
        position: relative;
        }

        /* Gray number circle positioned on far left */
        .item-qty {
        margin-left: auto;
        }

        .item-qty span {
        display: inline-block;
        width: 28px;
        height: 28px;
        background-color: #e0e0e0; /* light gray */
        color: #333;
        font-weight: bold;
        border-radius: 50%;
        text-align: center;
        line-height: 28px;
        font-size: 14px;
        }

        .order-item-box img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 5px;
        }
        .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        font-size: 0.95rem;
        border-bottom: 1px solid #ccc;
        background: #fff;
        }

        .order-item {
        display: flex;
        gap: 12px;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid #ddd;
        }

        .order-item:last-child {
        border-bottom: none;
        }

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

        .item-qty {
        margin-right: 10px;   /* space between number and image */
        flex-shrink: 0;  
        }

        .item-qty span {
        display: inline-block;
        width: 28px;
        height: 28px;
        background-color: #f1f1f1ff;
        color: #333;
        font-weight: bold;
        border-radius: 4px;
        text-align: center;
        line-height: 28px;
        font-size: 14px;
        }

        @media (max-width: 768px) {

        .main-container {
            margin: 10px;
        }

        .order-sodium {
            padding: 15px;
        }
        /* Para yung dalawang box (Payment at Status) mag-stack */
        .order-box.row > div {
            width: 100% !important;
        }

        /* Para buttons mag full width sa mobile */
        .order-box .btn-red {
            width: 100%;
            margin-top: 8px;
        }

        /* Adjust font sizes for smaller screens */
        .order-logging-title {
            font-size: 1.5rem;
        }

        .order-subtitle {
            font-size: 0.95rem;
        }

        /* Shrink product image sa order item */
        .order-item img {
            width: 55px;
            height: 55px;
        }

        /* Mas maliit yung quantity box */
        .item-qty span {
            width: 24px;
            height: 24px;
            line-height: 24px;
            font-size: 12px;
        }


        /* Title section stack */
        .d-flex.justify-content-between.align-items-center {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .d-flex.justify-content-between.align-items-center > div {
            width: 100%;
            margin-bottom: 10px;
        }
        }

        .equal-box {
        max-width: 1300px; 
        margin: 0 auto;   
        }

        /* Control size ng product images sa Order Details */
        .order-item img {
        width: 80px;   /* adjust mo (70–90px usually sakto) */
        height: 80px;  /* fixed height para pantay lahat */
        object-fit: cover; /* para hindi ma-stretch, crop lang */
        border-radius: 6px;
        }

        /* Payment + Order Status Container */
        .payment-box {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 30px;
        margin-bottom: 20px;
        background-color: #fff;
        }

        /* Para gumanda spacing ng labels sa Payment/Status */
        .payment-box .label-title {
        font-weight: 600;
        margin-bottom: 4px;
        display: inline-block;
        }

        /* Para maganda ang look ng input at select */
        .payment-box input,
        .payment-box select {
        font-size: 0.95rem;
        border-radius: 6px;
        }

        /* Buttons style same as red button */
        .payment-box .btn-red {
        width: 100%;
        border-radius: 20px;
        padding: 8px 18px;
        margin-top: 8px;
        }

        /* Mobile responsive stacking */
        @media (max-width: 768px) {
        .payment-box.row > div {
            width: 100% !important;
        }
        .payment-box .btn-red {
            width: 100%;
        }
        .container {
            padding: 15px !important;
        }
        }
    </style> -->

    <style>
        .main-content {
            margin-top: 70px;
            padding: 2rem;
            background: #ffffffff;
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
        }

        .content {
            background: #ffffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        /* Order History */
        .status-box {
            min-width: 100px;
            flex: 0 0 auto;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            background-color: #fff;
        }

        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .status-line {
            height: 4px;
            background-color: #dee2e6;
            flex-grow: 1;
            max-width: 80px;
            min-width: 30px;
            align-self: center;
        }

        .history-box {
            transition: all 0.2s ease;
        }
        
        .history-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <?php include "includes/sidebar.php" ?>

    <header>
        <div class="menu-toggle">
            <label for="sidebar-toggle">
                <i class="bi bi-list"></i>
            </label>
        </div>

        <div class="header-icons">
            <i class="bi bi-search"></i>
            <i class="bi bi-bookmark"></i>
            <i class="bi bi-envelope"></i>
        </div>
    </header>

    <main class="main-content">
        <div class="page-header d-flex align-items-center mb-2">
            <h2>Order Information</h2>

            <div class="ms-auto d-flex align-items-center gap-2">
                <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="orders.php">Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= $details['order_reference'] ?></li>
                    </ol>
                </nav>
                <!-- <div>  
                    <label for="orderCode" class="me-2 fw-semibold">ORDER CODE:</label>
                    <input type="text" id="orderCode" class="form-control d-inline-block" style="width:220px;">
                    <button class="btn btn-light ms-1"><i class="bi bi-search"></i> Search</button>
                </div> -->
            </div>

        </div>
        <div class="content">
            <div class="container">
                <!-- Order Header -->
                <div class="mb-4 p-1 bg-light rounded shadow-sm d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3 gap-md-4">
                    <div class="flex-grow-1">
                        <h5 class="mb-1 fw-bold">Order Reference: <span id="orderReference" class="text-primary order-reference"><strong><?= $details['order_reference'] ?></strong></span></h5>
                        <small class="text-muted">Placed on <?= date('F d, Y h:i A', strtotime($details['order_date'])) ?></small>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="d-flex align-items-center">
                            <span class="fw-semibold me-2 fs-6">Status:</span>
                            <?php
                                $badgeClass = '';
                                switch ($details['order_status']) {
                                    case 'Pending':
                                        $badgeClass = 'bg-warning text-dark';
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
                                } else if ($details['order_status'] != "Cancelled" && $details['order_status'] != "Rejected") {
                            ?>
                                <div class="vr mx-2"></div>
                                <button class="btn btn-danger" id="cancelOrderBtn">
                                    <i class="bi bi-x-lg me-1"></i> Cancel Order
                                </button>
                            <?php 
                                }
                            ?>

                        </div>
                    </div>

                </div>

                <!-- Status Timeline & Actions -->
                <div class="row g-3 mb-3">
                    <div class="col-8">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h6 class="fw-bold mb-2 mb-sm-3 mb-md-3 mb-lg-1">Order Status History</h6>
                                <?php if (!empty($statusHistory)): ?>
                                    <div class="d-flex justify-content-center align-items-center flex-wrap gap-1">

                                        <?php $total = count($statusHistory); ?>
                                        <?php foreach ($statusHistory as $index => $status): 
                                            $circleClass = '';
                                            $icon = '';
                                            switch ($status['status']) {
                                                case 'Pending': 
                                                    $circleClass = 'bg-warning text-dark'; 
                                                    $icon = 'bi-clock'; 
                                                    break;
                                                case 'Approved': 
                                                    $circleClass = 'bg-primary text-white'; 
                                                    $icon = 'bi-check-circle'; 
                                                    break;
                                                case 'Ready to Pickup': 
                                                    $circleClass = 'bg-info text-dark'; 
                                                    $icon = 'bi-box-seam'; 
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
                                        <!-- Status Box -->
                                        <div class="status-box text-center rounded bg-white">
                                            <div class="icon-circle mx-auto mb-2 d-flex align-items-center justify-content-center <?= $circleClass ?>">
                                                <i class="bi <?= $icon ?>" style="font-size: 1.5rem;"></i>
                                            </div>
                                            <div class="fw-bold mb-1"><?= htmlspecialchars($status['status']) ?></div>
                                            <div class="small text-muted"><?= date('M d, Y', strtotime($status['created_at'])) ?></div>
                                        </div>

                                        <!-- Line in between -->
                                        <?php if ($index < $total - 1): ?>
                                            <div class="status-line mx-2"></div>
                                        <?php endif; ?>

                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No status history available.</p>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h6 class="fw-bold mb-4">Actions</h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button class="btn btn-primary w-100" id="acceptOrderBtn">
                                            <i class="bi bi-receipt"></i> View Receipt
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-danger w-100" id="rejectOrderBtn">
                                            <i class="bi bi-x-lg me-1"></i> Ano pa
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-warning w-100" id="markReadyBtn">
                                            <i class="bi bi-bell"></i> Remind Pickup
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-danger w-100" id="completeOrderBtn">
                                            <i class="bi bi-check2-circle me-1"></i> Ano pa
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Student & Order Info Cards -->
                <div class="row g-3 mb-3">
                    <!-- Student Info -->
                    <div class="col-12 col-xl-4">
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
                        </div>
                    </div>

                    <!-- Order Info -->
                    <div class="col-12 col-xl-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="card-title fw-bold mb-0">Order Information</h6>
                                    <button class="btn btn-info text-dark btn-sm" id="editPayment">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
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
                                    <span class="badge <?= $details['payment_status'] === 'Paid' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                        <?= htmlspecialchars($details['payment_status']) ?>
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <span class="fw-semibold">Notes:</span>
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($details['note'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pick up Info -->
                    <div class="col-12 col-xl-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="card-title fw-bold mb-0">Claiming Information</h6>
                                    <button class="btn btn-info text-dark btn-sm" id="editPickUp">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-semibold">Pickup Date:</span>
                                    <span><?= !empty($details['orderdate']) ? date('F d, Y', strtotime($details['order_date'])) : 'N/A' ?></span>

                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-semibold">Status:</span>
                                <span class="badge 
                                    <?= !empty($details['paymet_status']) && $details['payment_status'] === 'Claimed' 
                                        ? 'bg-success' 
                                        : 'bg-warning text-dark' ?>">
                                    <?= !empty($details['paymet_status']) 
                                        ? htmlspecialchars($details['payment_status']) 
                                        : 'N/A' ?>
                                </span>

                                </div>
                                <div class="mb-2">
                                    <span class="fw-semibold">Claimed Date & Time:</span>
                                    <span><?= !empty($details['orderdate']) ? date('F d, Y h:i A', strtotime($details['order_date'])) : 'N/A' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Table -->
                <div class="card shadow-sm mb-3">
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

                <!-- History -->
                <div class="card shadow-sm mb-3">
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
                            case 'Ready to Pickup': 
                                $circleClass = 'bg-info text-dark'; 
                                $icon = 'bi-box-seam'; 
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

                <!-- Payment + Status Container -->
                <!-- <div class="payment-box row equal-box">
                    <div class="col-md-6 mb-3">
                        <p class="fw-semibold">Payment Method: ONLINE</p>
                        <p><span class="label-title">Amount Due:</span> <span class="amount-due">₱440.00</span></p>
                        <div class="mb-2">
                        <label class="label-title">Transaction Reference No.:</label>
                        <input type="text" class="form-control mt-1">
                        </div>
                        <button class="btn btn-red w-100">Confirm Payment</button>
                    </div>
                </div> -->
            </div>
        </div>
    </main>

    <label for="sidebar-toggle" class="overlay"></label>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>
