<!-- Update Price Modal -->
<div class="modal fade" id="updatePriceModal" tabindex="-1" data-bs-keyboard="false" data-bs-backdrop="static" aria-labelledby="updatePriceLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header">
        <h5 class="modal-title" id="updatePriceLabel">Confirm Price Update</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>
          Are you sure you want to update the price for 
          <strong id="priceVariationName"></strong>?
        </p>
        <p>Previous Price: <span class="fw-bold" id="prevPrice"></span></p>
        <p>New Price: <span class="fw-bold text-success" id="newPrice"></span></p>
        <div class="mt-3">
          <label class="form-label fw-semibold">Reason (optional)</label>
          <textarea id="priceReason" class="form-control" rows="2" placeholder="e.g. Restock, correction, damaged items..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" id="cancelUpdatePriceBtn" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success btn-sm" id="confirmUpdatePriceBtn">Confirm Update</button>
      </div>
    </div>
  </div>
</div>

    <!-- Update Price -->
    <script>
        let pendingPriceUpdate = null;
        let cancelResetPricePending = false;

        $(document).on('click', '.update-price-btn', function() {
            const id = $(this).data('id');
            const row = $(this).closest('.variation-row');
            const name = row.find('input[name="variationName[]"]').val();
            const priceInput = row.find('.price-input');
            let newPrice = parseFloat(priceInput.val() || 0);
            let prevPrice = parseFloat(priceInput.attr('placeholder') || 0);

            newPrice = newPrice.toFixed(2);
            prevPrice = prevPrice.toFixed(2);

            if (newPrice <= 0) {
                alert('Invalid price.');
                priceInput.val(prevPrice);
                return;
            }

            // Check if price changed
            if (newPrice === prevPrice) {
                alert('No changes detected in price value.');
                return;
            }

            // Store pending update info
            pendingPriceUpdate = { id, newPrice, prevPrice, name };

            // Fill modal data
            $('#priceVariationName').text(name);
            $('#prevPrice').text(prevPrice);
            $('#newPrice').text(newPrice);
            $('#priceReason').val('');

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('updatePriceModal'));
            modal.show();
        });

        // Update
        $(document).on('click', '#confirmUpdatePriceBtn', function() {
            if (!pendingPriceUpdate) return;

            const { id, newPrice, name } = pendingPriceUpdate;
            const reason = $('#priceReason').val();
            const modal = bootstrap.Modal.getInstance(document.getElementById('updatePriceModal'));
            $.ajax({
                url: '../../api/admin/product/updateVariationPrice.php',
                type: 'POST',
                data: { id, newPrice, reason },
                dataType: 'json',
                success: function(json) {
                    if (json.success) {
                        alert(`Price for "${name}" updated successfully!`);
                        const input = $(`.price-input[data-id="${id}"]`);
                        input.attr('placeholder', newPrice);
                    } else {
                        alert('Failed to update price.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Error updating price.');

                    const { id, prevStock } = pendingPriceUpdate;
                    const input = $(`.price-input[data-id="${id}"]`);
                    input.val(prevPrice); // revert to original value
                    pendingPriceUpdate = null;
                },
                complete: function() {
                    modal.hide();
                    pendingPriceUpdate = null;
                }
            });
        });

        // Cancel
        $(document).on('click', '#updatePriceModal .btn-secondary', function() {
            if (pendingPriceUpdate && !cancelResetPricePending) {
                const { id, prevPrice } = pendingPriceUpdate;
                const input = $(`.price-input[data-id="${id}"]`);
                input.val(prevPrice); // revert to original value
                pendingPriceUpdate = null;
            }
            cancelResetPricePending = true;
        });
    </script>     
