<?php

    require_once __DIR__ . '/../../../controllers/OrderController.php';
    require_once __DIR__ . '/../../../controllers/TransactionController.php';
    require_once __DIR__ . '/../../../config/helpers.php';

    $orderRef = $_GET['order_reference'];

    $controller = new OrderController();
    $result = $controller->fetchOrderDetails($orderRef);
    
    $order = $result['data'];

    $controller = new TransactionController();
    $result = $controller->fetchOnlineTransactionDetails($orderRef);
    
    $transaction = $result['data'];

    $isRefunded = false;
    if ($transaction['status'] === 'Refunded') {
        $isRefunded = true;
        $result = $controller->fetchRefundDetails($orderRef);
        $refund = $result['data'];
    } 




?>

<!-- Transaction Information Modal -->
    <div class="modal fade" id="viewTransactionModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-labelledby="viewTransactionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="viewTransactionModalLabel">View Transaction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <?php
                        echo "<pre>";
                        // print_r($order);
                        // print_r($refund);
                        echo "</pre>";
                    
                    ?>
                    <!-- Order Header -->
                    <div class="mb-4 p-1 d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3 gap-md-4">
                        <div class="flex-grow-1">
                            <h5 class="mb-1 fw-bold" >Transaction ID: <span class="text-primary order-reference" id="transactionID" > <?= $transaction['transaction_id'] ?></span></h5>
                            <small class="text-muted"  >Order Reference: <strong id="orderReference"><?= $transaction['order_reference'] ?></strong></small>
                        </div>
                        <?php
                            // echo "<pre>";
                            // print_r($details);
                            // echo "</pre>";
                        ?>
                        <div class="d-flex align-items-center gap-2 me-3 flex-wrap">
                            <div class="d-flex align-items-center">
                                <span class="fw-semibold me-2 fs-6">Status:</span>
                                <?php
                                    $badgeClass = '';
                                    switch ($transaction['status']) {
                                        case 'Refunded':    
                                            $badgeClass = 'bg-primary';
                                            break;
                                        case 'Success':        
                                            $badgeClass = 'bg-success';
                                            break;
                                        case 'Pending':
                                            $badgeClass = 'bg-warning';
                                            break;
                                        case 'Failed':
                                            $badgeClass = 'bg-danger';
                                            break;
                                        default:
                                            $badgeClass = 'bg-secondary';
                                    }
                                ?>
                                <span class="badge <?= $badgeClass ?> fs-6 p-2">
                                    <?= htmlspecialchars($transaction['status']) ?>
                                </span>

                            </div>
                        </div>

                    </div>
                    <?php 
                        $statusCount = !empty($statusHistory) ? count($statusHistory) : 0;
                        $colStatus = $statusCount > 4 ? 'col-12' : 'col-8';
                        $colActions = $statusCount > 4 ? 'col-12' : 'col-4';
                    ?>

                    <div class="row g-2">

                        <div class="col-12">
                            <div class="row g-2">

                                <!-- Student Info -->
                                <div class="col-md-6">
                                    <div class="card shadow-sm h-100">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold mb-3">Student Information</h6>
                                            <hr>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Full Name:</span>
                                                <span><?= htmlspecialchars($order['profile_firstname'] . " " . $order['profile_lastname']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Email:</span>
                                                <span><?= htmlspecialchars($order['user_email']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">SR Code:</span>
                                                <span><?= htmlspecialchars($order['profile_srcode']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="fw-semibold">Mobile:</span>
                                                <span><?= htmlspecialchars($order['profile_number']) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Info -->
                                <div class="col-md-6">
                                    <div class="card shadow-sm h-100">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold mb-3">Order Information</h6>
                                            <hr>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Order Status</span>
                                                <span class="badge <?php 
                                                    if ($order['order_status'] == 'Pending'){
                                                        echo 'bg-warning text-dark';
                                                    } else if ($order['order_status'] == 'Rejected' || $order['order_status'] == 'Cancelled'){
                                                        echo 'bg-danger text-white';
                                                    } else if ($order['order_status'] == 'Completed'){
                                                        echo 'bg-success text-white';
                                                    } else {
                                                        echo 'bg-secondary text-white';
                                                    }
                                                    ?>
                                                ">
                                                    <?= htmlspecialchars($order['order_status']) ?>
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Date/Time</span>
                                                <span><?= date('F d, Y h:i A', strtotime($order['order_date'])) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Mode of Payment</span>
                                                <span><?= ucfirst(htmlspecialchars($transaction['mop'])) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Total Amount</span>
                                                <span class="fw-bold text-success">₱<?= number_format($order['total_amount'], 2) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Transaction -->
                                <div class="<?= $isRefunded ? 'col-md-6' : 'col-md-12'; ?>">
                                    <div class="card shadow-sm">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="fw-bold mb-0">Transaction Details</h6>

                                                <?php if ($transaction['status'] === 'Success' && ($order['order_status'] == 'Cancelled' || $order['order_status'] == 'Rejected')) : ?>
                                                    <button class="btn btn-danger btn-sm" id="processRefund" 
                                                        data-order-reference="<?= htmlspecialchars($transaction['order_reference']) ?>">
                                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Process Refund
                                                    </button>
                                                <?php endif; ?>
                                            </div>

                                            <hr>

                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Wallet Type</span>
                                                <?php
                                                    $type = strtolower($transaction['type']);

                                                    $typeClass = match($type) {
                                                        'gcash' => 'bg-primary text-white',
                                                        'paymaya', 'maya' => 'bg-success text-white',
                                                        'card' => 'bg-dark text-white',
                                                        default => 'bg-secondary text-white'
                                                    };

                                                    $typeIcon = match($type) {
                                                        'gcash' => 'bi-phone',
                                                        'paymaya', 'maya' => 'bi-wallet2',
                                                        'card' => 'bi-credit-card',
                                                        default => 'bi-question-circle'
                                                    };
                                                ?>
                                                <span class="badge <?= $typeClass ?> px-2 py-2 fs-6">
                                                    <i class="bi <?= $typeIcon ?> me-1"></i>
                                                    <?= strtoupper(htmlspecialchars($transaction['type'])) ?>
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Amount</span>
                                                <span class="fw-semibold " id="totalAmount">₱ <?= htmlspecialchars($transaction['amount']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Fee</span>
                                                <span class="fw-semibold  text-danger">₱ <?= htmlspecialchars($transaction['fee']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Net Amount</span>
                                                <span class="fw-semibold text-primary">₱ <?= htmlspecialchars($transaction['net_amount']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="fw-semibold">Paid at</span>
                                                <span><?= date('F d, Y h:i A', strtotime($transaction['paid_at'])) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Refund -->
                                <div class="col-md-6 <?php if (!$isRefunded) echo 'd-none'; ?>">
                                    <div class="card shadow-sm">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="fw-bold mb-0">Refund Details</h6>
                                            </div>

                                            <hr>

                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Refund Method</span>
                                                <?php
                                                    $type = $refund['refund_method'];

                                                    $typeClass = match($type) {
                                                        'GCASH' => 'bg-primary text-white',
                                                        'MAYA', 'PAYMAYA' => 'bg-success text-white',
                                                        'BANK TRANSFER' => 'bg-dark text-white',
                                                        'CASH' => 'bg-info text-white',
                                                        default => 'bg-secondary text-white'
                                                    };

                                                    $typeIcon = match($type) {
                                                        'GCASH' => 'bi-phone',
                                                        'MAYA', 'PAYMAYA' => 'bi-wallet2',
                                                        'BANK TRANSFER' => 'bi-credit-card',
                                                        'CASH' => 'bi-cash-stack',
                                                        default => 'bi-question-circle'
                                                    };
                                                ?>
                                                <span class="badge <?= $typeClass ?> px-2 py-2 fs-6">
                                                    <i class="bi <?= $typeIcon ?> me-1"></i>
                                                    <?= strtoupper(htmlspecialchars($refund['refund_method'])) ?>
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Amount</span>
                                                <span class="fw-semibold text-success">₱ <?= htmlspecialchars($refund['refund_amount']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Status</span>
                                                <span><?php 
                                                    if ($refund['refund_status'] == 'Pending'){
                                                        echo '<span class="badge bg-warning text-dark">Pending</span>';
                                                    } else if ($refund['refund_status'] == 'Success'){
                                                        echo '<span class="badge bg-success text-white">Completed</span>';
                                                    } else {
                                                        echo '<span class="badge bg-secondary text-white">'.htmlspecialchars($refund['refund_status']).'</span>';
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="fw-semibold">Reference #</span>
                                                <span><?= htmlspecialchars($refund['refund_reference']) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="fw-semibold">Refund at</span>
                                                <span><?= date('F d, Y h:i A', strtotime($refund['refund_date'])) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- <div class="col-12 col-xl-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">PayMongo Raw Response</h6>

                                    <div style="
                                        max-height: 400px;
                                        overflow-y: auto;
                                        overflow-x: auto;
                                        background: #f8f9fa;
                                        padding: 15px;
                                        border-radius: 8px;
                                        border: 1px solid #dee2e6;
                                    ">
                                    <pre class="small mb-0" style="
                                        white-space: pre;
                                        min-width: max-content;
                                    "><?php
                                    if (!empty($transaction['raw_response'])) {
                                        echo htmlspecialchars(json_encode(json_decode($transaction['raw_response'], true), JSON_PRETTY_PRINT));
                                    } else {
                                        echo "No raw response available.";
                                    }
                                    ?></pre>
                                    </div>
                                </div>
                            </div>
                        </div> -->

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
    $(document).off('click', '#processRefund').on('click', '#processRefund', function() {
        const orderRef = $('#orderReference').text().trim();
        const totalAmount = $('#totalAmount').text().trim().replace('₱', '').trim();
        const transactionID = $('#transactionID').text().trim();   

        $('#actionModalContainer').load('/bsucart/public/admin/modal/transaction/refundPayment.php', {
            order_reference: orderRef,
            total_amount: totalAmount,
            transaction_id: transactionID
        }, function() {
            const modalEl = document.getElementById('refundModal');
            if (!modalEl) return;

            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            if (window.OnlinePaymentTable) {
                window.OnlinePaymentTable.ajax.reload(null, false);
            }

            modalEl.addEventListener('hidden.bs.modal', function() {
                modalEl.remove();
            }, { once: true }); 
        });
    });

</script>

