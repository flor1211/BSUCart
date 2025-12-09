<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-sm">

      <!-- Header -->
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="addStaffModalLabel"><i class="bi bi-person-plus-fill me-2"></i>Add New Staff</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4">
        <form id="staffForm" method="POST" action="/bsucart/api/admin/staff/addStaff.php">

          <h5 class="fw-bold mb-3">Staff Information</h5>
          <hr class="mb-3">

          <div class="row g-3 mb-3">
            <div class="col-md-5">
              <label for="staffLastName" class="form-label fw-semibold">Last Name</label>
              <input type="text" class="form-control shadow-sm" name="staffLastName" id="staffLastName" placeholder="Last name" required>
            </div>
            <div class="col-md-5">
              <label for="staffFirstName" class="form-label fw-semibold">First Name</label>
              <input type="text" class="form-control shadow-sm" name="staffFirstName" id="staffFirstName" placeholder="First Name" required>
            </div>
            <div class="col-md-2">
              <label for="staffMiddleInitial" class="form-label fw-semibold">M.I.</label>
              <input type="text" class="form-control shadow-sm" name="staffMiddleInitial" id="staffMiddleInitial" placeholder="M.I." maxlength="1" required>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label for="staffMobile" class="form-label fw-semibold">Mobile Number</label>
              <div class="input-group shadow-sm">
                <span class="input-group-text" id="countrycode">+63</span>
                <input type="text" class="form-control" placeholder="9123456789" maxlength="10" name="staffMobile" id="staffMobile" aria-label="staffMobile" aria-describedby="countrycode" required>
              </div>
            </div>
            <div class="col-md-6">
              <label for="staffEmail" class="form-label fw-semibold">Email Address</label>
              <input type="email" class="form-control shadow-sm" name="staffEmail" id="staffEmail" placeholder="Email Address" required>
            </div>
          </div>

        </form>
      </div>

      <!-- Footer -->
      <div class="modal-footer bg-light rounded-bottom-4">
          <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
              Cancel
          </button>
          <button type="submit" form="staffForm" class="btn btn-danger rounded-pill px-4">
              <i class="bi bi-person-check-fill me-1"></i> Register Staff
          </button>
      </div>

    </div>
  </div>
</div>

<script>
  // Reset form when modal is closed
  document.getElementById('addStaffModal').addEventListener('hidden.bs.modal', function () {
    this.querySelector('form').reset();
    
      if (window.staffTable) {
          window.staffTable.ajax.reload(null, false);
      }
  });
</script>

<!-- Staff Info Modal -->
<div class="modal fade" id="staffInfoModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="staffInfoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content shadow-sm">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="staffInfoModalLabel"><i class="bi bi-check-circle-fill me-2"></i>Staff Registered Successfully</h5>
      </div>

      <div class="modal-body py-4 px-5">
        <p><strong>Name:</strong> <span id="infoName"></span></p>
        <p><strong>Email:</strong> <span id="infoEmail"></span></p>
        <p><strong>Username:</strong> <span id="infoUsername"></span></p>
        <p><strong>Password:</strong> <span id="infoPassword"></span></p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal"><i class="bi bi-check-lg me-1"></i>Close</button>
      </div>

    </div>
  </div>
</div>


<script>
        document.getElementById('staffForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hide the Add Staff modal
                const addModal = bootstrap.Modal.getInstance(document.getElementById('addStaffModal'));
                addModal.hide();

                // Fill in the staff info modal
                const staff = data.data;
                document.getElementById('infoName').textContent = staff.fullname;
                document.getElementById('infoEmail').textContent = staff.email;
                document.getElementById('infoUsername').textContent = staff.username;
                document.getElementById('infoPassword').textContent = staff.password;

                // Show the staff info modal
                const infoModal = new bootstrap.Modal(document.getElementById('staffInfoModal'));
                infoModal.show();

                // Reset form for next input
                form.reset();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message || 'Failed to register staff.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        })
        .catch(err => {
            console.error('Error:', err);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "An error occured. Try again later!",
                timer: 2000,
                showConfirmButton: false
            });
      });
    });
</script>


