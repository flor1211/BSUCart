<?php

    require_once __DIR__ . '/../../../controllers/OrderController.php';
    require_once __DIR__ . '/../../../config/helpers.php';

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


<!-- Order Information Modal -->
    <div class="modal fade" id="viewOrderModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-labelledby="viewOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="viewOrderModalLabel">View Order</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Order Header -->
                    <div class="mb-4 p-1 bg-light rounded shadow-sm d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3 gap-md-4">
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

                            </div>
                        </div>

                    </div>
                    <?php 
                        $statusCount = !empty($statusHistory) ? count($statusHistory) : 0;
                        $colStatus = $statusCount > 4 ? 'col-12' : 'col-8';
                        $colActions = $statusCount > 4 ? 'col-12' : 'col-4';
                    ?>
                    <!-- Status Timeline & Actions -->
                    <div class="row g-3 mb-3">
                        <div class="<?= $colStatus ?>">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-2 mb-sm-3 mb-md-3 mb-lg-2">Order Status History</h6>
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
                                                    case 'Ready to Pick Up': 
                                                        $circleClass = 'bg-info text-dark'; 
                                                        $icon = 'bi-box-seam'; 
                                                        break;
                                                    case 'Paid': 
                                                        $circleClass = 'bg-info text-dark'; 
                                                        $icon = 'bi-credit-card'; 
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

                        <div class="<?= $colActions ?>">
                            <div class="card shadow-sm">
                                <?php if ($colActions === 'col-12'): ?>
                                <div class="card-body">
                                    <h6 class="fw-bold">Actions</h6>
                                        <div class="row g-2">
                                            <div class="col-3">
                                                <a href="/bsucart/public/receipt.php?id=<?= $details['order_reference'] ?>" class="btn btn-primary w-100 h-100 <?php if ($details['order_status'] != 'Completed') echo "disabled" ?>">
                                                    <i class="bi bi-receipt"></i> View Receipt
                                                </a>
                                            </div>
                                            <!-- <div class="col-3">
                                                <button class="btn btn-info w-100 h-100 <?php if ($details['order_status'] == 'Completed' || $details['order_status'] == 'Cancelled' || $details['order_status'] == 'Rejected') echo "disabled" ?>">
                                                    <i class="bi bi-envelope-arrow-up"></i> Send SMS
                                                </button>
                                            </div> -->
                                            <!-- <div class="col-3">
                                                <button class="btn btn-warning w-100 h-100 <?php if ($details['order_status'] == 'Completed' || $details['order_status'] == 'Cancelled' || $details['order_status'] == 'Rejected' || $details['pickup_date'] == null) echo "disabled" ?>">
                                                    <i class="bi bi-envelope-arrow-up"></i> Remind
                                                </button>
                                            </div> -->
                                            <!-- <div class="col-3">
                                                <button class="btn btn-danger w-100 h-100 <?php if ($details['order_status'] == 'Completed' || $details['order_status'] == 'Cancelled' || $details['order_status'] == 'Rejected') echo "disabled" ?>">
                                                    <i class="bi bi-check2-circle me-1"></i> Ano pa
                                                </button>
                                            </div> -->
                                        </div>
                                <?php else: ?>
                                <div class="card-body mb-2">    
                                    <h6 class="fw-bold mb-3">Actions</h6>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <button class="btn btn-primary w-100 h-100 <?php if ($details['order_status'] != 'Completed') echo "disabled" ?>">
                                                    <i class="bi bi-receipt"></i> View Receipt
                                                </button>
                                            </div>
                                            <!-- <div class="col-6">
                                                <button class="btn btn-info w-100 h-100 <?php if ($details['order_status'] == 'Completed' || $details['order_status'] == 'Cancelled' || $details['order_status'] == 'Rejected') echo "disabled" ?>">
                                                    <i class="bi bi-envelope-arrow-up"></i> Send SMS
                                                </button>
                                            </div>
                                            <div class="col-6">
                                                <button class="btn btn-warning w-100 h-100 <?php if ($details['order_status'] == 'Completed' || $details['order_status'] == 'Cancelled' || $details['order_status'] == 'Rejected' || $details['pickup_date'] == null) echo "disabled" ?>">
                                                    <i class="bi bi-bell"></i> Remind
                                                </button>
                                            </div>
                                            <div class="col-6">
                                                <button class="btn btn-danger w-100 h-100 <?php if ($details['order_status'] == 'Completed' || $details['order_status'] == 'Cancelled' || $details['order_status'] == 'Rejected') echo "disabled" ?>">
                                                    <i class="bi bi-check2-circle me-1"></i> Ano pa
                                                </button>
                                            </div> -->
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Student & Order Info Cards -->
                    <div class="row g-2 mb-2">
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
                        <div class="col-12 col-xl-4">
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

                <div class="modal-footer">
                    <!-- <a type="button" class="btn btn-primary btn-md" href="orderlogging.php?id=</?= $details['order_reference'] ?>">View More Details</a> -->
                    <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal">Back</button>
                </div>
            </div>
        </div>
    </div>


<div id="actionModalContainer"></div>

<script>
    /* ============================
    Accept Order
    ============================ */
    $(document).off('click', '#acceptOrderBtn').on('click', '#acceptOrderBtn', function() {
        const $btn = $(this);
        const orderReference = $('#orderReference').text().trim();

        if (!orderReference) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Unable to accept order. Try again!",
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }

        $btn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
        `);

        $.ajax({
            url: '/bsucart/api/admin/order/acceptOrder.php',
            type: 'POST',
            data: { order_reference: orderReference },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                
                    notyf.success(response.message || "Order accepted successfully!");


                    const oldModal = bootstrap.Modal.getInstance(document.getElementById('viewOrderModal'));
                    if (oldModal) oldModal.hide();

                    $('#viewOrderModal').remove();
                    $('.modal-backdrop').remove();

                    $('#viewOrderModalContainer').load('modal/manageOrder.php?id=' + encodeURIComponent(orderReference), function() {
                        const modalEl = document.getElementById('viewOrderModal');
                        const bsModal = new bootstrap.Modal(modalEl);
                        bsModal.show();
                    });

                    // Reload table if exists
                    if (window.ordersTable) window.ordersTable.ajax.reload(null, false);
                    
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message || "Unable to accept order.",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "An error occured while accepting this order. Please try again later.",
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Accept');
            }
        });
    });


    /* ============================
    Reject Order
    ============================ */
    $(document).off('click', '#rejectOrderBtn').on('click', '#rejectOrderBtn', function() {
        const orderRef = $('.order-reference').text().trim();
        const totalAmount = $('.total-amount').text().trim();

        $('#actionModalContainer').load('/bsucart/public/admin/modal/rejectOrder.php', {
            order_reference: orderRef,
            total_amount: totalAmount
        }, function() {
            const modalEl = document.getElementById('rejectOrderModal');
            if (!modalEl) return;

            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            // Remove modal when hidden
            modalEl.addEventListener('hidden.bs.modal', function() {
                modalEl.remove();
            }, { once: true });
        });
    });


    /* ============================
    Cancel Order
    ============================ */
    $(document).off('click', '#cancelOrderBtn').on('click', '#cancelOrderBtn', function() {
        const orderRef = $('.order-reference').text().trim();
        const totalAmount = $('.total-amount').text().trim();

        $('#actionModalContainer').load('/bsucart/public/admin/modal/cancelOrder.php', {
            order_reference: orderRef,
            total_amount: totalAmount
        }, function() {
            const modalEl = document.getElementById('cancelOrderModal');
            if (!modalEl) return;

            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            modalEl.addEventListener('hidden.bs.modal', function() {
                modalEl.remove();
            }, { once: true });
        });
    });
</script>

<script>
    /* ============================
    Onsite payment
    ============================ */
    $(document).off('click', '#editPaymentBtn').on('click', '#editPaymentBtn', function() {
        const orderRef = $('.order-reference').text().trim();
        const orderNote = $('.order-note').text().trim();
        const amountText = $('.total-amount').text().trim();
        const amount = parseFloat(amountText.replace('₱', '').replace(',', ''));


        $('#actionModalContainer').load('/bsucart/public/admin/modal/payOnsite.php', {
            order_reference: orderRef,
            order_note: orderNote,
            total_amount: amount
        }, function() {
            const modalEl = document.getElementById('onsitePaymentModal');
            if (!modalEl) return;

            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            modalEl.addEventListener('hidden.bs.modal', function() {
                modalEl.remove();
            }, { once: true });
        });
    });


    /* ============================
    Set Pickup Date
    ============================ */
    $(document).off('click', '#editPickUpBtn').on('click', '#editPickUpBtn', function() {
        const orderRef = $('.order-reference').text().trim();
        const orderNote = $('.order-note').text().trim();

        $('#actionModalContainer').load('/bsucart/public/admin/modal/updatePickupInfo.php', {
            order_reference: orderRef,
            order_note: orderNote
        }, function() {
            const modalEl = document.getElementById('setPickupModal');
            if (!modalEl) return;

            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            modalEl.addEventListener('hidden.bs.modal', function() {
                modalEl.remove();
            }, { once: true });
        });
    });

    /* ============================
    Claim Order
    ============================ */
    $(document).off('click', '#claimOrderBtn').on('click', '#claimOrderBtn', function() {
        const orderRef = $('.order-reference').text().trim();
        const orderNote = $('.order-note').text().trim();

        $('#actionModalContainer').load('/bsucart/public/admin/modal/claimOrder.php', {
            order_reference: orderRef,
            order_note: orderNote
        }, function() {
            const modalEl = document.getElementById('claimOrderModal');
            if (!modalEl) return;

            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            modalEl.addEventListener('hidden.bs.modal', function() {
                modalEl.remove();
            }, { once: true });
        });
    });
</script>




