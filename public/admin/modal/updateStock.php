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

  