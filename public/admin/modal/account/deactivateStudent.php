<?php
    $studentID = $_POST['id'] ?? '';

    if (empty($studentID)) {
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
                        <textarea id="deactivateReason" class="form-control" rows="2" placeholder="e.g. Violation, inactive user, policy breach..." required></textarea>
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
            const studentID = <?= json_encode($studentID) ?>;
            const reason = $('#deactivateReason').val();

            if (!reason.trim()) {
                notyf.error('Please provide a reason for deactivation.');
                return;
            }

            $btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...
            `);

            $.ajax({
                url: '/bsucart/api/admin/account/deactivateStudent.php',
                type: 'POST',
                data: { studentID, reason },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: response.message || "Account deactivated successfully!",
                            timer: 2000,
                            showConfirmButton: false
                        });

                        const modalEl = document.getElementById('deactivateAccountModal');
                        bootstrap.Modal.getInstance(modalEl).hide();
                        $(modalEl).remove();

                        $('#viewStudentModal').remove();
                        $('.modal-backdrop').remove();

                        $('#viewAccountModalContainer').load('/bsucart/public/admin/modal/viewStudent.php?id=' + encodeURIComponent(studentID), function() {
                            const modalEl = document.getElementById('viewStudentModal');
                            const bsModal = new bootstrap.Modal(modalEl);
                            bsModal.show();


                            $(modalEl).on('hidden.bs.modal', function() {
                                $(this).remove();
                                $('.modal-backdrop').remove();
                                $('#actionAccountModalContainer').empty();
                            });
                        });
                        // Refresh the student table if it exists
                        if (window.studentTable) {
                            window.studentTable.ajax.reload(null, false);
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
