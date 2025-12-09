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
            <input type="text" class="form-control" name="editcategoryName" id="editcategoryName" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Category Image</label>
            <input type="file" class="form-control" name="editcategoryImage"  accept=".jpg,.jpeg,.png" required onchange="validateFileType()">
            <div id="editfile-error" style="color: red; display: none;">Please select a valid image file (.jpg, .jpeg, .png).</div>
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

  <script>

    function validateFileType() {
      const fileInput = document.querySelector('input[name="editcategoryImage"]');
      const file = fileInput.files[0];
      const errorMessage = document.getElementById('editfile-error');
      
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


    <!-- Submit -->
    <script>
        // Submit Edit Category Form
        $(document).on('submit', '#editCategoryForm', function(e) {
            e.preventDefault();

            const name = $('#editcategoryName').val().trim();
            // const image = 0;
            if (!name) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Category name is required.',
                    timer: 2000,
                    showConfirmButton: false
                });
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
                            Swal.fire({
                                icon: json.success ? 'success' : 'error',
                                title: json.success ? 'Success' : 'Error',
                                text: json.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            location.reload();
                        } else {

                            Swal.fire({
                              icon: "Error",
                              title: "Error",
                              text: 'Update failed: ' + (json.message || 'Unknown error'),
                              timer: 2000,
                              showConfirmButton: false
                          });
                        }
                    } catch(err){
                        console.error('Invalid JSON:', res);
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An error occured. Try to refresh this tab.",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                error: function(err){
                    console.error(err);
                    Swal.fire({
                        icon: "error",
                        title: "Server Error",
                        text: "An error occured. Try again later",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });

        });
    </script>


