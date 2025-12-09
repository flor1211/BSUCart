<?php
    $orderRef = $_POST['order_reference'] ?? null;
    $orderNote = $_POST['order_note'] ?? null;

    if (!$orderRef) {
        exit('<div class="text-danger p-3">Invalid order data.</div>');
    }
?>

<!-- Claim Order Modal -->
<div class="modal fade" id="claimOrderModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="claimOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">

            <!-- Header -->
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-semibold" id="claimOrderModalLabel">
                    <i class="bi bi-check2-circle me-2"></i> Claim Order
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-bag-check text-success" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-1 fs-5 fw-semibold text-dark">Confirm that this order has been claimed.</p>
                    <p class="text-muted mb-3">This action will mark the order as claimed.</p>
                </div>

                <div class="border rounded p-3 bg-light mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold text-secondary">Order Reference:</span>
                        <span class="fw-bold text-dark" id="orderReference"><?= htmlspecialchars($orderRef) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">                   
                        <span class="fw-semibold text-secondary">Notes:</span>
                        <p class="fw-bold text-dark" id="orderNote"><?= htmlspecialchars($orderNote) ?></p>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-success px-4" id="confirmClaimBtn">
                    <i class="bi bi-check2-circle me-1"></i> Confirm Claim
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).off('click', '#confirmClaimBtn').on('click', '#confirmClaimBtn', function() {
        const $btn = $(this);
        const orderReference = $('#orderReference').text().trim();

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
            url: '../../api/admin/order/claimOrder.php',
            type: 'POST',
            data: {
                order_reference: orderReference
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {

                    Swal.fire({
                        icon: "success",
                        title: "Updated",
                        text: response.message || "Order successfully claimed.",
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Close Claim modal safely
                    const claimModalEl = document.getElementById('claimOrderModal');
                    const bsModal = bootstrap.Modal.getInstance(claimModalEl);
                    if (bsModal) bsModal.hide();
                    $(claimModalEl).remove();

                    // Reload main viewOrderModal safely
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
                        text: response.message || "Failed to confirm claiming order.",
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
                    text: "An error occured while confirming claiming of this order. Please try again later.",
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-check2-circle me-1"></i> Confirm Claim');
            }
        });
    });
</script>
