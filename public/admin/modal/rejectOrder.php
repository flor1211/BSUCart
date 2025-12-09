<?php
    $orderRef = $_POST['order_reference'] ?? null;
    $totalAmount = $_POST['total_amount'] ?? null;

    if (!$orderRef || !$totalAmount) {
        exit('<div class="text-danger p-3">Invalid order data.</div>');
    }
?>

<!-- Reject Order Modal -->
<div class="modal fade" id="rejectOrderModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="rejectOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">

            <!-- Header -->
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-semibold" id="rejectOrderModalLabel">
                    <i class="bi bi-x-octagon me-2"></i> Reject Order Confirmation
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-1 fs-5 fw-semibold text-dark">Are you sure you want to reject this order?</p>
                    <p class="text-muted mb-3">This action cannot be undone.</p>
                </div>

                <div class="border rounded p-3 bg-light mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold text-secondary">Order Reference:</span>
                        <span class="fw-bold text-dark" id="orderReference"><?= htmlspecialchars($orderRef) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold text-secondary">Total Amount:</span>
                        <span class="fw-bold text-success" id="orderAmount"><?= htmlspecialchars($totalAmount) ?></span>
                    </div>
                </div>

                <div>
                    <label for="rejectReason" class="form-label fw-semibold">Reason for Rejection <span class="text-danger">*</span></label>
                    <textarea id="rejectReason" class="form-control" rows="3" placeholder="e.g. Invalid payment, suspicious activity, product unavailable..." required></textarea>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-warning px-4" id="confirmRejectOrderBtn">
                    <i class="bi bi-x-octagon me-1"></i> Confirm Reject
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).off('click', '#confirmRejectOrderBtn').on('click', '#confirmRejectOrderBtn', function() {
        const $btn = $(this);
        const orderReference = $('#orderReference').text().trim();
        const reason = $('#rejectReason').val().trim();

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

        $btn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
        `);

        $.ajax({
            url: '/bsucart/api/admin/order/rejectOrder.php',
            type: 'POST',
            data: {
                order_reference: orderReference,
                reason: reason
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    notyf.success(response.message || "Order rejected successfully.");

                    // Close Cancel modal safely
                    const cancelModalEl = document.getElementById('rejectOrderModal');
                    const bsCancel = bootstrap.Modal.getInstance(cancelModalEl);
                    if (bsCancel) bsCancel.hide();
                    $(cancelModalEl).remove();

                    // Reload main viewOrderModal safely
                    const orderRef = response.order_reference || orderReference;

                    // Remove any old viewOrderModal before loading new one
                    $('#viewOrderModal').remove();
                    $('.modal-backdrop').remove();
                    
                    $('#viewOrderModalContainer').load('modal/manageOrder.php?id=' + encodeURIComponent(orderRef), function() {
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
                }  else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message || "Unable to reject order.",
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
                    text: "An error occured while rejecting this order. Please try again later.",
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-x-circle me-1"></i> Confirm Reject');
            }
        });
    });

</script>