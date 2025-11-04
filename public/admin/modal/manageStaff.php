<!-- Add Product Modal -->
<div class="modal fade" id="addStaffModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="addStaffModalLabel">Add New Staff</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body p-0">

        <form id="staffForm" class="p-3" method="POST" action="../../api/admin/staff/addStaff.php">

            <!-- Product Information --> 
            <div class="m-3">
                <h5 class="fw-bold mb-3">Staff Information</h5>
                <hr class="mb-4">
                <div class="row g-3 mb-4">
                    <div class="com-12 col-md-5">
                        <label for="staffLastName" class="form-label fw-semibold">Last Name</label>
                        <input type="text" class="form-control shadow-sm" name="staffLastName" id="staffLastName" placeholder="Last name" required>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="staffFirstName" class="form-label fw-semibold">First Name</label>
                        <input type="text" class="form-control shadow-sm" name="staffFirstName" id="staffFirstName"  placeholder="First Name" required>
                    </div>
                    <div class="col-12 col-md-2">
                        <label for="staffMiddleInitial" class="form-label fw-semibold">M.I.</label>
                        <input type="text" class="form-control shadow-sm" name="staffMiddleInitial" id="staffMiddleInitial" placeholder="M.I." required>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="staffMobile" class="form-label fw-semibold">Mobile Number</label>
                        <div class="input-group com-12 col-md-6">
                            <span class="input-group-text" id="countrycode">+63</span>
                            <input type="text" class="form-control" placeholder="e.g 9123456789" maxlength="10" name="staffMobile" id="staffMobile" aria-label="staffMobile" aria-describedby="countrycode">
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="staffEmail" class="form-label fw-semibold">Email Address</label>
                        <input type="text" class="form-control shadow-sm" name="staffEmail" id="staffEmail" placeholder="Email Address" required>
                    </div>
                     
                </div>
            </div>
            
        </form>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="staffForm" class="btn btn-danger btn-sm">Register Staff</button>
      </div>
      
    </div>
  </div>
</div>


    <script>
        document.getElementById('addStaffModal').addEventListener('hidden.bs.modal', function () {
            this.querySelector('form').reset();
        });

    </script>


<!-- Staff Info Modal -->
<div class="modal fade" id="staffInfoModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="staffInfoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="staffInfoModalLabel">Staff Registered Successfully</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <p><strong>Name:</strong> <span id="infoName"></span></p>
        <p><strong>Email:</strong> <span id="infoEmail"></span></p>
        <p><strong>Username:</strong> <span id="infoUsername"></span></p>
        <p><strong>Password:</strong> <span id="infoPassword"></span></p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal">OK</button>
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
                document.getElementById('infoName').textContent = "Full Name";
                document.getElementById('infoEmail').textContent = "Email";
                document.getElementById('infoUsername').textContent = staff.username;
                document.getElementById('infoPassword').textContent = staff.password;

                // Show the staff info modal
                const infoModal = new bootstrap.Modal(document.getElementById('staffInfoModal'));
                infoModal.show();

                // Reset form for next input
                form.reset();
            } else {
                alert(data.message || 'Failed to register staff.');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Something went wrong.');
    });
    });
</script>


