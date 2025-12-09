<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body p-0">

        <!-- <form id="editproductForm" class="p-3" method="POST" action="../../api/admin/product/editProduct.php" enctype="multipart/form-data"> -->
        <form id="editproductForm" class="p-3">

            <!-- Product Information --> 
            <div class="m-3">
                <h5 class="fw-bold mb-3">Product Information</h5>
                <hr class="mb-4">
                <div class="row g-4">
                    
                    <!-- Column 1 -->
                    <div class="col-md-7">
                        <input type="number" class="form-control shadow-sm d-none" name="editproductID" id="editproductID" readonly>
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="editproductName" class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control shadow-sm" name="editproductName" id="editproductName" placeholder="Enter product name" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="editProductDescription" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control shadow-sm" name="editProductDescription" id="editProductDescription" rows="4" placeholder="Enter product description"></textarea>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div class="col-md-5">

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="editproductCategory" class="form-label fw-semibold">Category</label>
                            <select class="form-select shadow-sm" name="editproductCategory" id="editproductCategory" required>
                                <option value="" disabled selected>Select Category</option>
                            </select>
                        </div>


                        <!-- Images -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Image/s</label>
                            <div class="d-flex gap-2 flex-wrap justify-content-center justify-content-md-center">
                                
                                <!-- Slot 1 -->
                                <div class="image-slot-wrapper position-relative d-inline-block">
                                    <div class="image-slot border rounded d-flex align-items-center justify-content-center bg-light"
                                        style="width:100px; height:100px; cursor:pointer;">
                                        <input type="file" name="productImages[]" class="d-none" accept=".jpg,.jpeg,.png">
                                        <i class="bi bi-plus-lg fs-3 text-muted"></i>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-danger rounded-circle shadow remove-btn d-none"
                                            style="position:absolute; top:-10px; right:-10px; z-index:5; width:28px; height:28px; display:flex; align-items:center; justify-content:center;">
                                        <i class="bi bi-x fs-5 text-white"></i>
                                    </button>
                                </div>

                                <!-- Slot 2 -->
                                <div class="image-slot-wrapper position-relative d-inline-block">
                                    <div class="image-slot border rounded d-flex align-items-center justify-content-center bg-light"
                                        style="width:100px; height:100px; cursor:pointer;">
                                        <input type="file" name="productImages[]" class="d-none" accept=".jpg,.jpeg,.png">
                                        <i class="bi bi-plus-lg fs-3 text-muted"></i>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-danger rounded-circle shadow remove-btn d-none"
                                            style="position:absolute; top:-10px; right:-10px; z-index:5; width:28px; height:28px; display:flex; align-items:center; justify-content:center;">
                                        <i class="bi bi-x fs-5 text-white"></i>
                                    </button>
                                </div>

                                <!-- Slot 3 -->
                                <div class="image-slot-wrapper position-relative d-inline-block">
                                    <div class="image-slot border rounded d-flex align-items-center justify-content-center bg-light"
                                        style="width:100px; height:100px; cursor:pointer;">
                                        <input type="file" name="productImages[]" class="d-none" accept=".jpg,.jpeg,.png">
                                        <i class="bi bi-plus-lg fs-3 text-muted"></i>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-danger rounded-circle shadow remove-btn d-none"
                                            style="position:absolute; top:-10px; right:-10px; z-index:5; width:28px; height:28px; display:flex; align-items:center; justify-content:center;">
                                        <i class="bi bi-x fs-5 text-white"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Product Variations --> 
            <div class="m-3">
                <h5 class="fw-bold mb-3">Product Variations</h5>
                <hr class="mb-4">

                <div id="editvariationContainer">

                </div>


                <!-- Add Variation -->
                <button type="button" class="btn btn-outline-primary btn-sm mt-2 px-3" id="editaddVariation">
                    <i class="bi bi-plus-circle"></i> Add Variation
                </button>

            </div>
            
        </form>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="editproductForm" class="btn btn-danger btn-sm">Save Product</button>
      </div>
      
    </div>
  </div>
</div>


    <!-- Description TinyMCE -->
    <script>
        tinymce.init({
        selector: '#editProductDescription',
        height: 300,
        menubar: false,
        plugins: 'lists link image table code',
        toolbar: 'undo redo | bold italic underline | bullist numlist | alignleft aligncenter alignright | link image | code',
        branding: false
        });
    </script>
    

    <!-- Product Category -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const categorySelect = document.getElementById("editproductCategory");

            window.loadCategories = function() {
                fetch("../../api/admin/fetchCategories.php")
                    .then(response => response.json())
                    .then(data => {

                        // Clear all options first
                        categorySelect.innerHTML = '';

                        // "Select Category" placeholder (disabled and selected)
                        const selectOption = document.createElement("option");
                        selectOption.value = '';
                        selectOption.disabled = true;
                        selectOption.selected = true;
                        selectOption.textContent = 'Select Category';
                        categorySelect.appendChild(selectOption);

                        // "+ Add Category" option
                        const addOption = document.createElement("option");
                        addOption.value = "addCategory";
                        addOption.textContent = "+ Add Category";

                        if (data.success && data.data.length > 0) {
                            // Add fetched categories
                            data.data.forEach(cat => {
                                const option = document.createElement("option");
                                option.value = cat.category_id;
                                option.textContent = cat.category_name;
                                categorySelect.appendChild(option);
                            });
                        }

                        // Always add "+ Add Category" last
                        categorySelect.appendChild(addOption);
                    })
                    .catch(err => {
                        console.error("Error loading categories:", err);
                        // On error, show only placeholder + "+ Add Category"
                        categorySelect.innerHTML = '';
                        const selectOption = document.createElement("option");
                        selectOption.value = '';
                        selectOption.disabled = true;
                        selectOption.selected = true;
                        selectOption.textContent = 'Select Category';
                        categorySelect.appendChild(selectOption);

                        const addOption = document.createElement("option");
                        addOption.value = "addCategory";
                        addOption.textContent = "+ Add Category";
                        categorySelect.appendChild(addOption);
                    });
            }

            // Load categories when modal is shown
            const editProductModal = document.getElementById("editProductModal");
            editProductModal.addEventListener("show.bs.modal", loadCategories);
        });

    </script>


    <!-- Add Variation --> 
    <script>
        const editvariationContainer = document.getElementById("editvariationContainer");
        const editaddVariationBtn = document.getElementById("editaddVariation");

        let newVariation = 0; 

        editaddVariationBtn.addEventListener("click", () => {
            const variationRow = document.createElement("div");
            variationRow.classList.add("d-flex", "gap-3", "align-items-end", "mb-3", "variation-row");

            variationRow.innerHTML = `
                <div class="flex-grow-1">
                    <input type="text" class="form-control form-control-sm shadow-sm" name="variationName[]" placeholder="Variation name" required>
                </div>
                <div class="flex-grow-2">
                    <input type="number" class="form-control form-control-sm shadow-sm" name="variationPrice[]" placeholder="0.00" required>
                </div>
                <div class="flex-grow-2">
                    <input type="number" class="form-control form-control-sm shadow-sm" name="variationStock[]" placeholder="0" required>
                </div>
                <div style="width: 50px;">
                    <button type="button" class="btn btn-danger w-100 remove-variation">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;

            const newHeader = document.createElement("div");
            newHeader.innerHTML = `
                <div><span>Unsaved Changes</span></div>
            `;

            if (newVariation < 1){
                editvariationContainer.appendChild(newHeader);
                newVariation = parseInt(newVariation) + 1;
            }

            editvariationContainer.appendChild(variationRow);

            variationRow.querySelector(".remove-variation").addEventListener("click", () => {

                if (newVariation == 1){
                    newHeader.remove();
                }
                variationRow.remove();
            });
        });
    </script>

    
    <!-- Submit -->
    <script>
        // Submit Edit Product Form
        $(document).on('submit', '#editproductForm', function(e) {
            e.preventDefault();

            const name = $('#editproductName').val().trim();
            const category = $('#editproductCategory').val();
            const description = tinymce.get('editProductDescription').getContent();

            if (!name || !category) {
                notyf.error('Product name and category are required.');
                return;
            }

            const newVariations = [];
            $('#editvariationContainer .variation-row').each(function() {
                const nameInput = $(this).find('input[name="variationName[]"]');
                if(!nameInput.attr('data-existing')){
                    const price = $(this).find('input[name="variationPrice[]"]').val();
                    const stock = $(this).find('input[name="variationStock[]"]').val();
                    newVariations.push({
                        name: nameInput.val(),
                        price,
                        stock
                    });
                }
            });

            const formData = new FormData(this);
            formData.append('data', JSON.stringify({
                id: $('#editproductID').val(),
                name,
                category,
                description,
                newVariations
            }));

            $.ajax({
                url: '../../api/admin/product/updateProduct.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res){
                    try {
                        const json = (typeof res === 'string') ? JSON.parse(res) : res;
                        if(json.success){
                            notyf.success(json.message);
                            location.reload();
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: json.message || "Failed to update product. Try again!",
                                timer: 2000,
                                showConfirmButton: false
                            });
                            console.log('Update failed: ' + (json.message || 'Unknown error'));
                        }
                    } catch(err){
                        console.error('Invalid JSON:', res);
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: response.message || "An error occured. Try again!",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                error: function(err){
                    console.error(err);
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: response.message || "An error occured. Try again!",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });

        });
    </script>



