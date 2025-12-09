<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addCategoryForm" action="/bsucart/api/admin/category/addCategory.php" method="POST" enctype="multipart/form-data">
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
            <input type="file" class="form-control" name="categoryImage" accept=".jpg,.jpeg,.png" required onchange="validateFileType()">
            <div id="file-error" style="color: red; display: none;">Please select a valid image file (.jpg, .jpeg, .png).</div>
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
  });

  function validateFileType() {
    const fileInput = document.querySelector('input[name="categoryImage"]');
    const file = fileInput.files[0];
    const errorMessage = document.getElementById('file-error');
    
    if (file) {
      const fileType = file.type;
      const validTypes = ['image/jpeg', 'image/png'];
      
      if (!validTypes.includes(fileType)) {
        errorMessage.style.display = 'block'; 
        fileInput.value = ''; 
      } else {
        errorMessage.style.display = 'none';
      }
    }
  }
</script>




