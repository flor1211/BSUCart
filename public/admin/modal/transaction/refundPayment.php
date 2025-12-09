<?php

    if (!isset($_POST['order_reference']) || !isset($_POST['total_amount']) || !isset($_POST['transaction_id'])) {
        echo "Invalid request.";
        exit;
    }

    $orderReference = $_POST['order_reference'];
    $transactionID = isset($_POST['transaction_id']) ? $_POST['transaction_id'] : 'N/A';
    $totalAmount = $_POST['total_amount'];

?>

<div class="modal fade" id="refundModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="refundModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">

            <!-- Header -->
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-semibold" id="refundModalLabel">
                    <i class="bi bi-journal-check me-2"></i> Record Manual Refund
                </h5>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-receipt-cutoff text-danger" style="font-size: 2.5rem;"></i>
                    <p class="mt-3 mb-1 fs-5 fw-semibold text-dark">Log Manual Refund</p>
                </div>

                <div class="border rounded p-3 bg-light mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold text-secondary">Order Reference:</span>
                        <span class="fw-bold text-dark" id="refundOrderRef"><?= $orderReference ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold text-secondary">Transaction ID:</span>
                        <span class="fw-bold text-dark" id="refundTxnId"><?= $transactionID ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold text-secondary">Original Amount:</span>
                        <span class="fw-bold text-danger" id="totalAmount">₱<?= $totalAmount ?></span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Refund Amount <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control" id="manualRefundAmount" placeholder="Enter refunded amount">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Refund Method</label>
                    <select class="form-select" id="manualRefundMethod">
                        <option value="GCASH">GCash</option>
                        <option value="MAYA">Maya</option>
                        <option value="CASH">Cash</option>
                        <option value="BANK TRANSFER">Bank Transfer</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Refund Reference #</label>
                    <input type="text" class="form-control" id="refundReferenceNo" placeholder="e.g. Bank ref / Receipt no.">
                </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-danger text-white fw-semibold" id="saveRefund">
                    <i class="bi bi-save me-1"></i> Record Refund
                </button>
            </div>

        </div>
    </div>
</div>



<script>
        // Update
        $(document).off('click', '#saveRefund').on('click', '#saveRefund', function() {
            const $btn = $(this);
            const orderRef = $('#refundOrderRef').text().trim();
            const originalAmount =  $('#totalAmount').text().trim().replace('₱', '').trim();
            const amount = $('#manualRefundAmount').val();
            const method = $('#manualRefundMethod').val();
            const referenceNo = $('#refundReferenceNo').val();

            if (!amount || parseFloat(amount) <= 0) {
                notyf.error('Please enter a valid refund amount.');
                return;
            }

            if (parseFloat(amount) > parseFloat(originalAmount)) {
                notyf.error('Refund amount cannot exceed the original amount of ₱' + originalAmount);
                return;
            }
            
            if (!referenceNo.trim()) {
                notyf.error('Please provide a refund reference number.');
                return;
            }

            $btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
            `);

            $.ajax({
                url: '/bsucart/api/admin/payment/refundPayment.php',
                type: 'POST',
                data: { orderRef, amount, method, referenceNo },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: response.message || "Refund recorded successfully!",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        const modalEl = document.getElementById('refundModal');
                        bootstrap.Modal.getInstance(modalEl).hide();
                        $(modalEl).remove();

                        $('#viewTransactionModal').remove();
                        $('.modal-backdrop').remove();

                        $('#viewModalContainer').load('/bsucart/public/admin/modal/viewTransactions.php?order_reference=' + encodeURIComponent(orderRef), function() {
                            const modalEl = document.getElementById('viewTransactionModal');
                            const bsModal = new bootstrap.Modal(modalEl);
                            bsModal.show();


                            $(modalEl).on('hidden.bs.modal', function() {
                                $(this).remove();
                                $('.modal-backdrop').remove();
                                $('#actionModalContainer').empty();
                            });
                        });
                        
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message || "Failed to record refund. Try again!",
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
                        text: "An error occured. Try again later!",
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                complete: function() {
                    $btn.prop('disabled', false).html('<i class="bi bi-x-circle me-1"></i> Record Refund');
                }



            });
        });

</script>
