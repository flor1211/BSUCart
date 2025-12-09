
<?php
    $studentID = $_POST['id'] ?? '';

    require_once __DIR__ . '/../../../../controllers/UserController.php';
    $userController = new UserController();
    $profile = $userController->fetchStaffProfile($studentID);
    $data = $profile['data'];
?>

<div class="modal fade" id="editStaffModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

            <div class="modal-header bg-primary text-white d-flex align-items-center">
            <div>
                <h5 class="modal-title fw-semibold mb-0">
                    <i class="bi bi-person-lines-fill me-2"></i> Edit Staff Profile
                </h5>
            </div>
            </div>

            <div class="modal-body p-4">
            <form id="editStaffForm" class="row g-4">

                <input type="hidden" id="editStaffID" value="<?= $studentID ?>">

                <div class="col-md-6">
                <label class="form-label fw-semibold">Last Name</label>
                <input type="text" id="editLastname" name="editLastname" class="form-control" 
                        value="<?= htmlspecialchars($data['account_lastname']) ?>" required>
                </div>

                <div class="col-md-6">
                <label class="form-label fw-semibold">First Name</label>
                <input type="text" id="editFirstname" name="editFirstname" class="form-control" 
                        value="<?= htmlspecialchars($data['account_firstname']) ?>" required>
                </div>


                <div class="col-md-6">
                <label class="form-label fw-semibold">Mobile Number</label>
                <div class="input-group">
                    <span class="input-group-text">+63</span>
                    <input type="text" class="form-control" 
                            id="editMobile" name="editMobile" maxlength="10"
                            value="<?= htmlspecialchars($data['account_mobile']) ?>" required>
                </div>
                </div>

                <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" class="form-control bg-light" id="editEmail" name="editEmail"
                        value="<?= htmlspecialchars($data['user_email']) ?>" required>
                </div>

                <div class="col-12">
                <hr class="my-2">
                <small class="text-muted">
                    Only modified fields will be highlighted before saving.
                </small>
                </div>

            </form>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer bg-light rounded-bottom-4">
                <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button class="btn btn-primary rounded-pill px-4" id="saveStaffChanges">
                    <i class="bi bi-check2-circle me-1"></i> Save Changes
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    $(function () {
        $('#editStaffModal').data('originalData', {
            firstname: $('#editFirstname').val().trim(),
            lastname: $('#editLastname').val().trim(),
            mobile: $('#editMobile').val().trim(),
            email: $('#editEmail').val().trim()
        });
    });

    function highlightChanges() {
        const originalData = $('#editStaffModal').data('originalData');

        const currentData = {
            firstname: $('#editFirstname').val().trim(),
            lastname: $('#editLastname').val().trim(),
            mobile: $('#editMobile').val().trim(),
            email: $('#editEmail').val().trim()
        };

        ['firstname','lastname','mobile', 'email'].forEach(field => {
            const input = $('#edit' + field.charAt(0).toUpperCase() + field.slice(1));

            if (currentData[field] !== originalData[field]) {
                input.addClass('border-warning shadow-sm');
            } else {
                input.removeClass('border-warning shadow-sm');
            }
        });
    }

    $(document).on('input', '#editFirstname, #editLastname, #editMobile, #editEmail',highlightChanges);
</script>

<script>
    $(document).off('click', '#saveStaffChanges').on('click', '#saveStaffChanges', function() {

        const btn = $(this);
        highlightChanges();


        const originalData = $('#editStaffModal').data('originalData');

        const currentData = {
            staffID: $('#editStaffID').val(),
            firstname: $('#editFirstname').val().trim(),
            lastname: $('#editLastname').val().trim(),
            mobile: $('#editMobile').val().trim(),
            email: $('#editEmail').val().trim()
        };

        const noChanges =
            currentData.firstname === originalData.firstname &&
            currentData.lastname === originalData.lastname &&
            currentData.mobile === originalData.mobile &&
            currentData.email === originalData.email;

        if (noChanges) {

            const modalEl = document.getElementById('editStaffModal');
            const bsModal = bootstrap.Modal.getInstance(modalEl);

            if (bsModal) bsModal.hide();
            return;
        }

        btn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm"></span> Saving...
        `);

        $.ajax({
            url: '/bsucart/api/admin/account/updateStaffDetails.php',
            type: 'POST',
            data: currentData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: response.message || "Staff details updated successfully!",
                            timer: 2000,
                            showConfirmButton: false
                        });

                    const modalEl = document.getElementById('editStaffModal');
                    bootstrap.Modal.getInstance(modalEl).hide();
                    $(modalEl).remove();

                    $('#viewStaffModal').remove();
                    $('.modal-backdrop').remove();

                    $('#viewAccountModalContainer').load('/bsucart/public/admin/modal/viewStaff.php?id=' + currentData.staffID, function() {
                        const modalEl = document.getElementById('viewStaffModal');
                        new bootstrap.Modal(modalEl).show();
                    });
                    
                    $('#staffTable').DataTable().ajax.reload(null, false);

                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message || "Failed to update staff information.",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i> Save Changes');
            }
        });
    });
</script>
