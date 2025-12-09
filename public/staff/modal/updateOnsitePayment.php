<?php
    $orderRef = $_POST['order_reference'] ?? null;
    $totalAmount = $_POST['total_amount'] ?? null;

    if (!$orderRef || !$totalAmount) {
        exit('<div class="text-danger p-3">Invalid order data.</div>');
    }
?>

<!-- Set Pickup Date Modal -->
<div class="modal fade" id="setPickupModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="setPickupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">

            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-semibold" id="setPickupModalLabel">
                    <i class="bi bi-calendar-check me-2"></i> Set Pickup Date
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-calendar-event text-primary" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-1 fs-5 fw-semibold text-dark">Schedule a pickup date for this order.</p>
                    <p class="text-muted mb-3">Please ensure the date and time are accurate.</p>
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
                    <label for="pickupDate" class="form-label fw-semibold">Pickup Date <span class="text-danger">*</span></label>
                    <input type="date" id="pickupDate" class="form-control mb-3" required>

                    <label for="pickupTime" class="form-label fw-semibold">Pickup Time <span class="text-danger">*</span></label>
                    <input type="time" id="pickupTime" class="form-control" required>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-primary px-4" id="confirmPickupBtn">
                    <i class="bi bi-calendar-check me-1"></i> Confirm Pickup
                </button>
            </div>

        </div>
    </div>
</div>

<script>
$(document).off('click', '#confirmPickupBtn').on('click', '#confirmPickupBtn', function() {
    const $btn = $(this);
    const orderReference = $('#orderReference').text().trim();
    const pickupDate = $('#pickupDate').val();
    const pickupTime = $('#pickupTime').val();

    if (!orderReference) {
        notyf.error('Invalid order reference.');
        return;
    }
    if (!pickupDate || !pickupTime) {
        notyf.error('Please select both a pickup date and time.');
        return;
    }

    $btn.prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
    `);

    $.ajax({
        url: '../../api/staff/order/setPickupDate.php',
        type: 'POST',
        data: {
            order_reference: orderReference,
            pickup_date: pickupDate,
            pickup_time: pickupTime
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                notyf.success('Pickup date successfully set.');

                const pickupModalEl = document.getElementById('setPickupModal');
                const bsModal = bootstrap.Modal.getInstance(pickupModalEl);
                if (bsModal) bsModal.hide();
                $(pickupModalEl).remove();

                const orderRef = response.order_reference || orderReference;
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
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: response.message || "Failed to set pick up date. Try again!",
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
                text: response.message || "An error occured. Try again!",
                timer: 2000,
                showConfirmButton: false
            });
        },
        complete: function() {
            $btn.prop('disabled', false).html('<i class="bi bi-calendar-check me-1"></i> Confirm Pickup');
        }
    });
});
</script>
