<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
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


<script>
  document.addEventListener('DOMContentLoaded', function() {
      const addCategoryForm = document.querySelector('#addCategoryModal form');
      const addCategoryModalEl = document.getElementById('addCategoryModal');
      const addCategoryModal = bootstrap.Modal.getOrCreateInstance(addCategoryModalEl);

      addCategoryForm.addEventListener('submit', function(e) {
          e.preventDefault();

          const formData = new FormData(addCategoryForm);

          fetch('../../api/admin/category/addCategoryinProduct.php', {
              method: 'POST',
              body: formData
          })
          .then(res => res.json())
          .then(data => {
              if (data.success) {
                  // Close the modal
                  addCategoryModal.hide();

                  // Reset form
                  addCategoryForm.reset();

                  // Refresh productCategory dropdowns
                  if (document.getElementById('productCategory')) {
                      loadProductCategories();
                  }
                  if (document.getElementById('editproductCategory')) {
                      loadCategories();
                  }

                  notyf.success(data.message || 'Category added successfully!');

              } else {
                  notyf.error(data.message || 'Failed to add category.');
              }
          })
          .catch(err => {
              console.error(err);
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "An error occured. Try again later!",
                    timer: 2000,
                    showConfirmButton: false
                });
          });
      });

      // Reset form when modal is hidden
      addCategoryModalEl.addEventListener('hidden.bs.modal', function () {
          addCategoryForm.reset();
      });

      // Function to reload the add-product category dropdown
      function loadProductCategories() {
          const categorySelect = document.getElementById('productCategory');
          fetch("../../api/admin/fetchCategories.php")
              .then(res => res.json())
              .then(data => {
                  categorySelect.innerHTML = '';
                  const defaultOption = document.createElement('option');
                  defaultOption.value = '';
                  defaultOption.disabled = true;
                  defaultOption.selected = true;
                  defaultOption.textContent = 'Select Category';
                  categorySelect.appendChild(defaultOption);

                  if (data.success && data.data.length > 0) {
                      data.data.forEach(cat => {
                          const option = document.createElement('option');
                          option.value = cat.category_id;
                          option.textContent = cat.category_name;
                          categorySelect.appendChild(option);
                      });
                  }
              });
      }
  });
</script>





