<?php
    $orderRef = $_POST['order_reference'] ?? null;
    $orderNote = $_POST['order_note'] ?? '';
    $totalAmount = $_POST['total_amount'] ?? null;

    if (!$orderRef || !$totalAmount) {
        exit('<div class="text-danger p-3">Invalid order data.</div>');
    }
?>

<!-- Onsite Payment Modal -->
<div class="modal fade" id="onsitePaymentModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="onsitePaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">

            <!-- Header -->
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-semibold" id="onsitePaymentModalLabel">
                    <i class="bi bi-cash-stack me-2"></i> Onsite Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-cash text-success" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-1 fs-5 fw-semibold text-dark">Confirm onsite payment for this order</p>
                </div>

                <div class="border rounded p-3 bg-light mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold text-secondary">Order Reference:</span>
                        <span class="fw-bold text-dark" id="orderReference"><?= htmlspecialchars($orderRef) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold text-secondary">Notes:</span>
                        <span class="fw-bold text-dark" id="orderNote"><?= htmlspecialchars($orderNote) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold text-secondary">Amount to Pay:</span>
                        <span class="fw-bold text-success" id="totalAmount">₱<?= number_format(htmlspecialchars($totalAmount), 2) ?></span>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="paymentAmount" class="form-label fw-semibold">Amount Paid <span class="text-danger">*</span></label>
                    <input type="number" id="paymentAmount" class="form-control" placeholder="0.00" step="0.01" min="0" max="<?= number_format(htmlspecialchars($totalAmount), 2) ?>" required>
                </div>

                <!-- <div class="mb-3">
                    <label for="paymentNote" class="form-label fw-semibold">Payment Note (optional)</label>
                    <input type="text" id="paymentNote" class="form-control" placeholder="e.g. Paid in full, partial payment...">
                </div> -->
            </div>

            <!-- Footer -->
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-success px-4" id="confirmPaymentBtn">
                    <i class="bi bi-cash-stack me-1"></i> Confirm Payment
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).off('click', '#confirmPaymentBtn').on('click', '#confirmPaymentBtn', function() {
        const $btn = $(this);
        const orderReference = $('#orderReference').text().trim();
        const paymentAmount = parseFloat($('#paymentAmount').val()) || 0;
        const totalAmount = parseFloat('<?= $totalAmount ?>');
        // const paymentNote = $('#paymentNote').val().trim();


        if (!orderReference) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Invalid order reference. Try again!",
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }

        if (paymentAmount <= 0 || paymentAmount > totalAmount || paymentAmount < totalAmount) {
            notyf.error('Please enter a valid payment amount.');
            return;
        }


        $btn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
        `);

        $.ajax({
            url: '../../api/admin/order/onsitePayment.php',
            type: 'POST',
            data: {
                order_reference: orderReference,
                payment_amount: paymentAmount,
                // payment_note: paymentNote
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    notyf.success(response.message || 'Payment successfully recorded.');


                    const modalEl = document.getElementById('onsitePaymentModal');
                    bootstrap.Modal.getInstance(modalEl).hide();
                    $(modalEl).remove();

                    $('#viewOrderModal').remove();
                    $('.modal-backdrop').remove();

                    $('#viewOrderModalContainer').load('modal/manageOrder.php?id=' + encodeURIComponent(orderReference), function() {
                        const modalEl = document.getElementById('viewOrderModal');
                        const bsModal = new bootstrap.Modal(modalEl);
                        bsModal.show();

                        $(modalEl).on('hidden.bs.modal', function () {
                            $(this).remove();
                            $('.modal-backdrop').remove();
                            $('#actionModalContainer').empty();
                        });
                    });

                    if (window.ordersTable) {
                        window.ordersTable.ajax.reload(null, false);
                    }
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message || "Failed to record payment. Try again!",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: response.message || 'An error occurred while processing the payment.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-cash-stack me-1"></i> Confirm Payment');
            }
        });
    });
</script>
