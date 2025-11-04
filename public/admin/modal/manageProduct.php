<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body p-0">

        <form id="productForm" class="p-3" method="POST" action="../../api/admin/product/addProduct.php" enctype="multipart/form-data">

            <!-- Product Information --> 
            <div class="m-3">
                <h5 class="fw-bold mb-3">Product Information</h5>
                <hr class="mb-4">
                <div class="row g-4">
                    
                    <!-- Column 1 -->
                    <div class="col-md-7">
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="productName" class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control shadow-sm" name="productName" id="productName" placeholder="Enter product name" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="productDescription" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control shadow-sm" name="productDescription" id="productDescription" rows="4" placeholder="Enter product description"></textarea>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div class="col-md-5">

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="productCategory" class="form-label fw-semibold">Category</label>
                            <select class="form-select shadow-sm" name="productCategory" id="productCategory" required>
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

                <div id="variationContainer">
                    <div class="variation-row d-flex align-items-end gap-3 mb-3 flex-nowrap">
                        <div class="flex-grow-2">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control shadow-sm" name="variationName[]" placeholder="Variation name" required>
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-label fw-semibold">Price</label>
                            <input type="number" class="form-control shadow-sm" name="variationPrice[]" placeholder="0.00" required>
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-label fw-semibold">Stock</label>
                            <input type="number" class="form-control shadow-sm" name="variationStock[]" placeholder="0" required>
                        </div>
                        <div style="width: 50px;">
                            <button type="button" class="btn btn-danger w-100 remove-variation d-none">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- Add Variation -->
                <button type="button" class="btn btn-outline-primary mt-2 px-3" id="addVariation">
                    <i class="bi bi-plus-circle"></i> Add Variation
                </button>

            </div>
            
        </form>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="productForm" class="btn btn-danger btn-sm">Save Product</button>
      </div>
      
    </div>
  </div>
</div>



    <!-- Description TinyMCE -->
    <script>
        tinymce.init({
        selector: '#productDescription',
        height: 300,
        menubar: false,
        plugins: 'lists link image table code',
        toolbar: 'undo redo | bold italic underline | bullist numlist | alignleft aligncenter alignright | link image | code',
        branding: false
        });
    </script>
    
    <!-- Image Upload -->
    <script>
        document.querySelectorAll('.image-slot-wrapper').forEach(wrapper => {
        const slot = wrapper.querySelector('.image-slot');
        const fileInput = slot.querySelector('input[type="file"]');
        const plusIcon = slot.querySelector('.bi-plus-lg');
        const removeBtn = wrapper.querySelector('.remove-btn');

        // Open file dialog only if slot is empty
        slot.addEventListener('click', () => {
            if (!fileInput.value) {
            fileInput.click();
            }
        });

        // Preview uploaded image
        fileInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
            const allowedTypes = ["image/jpeg", "image/png", "image/gif"];
            if (!allowedTypes.includes(file.type)) {
                alert("Only JPG, PNG, and GIF files are allowed.");
                fileInput.value = "";
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                slot.style.backgroundImage = `url(${e.target.result})`;
                slot.style.backgroundSize = 'cover';
                slot.style.backgroundPosition = 'center';
                plusIcon.style.display = 'none';
                removeBtn.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
            }
        });

        // Remove image
        removeBtn.addEventListener('click', () => {
            fileInput.value = "";
            slot.style.backgroundImage = "none";
            plusIcon.style.display = "block";
            removeBtn.classList.add('d-none');
        });
        });
    </script>

    <!-- Variation --> 
    <script>
        const variationContainer = document.getElementById("variationContainer");
        const addVariationBtn = document.getElementById("addVariation");

        addVariationBtn.addEventListener("click", () => {
            const variationRow = document.createElement("div");
            variationRow.classList.add("d-flex", "gap-3", "align-items-end", "mb-3", "variation-row");

            variationRow.innerHTML = `
                <div class="flex-grow-2">
                    <input type="text" class="form-control shadow-sm" name="variationName[]" placeholder="Variation name" required>
                </div>
                <div class="flex-grow-1">
                    <input type="number" class="form-control shadow-sm" name="variationPrice[]" placeholder="0.00" required>
                </div>
                <div class="flex-grow-1">
                    <input type="number" class="form-control shadow-sm" name="variationStock[]" placeholder="0" required>
                </div>
                <div style="width: 50px;">
                    <button type="button" class="btn btn-danger w-100 remove-variation">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;


            variationContainer.appendChild(variationRow);

            variationRow.querySelector(".remove-variation").addEventListener("click", () => {
                variationRow.remove();
            });
        });
    </script>

    <script>
        document.getElementById('addProductModal').addEventListener('hidden.bs.modal', function () {
            this.querySelector('form').reset();

            const categorySelect = document.getElementById("productCategory");
            if (categorySelect) categorySelect.value = '';
        });

    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const categorySelect = document.getElementById("productCategory");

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
            const addProductModal = document.getElementById("addProductModal");
            addProductModal.addEventListener("show.bs.modal", loadCategories);
        });

    </script>
