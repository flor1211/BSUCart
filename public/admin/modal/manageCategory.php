<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addCategoryForm" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Add New Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" name="categoryName" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Category Image</label>
            <input type="file" class="form-control" name="categoryImage" accept=".jpg,.jpeg,.png" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Category</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>

    document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', function () {
        this.querySelector('form').reset();

        const categorySelect = document.getElementById("productCategory");
        if (categorySelect) categorySelect.value = '';
    });

</script>

    <!-- Add New Category -->
    <script>
      document.addEventListener('DOMContentLoaded', () => {
          const categoryDropdown = document.getElementById('productCategory');
          const addCategoryForm = document.getElementById('addCategoryForm');
          const addCategoryModalEl = document.getElementById('addCategoryModal');
          const addCategoryModal = new bootstrap.Modal(addCategoryModalEl);

          // Show modal when "+ Add Category" is selected
          categoryDropdown.addEventListener('change', function() {
              if (this.value === 'addCategory') {
                  addCategoryModal.show();
              }
          });

          // Set focus on first input after modal is fully shown
          addCategoryModalEl.addEventListener('shown.bs.modal', () => {
              const firstInput = addCategoryModalEl.querySelector('input[name="categoryName"]');
              if (firstInput) firstInput.focus();
          });

          addCategoryForm.addEventListener('submit', function(e) {
              e.preventDefault();
              const formData = new FormData(this);

              fetch('../../api/category/addCategory.php', {
                  method: 'POST',
                  body: formData
              })
              .then(res => res.json())
              .then(data => {
                  if (data.success) {
                      // Reload categories after adding
                      loadCategories();

                      // Close modal
                      addCategoryModal.hide();

                      // Reset form
                      this.reset();

                      alert('Category added successfully!');
                  } else {
                      alert('Error: ' + data.message);
                  }
              })
              .catch(err => console.error(err));
          });
      });
    </script>




