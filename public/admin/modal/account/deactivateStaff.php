<?php
    $staffID = $_POST['id'] ?? '';

    if (empty($staffID)) {
        echo "<p class='text-danger'>Invalid student ID.</p>";
        exit;
    }

    $name = $_POST['name'] ?? null;
    ?>

    <!-- Deactivate Account Modal -->
    <div class="modal fade" id="deactivateAccountModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="deactivateAccountLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deactivateAccountLabel">Confirm Account Deactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Are you sure you want to <strong class="text-danger">DEACTIVATE</strong> the account of
                        <strong id="deactivateAccountUserName"><?= htmlspecialchars($name) ?></strong>?
                    </p>
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Reason</label>
                        <textarea id="deactivateReason" class="form-control" rows="2" placeholder="e.g. Resignation, inactive user,..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger btn-sm" id="confirmDeactivateAccount">Deactivate Account</button>
                </div>
            </div>
        </div>
    </div>


<script>
        // Update
        $(document).on('click', '#confirmDeactivateAccount', function() {
            const $btn = $(this);
            const staffID = <?= json_encode($staffID) ?>;
            const reason = $('#deactivateReason').val();

            if (!reason.trim()) {
                notyf.error('Please provide a reason for deactivation.');
                return;
            }

            $btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
            `);

            $.ajax({
                url: '/bsucart/api/admin/account/deactivateStaff.php',
                type: 'POST',
                data: { staffID, reason },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        notyf.success(response.message || `Account deactivated successfully!`);
                       
                        const modalEl = document.getElementById('deactivateAccountModal');
                        bootstrap.Modal.getInstance(modalEl).hide();
                        $(modalEl).remove();

                        $('#viewStaffModal').remove();
                        $('.modal-backdrop').remove();

                        $('#viewAccountModalContainer').load('/bsucart/public/admin/modal/viewStaff.php?id=' + encodeURIComponent(staffID), function() {
                            const modalEl = document.getElementById('viewStaffModal');
                            const bsModal = new bootstrap.Modal(modalEl);
                            bsModal.show();


                            $(modalEl).on('hidden.bs.modal', function() {
                                $(this).remove();
                                $('.modal-backdrop').remove();
                                $('#actionAccountModalContainer').empty();
                            });
                        });

                        if (window.staffTable) {
                            window.staffTable.ajax.reload(null, false);
                        }

                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message || "Failed to deactivate account. Try again!",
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
                    $btn.prop('disabled', false).html('<i class="bi bi-x-circle me-1"></i> Deactivate Account');
                }



            });
        });

</script>
