<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="updateStatusLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header">
        <h5 class="modal-title" id="updateStatusLabel">Confirm Status Update</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>
          Are you sure you want to  
          <strong id="newStatus"></strong> the sale of <strong id="statusVariationName"></strong>?
        </p>
        <div class="mt-3">
          <label class="form-label fw-semibold">Reason (optional)</label>
          <textarea id="statusReason" class="form-control" rows="2" placeholder="e.g. Restock, correction, damaged items..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" id="cancelUpdateStatusBtn" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success btn-sm" id="confirmUpdateStatusBtn">Confirm Update</button>
      </div>
    </div>
  </div>
</div>

    <!-- Update Status -->
    <script>

        let pendingStatusUpdate = null;
        let cancelResetStatusPending = false;

        $(document).on('change', '.toggle-status-switch', function() {

            const checkbox = $(this);

            const id = $(this).data('id');
            const row = $(this).closest('.variation-row');
            const name = row.find('input[name="variationName[]"]').val();
            const isChecked = checkbox.is(':checked');

            const status = isChecked ? 1 : 0;
            const statusText = isChecked ? "enable" : "disable";
        
            const label = checkbox.siblings('label');

            if (!isChecked){
                label.text('Inactive').removeClass('text-success').addClass('text-secondary');
            } else {
                label.text('Active').removeClass('text-secondary').addClass('text-success');
            }

            pendingStatusUpdate = { id, status, name };

            $('#statusVariationName').text(name);
            $('#newStatus').text(statusText); 
            $('#statusReason').val('');

            const modal = new bootstrap.Modal(document.getElementById('updateStatusModal'));
            modal.show();

        });

        $(document).on('click', '#confirmUpdateStatusBtn', function () {
            if (!pendingStatusUpdate) return;

            const { id, status, name } = pendingStatusUpdate;
            const reason = $('#statusReason').val();
            const modal = bootstrap.Modal.getInstance(document.getElementById('updateStatusModal'));

            $.ajax({
                url: '../../api/admin/product/updateVariationStatus.php',
                type: 'POST',
                data: { id, status, reason },
                dataType: 'json',
                success: function (json) {
                    if (json.success) {
                        const checkbox = $(`.toggle-status-switch[data-id="${id}"]`);
                        const label = checkbox.siblings('label');

                        if (status === 1) {
                            label.text('Active').removeClass('text-secondary').addClass('text-success');
                        } else {
                            label.text('Inactive').removeClass('text-success').addClass('text-secondary');
                        }

                        alert(`"${name}" is now ${status === 1 ? 'Active' : 'Inactive'}.`);
                    } else {
                        alert('Failed to update status.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    alert('Error updating status.');
                },
                complete: function () {
                    modal.hide();
                    pendingStatusUpdate = null;
                }
            });
        });

        $(document).on('click', '#updateStatusModal .btn-secondary', function() {
            if (pendingStatusUpdate && !cancelResetStatusPending) {
                const { id, status } = pendingStatusUpdate;

                const input = $(`.toggle-status-switch[data-id="${id}"]`);
                const label = input.siblings('label');


                if (status === 0) {
                    input.prop('checked', true);
                    label.text('Active').removeClass('text-secondary').addClass('text-success');
                } else {
                    input.prop('checked', false);
                    label.text('Inactive').removeClass('text-success').addClass('text-secondary');
                }

                pendingStatusUpdate = null;
            }
            cancelResetStatusPending = true;
        });

    </script>
