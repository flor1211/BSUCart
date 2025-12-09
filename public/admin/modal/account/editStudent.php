<?php
    $studentID = $_POST['id'] ?? '';

    require_once __DIR__ . '/../../../../controllers/UserController.php';
    $userController = new UserController();
    $profile = $userController->fetchUserProfile($studentID);
    $data = $profile['data'];
?>

<div class="modal fade" id="editStudentModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">


            <div class="modal-header bg-primary text-white rounded-top-4">
                <div>
                    <h5 class="modal-title fw-semibold">
                    <i class="bi bi-pencil-square me-2"></i>Edit Student Information
                    </h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <form id="editStudentForm" class="row g-3">

                    <input type="hidden" id="editStudentID" value="<?= $studentID ?>">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Last Name</label>
                        <input type="text" id="editLastname" name="editLastname" class="form-control"
                        value="<?= htmlspecialchars($data['profile_lastname']) ?>" required>
                    </div>


                    <div class="col-md-6">
                    <label class="form-label fw-semibold">First Name</label>
                    <input type="text" id="editFirstname" name="editFirstname" class="form-control"
                        value="<?= htmlspecialchars($data['profile_firstname']) ?>" required>
                    </div>


                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SR Code</label>
                        <input type="text" class="form-control bg-light"
                        value="<?= htmlspecialchars($data['profile_srcode']) ?>" readonly disabled>
                    </div>


                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mobile Number</label>
                        <div class="input-group">
                            <span class="input-group-text">+63</span>
                            <input type="text" class="form-control" name="editMobile" maxlength="10" id="editMobile"
                            value="<?= htmlspecialchars($data['profile_number']) ?>">
                        </div>
                    </div>


                    <div class="col-12">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control bg-light"
                        value="<?= htmlspecialchars($data['user_email']) ?>" readonly disabled>
                    </div>


                    <div class="col-12 small text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Fields will highlight when modified.
                    </div>


                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer bg-light rounded-bottom-4">
                <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary rounded-pill px-4" id="saveStudentChanges">
                    <i class="bi bi-save me-1"></i> Save Changes
                </button>
            </div>

        </div>
    </div>
</div>

<button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
<script>
    $(function () {
        $('#editStudentModal').data('originalData', {
            firstname: $('#editFirstname').val().trim(),
            lastname: $('#editLastname').val().trim(),
            mobile: $('#editMobile').val().trim(),
        });
    });

    function highlightChanges() {
        const originalData = $('#editStudentModal').data('originalData');

        const currentData = {
            firstname: $('#editFirstname').val().trim(),
            lastname: $('#editLastname').val().trim(),
            mobile: $('#editMobile').val().trim()
        };

        ['firstname','lastname','mobile'].forEach(field => {
            const input = $('#edit' + field.charAt(0).toUpperCase() + field.slice(1));

            if (currentData[field] !== originalData[field]) {
                input.addClass('border-warning shadow-sm');
            } else {
                input.removeClass('border-warning shadow-sm');
            }
        });
    }

    $(document).on('input', '#editFirstname, #editLastname, #editMobile', highlightChanges);
</script>

<script>
    $(document).off('click', '#saveStudentChanges').on('click', '#saveStudentChanges', function() {

        const btn = $(this);
        highlightChanges()


        const originalData = $('#editStudentModal').data('originalData');

        const currentData = {
            studentID: $('#editStudentID').val(),
            firstname: $('#editFirstname').val().trim(),
            lastname: $('#editLastname').val().trim(),
            mobile: $('#editMobile').val().trim()
        };

        const noChanges =
            currentData.firstname === originalData.firstname &&
            currentData.lastname === originalData.lastname &&
            currentData.mobile === originalData.mobile;

        if (noChanges) {
            notyf.error('No changes detected.');

            const modalEl = document.getElementById('editStudentModal');
            const bsModal = bootstrap.Modal.getInstance(modalEl);

            if (bsModal) bsModal.hide();

            return;
        }

        btn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm"></span> Saving...
        `);

        $.ajax({
            url: '/bsucart/api/admin/account/updateStudentDetails.php',
            type: 'POST',
            data: currentData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {                        
                    Swal.fire({
                        icon: "success",
                        title: "Success",
                        text: response.message || "Student information updated successfully!",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    const modalEl = document.getElementById('editStudentModal');
                    bootstrap.Modal.getInstance(modalEl).hide();
                    $(modalEl).remove();

                    $('#viewStudentModal').remove();
                    $('.modal-backdrop').remove();

                    $('#viewAccountModalContainer').load('/bsucart/public/admin/modal/viewStudent.php?id=' + currentData.studentID, function() {
                        const modalEl = document.getElementById('viewStudentModal');
                        new bootstrap.Modal(modalEl).show();
                    });

                    $('#staffTable').DataTable().ajax.reload(null, false);
                    
                } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message || "Failed to update student information.",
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
