<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editCategoryForm">
        <div class="modal-header">
          <h5 class="modal-title">Edit Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="number" class="form-control shadow-sm d-none" name="editcategoryID" id="editcategoryID" readonly>
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" name="editcategoryName" id="editcategoryName"required>
          </div>
          <div class="mb-3">
            <label class="form-label">Category Image</label>
            <input type="file" class="form-control" name="editcategoryImage"  accept=".jpg,.jpeg,.png" >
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
      document.getElementById('editCategoryModal').addEventListener('hidden.bs.modal', function () {
          this.querySelector('form').reset();
      });

  </script>


    <!-- Submit -->
    <script>
        // Submit Edit Category Form
        $(document).on('submit', '#editCategoryForm', function(e) {
            e.preventDefault();

            const name = $('#editcategoryName').val().trim();
            // const image = 0;
            if (!name) {
                alert('Product name and iamge');
                return;
            }

            const formData = new FormData(this);
            formData.append('data', JSON.stringify({
                id: $('#editcategoryID').val(),
                name,
                // category,
            }));

            $.ajax({
                url: '../../api/admin/category/editCategory.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res){
                    try {
                        const json = (typeof res === 'string') ? JSON.parse(res) : res;
                        if(json.success){
                            alert(json.message);
                            location.reload();
                        } else {
                            alert('Update failed: ' + (json.message || 'Unknown error'));
                        }
                    } catch(err){
                        console.error('Invalid JSON:', res);
                        alert('Error processing response.');
                    }
                },
                error: function(err){
                    console.error(err);
                    alert('Network or server error.');
                }
            });

        });
    </script>


