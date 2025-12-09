<?php

    $staffID = $_POST['id'] ?? '';

    if (empty($staffID)) {
        echo "<p class='text-danger'>Invalid student ID.</p>";
        exit;
    }

    $name = $_POST['name'] ?? null;


?>

<!-- Activate Account Modal -->
<div class="modal fade" id="activateAccountModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="activateAccountLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="activateAccountLabel">Confirm Account Activation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>
                    Are you sure you want to <strong class="text-success">ACTIVATE</strong> the account of
                    <strong id="activateAccountUserName"><?= $name ?></strong>?
                </p>
                <div class="mt-3">
                    <label class="form-label fw-semibold">Reason</label>
                    <textarea id="activateReason" class="form-control" rows="2" placeholder="e.g. User request, reactivation,..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success btn-sm" id="confirmActivateAccount">Activate Account</button>
            </div>
        </div>
    </div>
</div>


<script>
        // Update
        $(document).off('click', '#confirmActivateAccount').on('click', '#confirmActivateAccount', function() {
            const $btn = $(this);
            const staffID = <?= json_encode($staffID) ?>;
            const reason = $('#activateReason').val();

            if (!reason.trim()) {
                notyf.error('Please provide a reason for activation.');
                return;
            }

            $btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
            `);

            $.ajax({
                url: '/bsucart/api/admin/account/activateStaff.php',
                type: 'POST',
                data: { staffID, reason },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // notyf.success(response.message || "Account activated successfully!");

                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: response.message || "Account activated successfully!",
                            timer: 2000,
                            showConfirmButton: false
                        });

                        const modalEl = document.getElementById('activateAccountModal');
                        bootstrap.Modal.getInstance(modalEl).hide();
                        $(modalEl).remove();

                        $('#viewStaffModal').remove();
                        $('.modal-backdrop').remove();

                        $('#viewAccountModalContainer').load('/bsucartpublic/admin/modal/viewStaff.php?id=' + encodeURIComponent(staffID), function() {
                            const modalEl = document.getElementById('viewStaffModal');
                            const bsModal = new bootstrap.Modal(modalEl);
                            bsModal.show();


                            $(modalEl).on('hidden.bs.modal', function() {
                                $(this).remove();
                                $('.modal-backdrop').remove();
                                $('#actionAccountModalContainer').empty();
                            });
                        });

                        // Refresh the student table if it exists
                        if (window.staffTable) {
                            window.staffTable.ajax.reload(null, false);
                        }
                        
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message || "Failed to activate account. Try again!",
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
                    $btn.prop('disabled', false).html('<i class="bi bi-x-circle me-1"></i> Activate Account');
                }



            });
        });

</script>