<!-- Update Stock Modal -->
<div class="modal fade" id="updateStockModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="updateStockLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="updateStockLabel">Confirm Stock Update</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>
          Are you sure you want to <strong id="operation"></strong>  <strong id="stockQuantity"></strong> stock for 
          <strong id="stockVariationName"></strong>?
        </p>
        <p>Current Stock: <span class="fw-bold" id="prevStock"></span></p>
        <p>New Stock: <span class="fw-bold text-success" id="newStock"></span></p>
        <!-- <div class="mt-3">
          <label class="form-label fw-semibold">Reason (optional)</label>
          <textarea id="stockReason" class="form-control" rows="2" placeholder="e.g. Restock, correction, damaged items..."></textarea>
        </div> -->
      </div>
      <div class="modal-footer bg-light rounded-bottom-4">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 " id="cancelUpdateStockBtn" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-outline-danger rounded-pill px-4" id="confirmUpdateStockBtn">Confirm Update</button>
      </div>

    </div>
  </div>
</div>

    <!-- Update Stock -->
    <script>
        let pendingStockUpdate = null;
        let cancelResetPending = false;

        $(document).on('click', '.update-stock-btn', function() {
            const id = $(this).data('id');
            const row = $(this).closest('.variation-row');
            const name = row.find('input[name="variationName[]"]').val();
            const stockInput = row.find('.stock-input');
            const newStock = parseInt(stockInput.val() || 0);
            const prevStock = parseInt(stockInput.attr('placeholder') || 0);

            if (newStock < 0) {
                alert('Invalid stock number')
                stockInput.val(prevStock);
                return;
            }

            // Check if stock changed
            if (newStock === prevStock) {
                alert('No changes detected in stock value.');
                return;
            }

            // Store pending update info
            pendingStockUpdate = { id, newStock, prevStock, name };

            // Fill modal data
            $('#stockVariationName').text(name);
            $('#prevStock').text(prevStock);
            $('#newStock').text(newStock);
            $('#stockReason').val('');

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('updateStockModal'));
            modal.show();
        });

        // Update
        $(document).on('click', '#confirmUpdateStockBtn', function() {
            if (!pendingStockUpdate) return;

            const { id, newStock, name } = pendingStockUpdate;
            const reason = $('#stockReason').val();
            const modal = bootstrap.Modal.getInstance(document.getElementById('updateStockModal'));
            $.ajax({
                url: '../../api/admin/product/updateVariationStock.php',
                type: 'POST',
                data: { id, newStock, reason },
                dataType: 'json',
                success: function(json) {
                    if (json.success) {
                        alert(`Stock for "${name}" updated successfully!`);
                        const input = $(`.stock-input[data-id="${id}"]`);
                        input.attr('placeholder', newStock);
                    } else {
                        alert('Failed to update stock.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Error updating stock.');

                    const { id, prevStock } = pendingStockUpdate;
                    const input = $(`.stock-input[data-id="${id}"]`);
                    input.val(prevStock); // revert to original value
                    pendingStockUpdate = null;
                },
                complete: function() {
                    modal.hide();
                    pendingStockUpdate = null;
                }
            });
        });

        // Cancel
        $('#cancelUpdateStockBtn').on('click', function() {
            if (pendingStockUpdate && !cancelResetPending) {
                const { id, prevStock } = pendingStockUpdate;
                const input = $(`.stock-input[data-id="${id}"]`);
                input.val(prevStock); // revert to original value
                pendingStockUpdate = null;
            }
            cancelResetPending = false;
        });

        $(document).on('click', '#updateStockModal .btn-secondary', function() {
            if (pendingStockUpdate && !cancelResetPending) {
                const { id, prevStock } = pendingStockUpdate;
                const input = $(`.stock-input[data-id="${id}"]`);
                input.val(prevStock); // revert to original value
                pendingStockUpdate = null;
            }
            cancelResetPending = false;
        });
    </script>

