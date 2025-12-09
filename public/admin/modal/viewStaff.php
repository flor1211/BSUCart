<?php

    require_once __DIR__ . '/../../../controllers/UserController.php';
    require_once __DIR__ . '/../../../config/helpers.php';

    $userID = $_GET['id'] ?? "";

    $userController = new UserController();

    $profile = $userController->fetchStaffProfile($userID);
    $data = $profile['data'];

    $status = ($data['status'] == 1) ? "Active" : "Inactive";

?>

<!-- View Staff Modal -->
<div class="modal fade" id="viewStaffModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="viewStaffModalLabel">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-sm">

      <!-- Header -->
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="viewStaffModalLabel"><i class="bi bi-person-fill me-2"></i>View Staff</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4">

        <form id="staffForm" class="mb-4" method="POST">

          <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-2 gap-2">

            <h5 class="fw-bold mb-0">Staff Information</h5>
            <span class="me-3">Account Status: <span class="badge <?php echo ($status == "Active") ? 'bg-success' : 'bg-danger'; ?> fs-6 ms-2"><?= $status ?></span></span>
          </div>
          <hr class="mb-3">

          <div class="row g-3 mb-3">
            <div class="col-12 col-md-12 col-lg-9">
              <div class="row g-3 mb-3">
                <div class="col-12 col-md-12 col-lg-6">
                  <label for="staffLastname" class="form-label fw-semibold">Last Name</label>
                  <input type="text" class="form-control shadow-sm" name="staffLastname" id="staffLastname" placeholder="Last name" value="<?= htmlspecialchars($data['account_lastname']) ?>"  readonly>
                </div>
                <div class="col-12 col-md-12 col-lg-6">
                  <label for="staffFirstname" class="form-label fw-semibold">First Name</label>
                  <input type="text" class="form-control shadow-sm" name="staffFirstname" id="staffFirstname" placeholder="First Name" value="<?= htmlspecialchars($data['account_firstname']) ?>"  readonly>
                </div>
              </div>

              <div class="row g-3">
                <div class="col-12 col-md-12 col-lg-5">
                  <label for="staffMobile" class="form-label fw-semibold">Mobile Number</label>
                  <div class="input-group shadow-sm">
                    <span class="input-group-text" id="countrycode">+63</span>
                    <input type="text" class="form-control" placeholder="9123456789" maxlength="10" name="staffMobile" id="staffMobile" aria-label="staffMobile" aria-describedby="countrycode" value="<?= htmlspecialchars($data['account_mobile']) ?>"  readonly>
                  </div>
                </div>
                <div class="col-12 col-md-12 col-lg-7">
                  <label for="staffEmail" class="form-label fw-semibold">Email Address</label>
                  <input type="email" class="form-control shadow-sm" name="staffEmail" id="staffEmail" placeholder="Email Address" value="<?= htmlspecialchars($data['user_email']) ?>"  readonly>
                </div>
              </div>
            </div> 

            <div class="col-12 col-md-12 col-lg-3 d-flex flex-row flex-lg-column flex-wrap gap-2">

              <button type="button" class="btn btn-primary btn-sm" id="editDetails">
                <i class="bi bi-pencil me-1"></i> Edit Details
              </button>

              <?php if ($status == 'Inactive'){ ?>
                <button type="button" class="btn btn-success btn-sm" id="activateAccount">
                  <i class="bi bi-check-circle me-1"></i> Activate
                </button>
              <?php } else if ($status == 'Active'){ ?>
                <button type="button" class="btn btn-warning btn-sm" id="deactivateAccount">
                  <i class="bi bi-lock me-1"></i> Deactivate
                </button>
              <?php }?>

              <!-- <button type="button" class="btn btn-danger btn-sm">
                <i class="bi bi-archive me-1"></i> Archive
              </button> -->

            </div>


          </div>

        </form>
        
        <div class="row g-3 mb-3">
          <!-- <div class="col-12 col-lg-8">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-0 gap-2">
              <h5 class="fw-bold mb-0">Orders</h5>
            </div>
            <hr class="mb-1">
            <div class="row g-2 mt-2 mb-2">
              <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center bg-light">
                  <small class="text-muted">Total Orders</small>
                  <h6 class="fw-bold mb-0" id="kpiTotalOrders">0</h6>
                </div>
              </div>

              <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center bg-light">
                  <small class="text-muted">Pending</small>
                  <h6 class="fw-bold text-warning mb-0" id="kpiPendingOrders">0</h6>
                </div>
              </div>

              <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center bg-light">
                  <small class="text-muted">Completed</small>
                  <h6 class="fw-bold text-success mb-0" id="kpiCompletedOrders">0</h6>
                </div>
              </div>

              <div class="col-6 col-md-3">
                <div class="border rounded p-2 text-center bg-light">
                  <small class="text-muted">Total Spent</small>
                  <h6 class="fw-bold text-danger mb-0" id="kpiTotalSpent">₱0.00</h6>
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-striped align-middle text-nowrap w-100" id="ordersTable">
                <thead class="table-danger">
                    <tr>
                        <th>Order Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div> -->
          <div class="col-12 col-lg-12">
            <h5 class="fw-bold mb-0">Activity Logs</h5>
            <hr class="mb-2">
            <div class="table-responsive">
              <table class="table table-striped align-middle text-nowrap w-100" id="activitylogsTable">
                  <thead class="table-danger">
                      <tr>
                          <th>Activity Type</th>
                          <th>Description</th>
                          <th>Timestamp</th>
                      </tr>
                  </thead>
                  <tbody></tbody>
              </table>
            </div>
          </div>
        </div>

      </div>

      <!-- Footer -->
      <div class="modal-footer bg-light rounded-bottom-4">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 " data-bs-dismiss="modal">Back</button>
      </div>

    </div>
  </div>
</div>
<div id="viewOrderModalContainer"></div>
<div id="actionModalContainer"></div>

<script>
  // Reset form when modal is closed
  document.getElementById('viewStaffModal').addEventListener('hidden.bs.modal', function () {
    this.querySelector('form').reset();
  });
</script>

<!-- Activity Logs Table -->
<script>
  $(document).ready(function () {

      window.activitylogsTable = $('#activitylogsTable').DataTable({
          info: false,
          responsive: true,
          scrollX: false,
          autoWidth: false,
          ajax: {
              url: '/bsucart/api/admin/account/fetchUserActivity.php',
              data: {
                  id: '<?= $userID ?>'
              },
              dataSrc: 'data',
          },
          columns: [
              { data: 'type', orderable: false, responsivePriority: 1},
              { data: 'activity', orderable: false, responsivePriority: 99},
              { data: 'created_at', orderable: true, responsivePriority: 2 },
          ],
          order: [[2, 'desc']],
          dom: `
            <'row mb-1 mt-1 align-items-end'
                <'col-md-6 d-flex align-items-center gap-2'f>
            >
            <'row'<'col-sm-12'tr>>
            <'row mt-3'
                <'col-sm-4 mt-2'l>
                <'col-sm-4 text-center'i>
                <'col-sm-4 mt-0 text-end'p>
            >
          `,
      });

    });
</script>


    <!-- Edit Details --> 
    <script>
        $(document).off('click', '#editDetails').on('click', '#editDetails', function() {
            const studentID = <?= $userID ?>;
            const btn = $(this);
            btn.prop('disabled', true);

            $('#actionAccountModalContainer').load('/bsucart/public/admin/modal/account/editStaff.php', {
                id: studentID
              }, function() {
                const modalEl = document.getElementById('editStaffModal');
                if (!modalEl) return;

                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                modalEl.addEventListener('hidden.bs.modal', function() {
                    modalEl.remove();
                    btn.prop('disabled', false);
                }, { once: true });
            });
        });
    </script>

    <!-- Activate Account --> 
    <script>
        $(document).off('click' , '#activateAccount').on('click', '#activateAccount', function() {
            const staffID = <?= $userID ?>;
            const staffName = document.getElementById('staffFirstname').value + ' ' + document.getElementById('staffLastname').value;
            const btn = $(this);
            btn.prop('disabled', true);

            $('#actionAccountModalContainer').load('/bsucart/public/admin/modal/account/activateStaff.php', {
                id: staffID, name: staffName
              }, function() {
                const modalEl = document.getElementById('activateAccountModal');
                if (!modalEl) return;

                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                modalEl.addEventListener('hidden.bs.modal', function() {
                    modalEl.remove();
                    btn.prop('disabled', false);
                }, { once: true });
            });
        });
    </script> 

    <!-- Deactivate Account --> 
    <script>
        $(document).off('click', '#deactivateAccount').on('click', '#deactivateAccount', function() {
            const staffID = <?= $userID ?>;
            const staffName = document.getElementById('staffFirstname').value + ' ' + document.getElementById('staffLastname').value;
            const btn = $(this);
            btn.prop('disabled', true);

            $('#actionAccountModalContainer').load('/bsucart/public/admin/modal/account/deactivateStaff.php', {
                id: staffID, name: staffName
              }, function() {
                const modalEl = document.getElementById('deactivateAccountModal');
                if (!modalEl) return;

                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                modalEl.addEventListener('hidden.bs.modal', function() {
                    modalEl.remove();
                    btn.prop('disabled', false);
                }, { once: true });
            });

        });
    </script> 


    <!-- View Order --> 
    <script>
        $(document).off('click', '.viewOrder').on('click', '.viewOrder', function() {
            const orderID = $(this).data('id');

            $.get('/bsucart/public/admin/modal/manageOrder.php', { id: orderID }, function(modalHtml) {
                $('#viewOrderModalContainer').html(modalHtml);

                const modalEl = document.getElementById('viewOrderModal');
                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                $(modalEl).on('hidden.bs.modal', function() {
                    $(this).remove();

                    $('.modal-backdrop').remove();

                    $('#actionModalContainer').empty();
                });
            }).fail(function() {
              Swal.fire({
                  icon: "error",
                  title: "Error",
                  text: "An error occured. Try to refresh this tab.",
                  timer: 2000,
                  showConfirmButton: false
              });
            });
        });
    </script>