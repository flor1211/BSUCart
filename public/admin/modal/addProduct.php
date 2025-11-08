<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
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
                        <!-- <div class="mb-3">
                            <label for="productName" class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control shadow-sm" name="productName" id="productName" placeholder="Enter product name" required>
                        </div> -->

                        <div class="mb-3 position-relative">
                            <label for="productName" class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control shadow-sm" name="productName" id="productName" placeholder="Enter product name" autocomplete="off" required>
                            <ul id="productNameSuggestions" class="dropdown-menu w-100" style="max-height:250px; overflow-y:auto; position:absolute;"></ul>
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
                        <div class="flex-grow-1">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control shadow-sm" name="variationName[]" placeholder="Variation name" required>
                        </div>
                        <div class="flex-grow-2">
                            <label class="form-label fw-semibold">Price</label>
                            <input type="number" class="form-control shadow-sm" name="variationPrice[]" placeholder="0.00" required>
                        </div>
                        <div class="flex-grow-2">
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
    
    <!-- Variation --> 
    <script>
        const variationContainer = document.getElementById("variationContainer");
        const addVariationBtn = document.getElementById("addVariation");

        addVariationBtn.addEventListener("click", () => {
            const variationRow = document.createElement("div");
            variationRow.classList.add("d-flex", "gap-3", "align-items-end", "mb-3", "variation-row");

            variationRow.innerHTML = `
                <div class="flex-grow-1">
                    <input type="text" class="form-control shadow-sm" name="variationName[]" placeholder="Variation name" required>
                </div>
                <div class="flex-grow-2">
                    <input type="number" class="form-control shadow-sm" name="variationPrice[]" placeholder="0.00" required>
                </div>
                <div class="flex-grow-2">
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

    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const addProductModalEl = document.getElementById("addProductModal");
        const addCategoryModalEl = document.getElementById("addCategoryModal");

        const addProductModal = new bootstrap.Modal(addProductModalEl);
        const addCategoryModal = new bootstrap.Modal(addCategoryModalEl);
        const categorySelect = document.getElementById("productCategory");

        let switchingToCategory = false; // flag to detect modal switch

        // Handle category dropdown change
        categorySelect.addEventListener("change", function () {
            if (this.value === "addCategory") {
            switchingToCategory = true; // mark that we're switching
            addProductModal.hide();

            addProductModalEl.addEventListener("hidden.bs.modal", function handler() {
                addCategoryModal.show();
                addProductModalEl.removeEventListener("hidden.bs.modal", handler);
            });
            }
        });

        // When Add Category modal closes
        addCategoryModalEl.addEventListener("hidden.bs.modal", function () {
            loadCategories(); // reload categories
            switchingToCategory = false;
            addProductModal.show(); // reopen Add Product modal
        });

        // Only reset form if modal was closed normally (not for switching)
        addProductModalEl.addEventListener("hidden.bs.modal", function () {
            if (!switchingToCategory) {
            this.querySelector("form").reset();
            const categorySelect = document.getElementById("productCategory");
            if (categorySelect) categorySelect.value = '';
            }
        });
        });
    </script>


    <!-- Auto Completion in Product Name -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.getElementById("productName");
            const suggestionBox = document.getElementById("productNameSuggestions");
            let timeout = null;

            input.addEventListener("input", function() {
                const query = this.value.trim();

                if (timeout) clearTimeout(timeout);

                if (query.length < 1) {
                    suggestionBox.innerHTML = '';
                    suggestionBox.classList.remove('show');
                    return;
                }

                timeout = setTimeout(() => {
                    fetch(`../../api/admin/product/fetchProductNames.php?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            suggestionBox.innerHTML = '';

                            if (data.success && Array.isArray(data.data) && data.data.length > 0) {
                                data.data.forEach(product => {
                                    const item = document.createElement("li");
                                    item.innerHTML = `<a class="dropdown-item" href="#">${product.product_name}</a>`;
                                    
                                    item.addEventListener("click", (e) => {
                                        e.preventDefault();
                                        input.value = product.product_name;
                                        suggestionBox.innerHTML = '';
                                        suggestionBox.classList.remove('show');

                                        // Close Add Product Modal
                                        const addModalEl = document.getElementById('addProductModal');
                                        const addModal = bootstrap.Modal.getInstance(addModalEl) || new bootstrap.Modal(addModalEl);
                                        addModal.hide();

                                        // Open Edit Product Modal with selected product ID
                                        const productID = product.product_id;
                                        openEditProductModal(productID);
                                    });

                                    suggestionBox.appendChild(item);
                                });
                                suggestionBox.classList.add('show');
                            } else {
                                suggestionBox.classList.remove('show');
                            }
                        })
                        .catch(err => console.error(err));
                }, 300);
            });

            // Hide suggestions when clicking outside
            document.addEventListener("click", (e) => {
                if (!input.contains(e.target) && !suggestionBox.contains(e.target)) {
                    suggestionBox.classList.remove('show');
                }
            });

            // Handle keyboard navigation
            input.addEventListener("keydown", function(e) {
                const items = suggestionBox.querySelectorAll(".dropdown-item");
                if (!items.length) return;

                let index = Array.from(items).findIndex(item => item.classList.contains("active"));

                if (e.key === "ArrowDown") {
                    e.preventDefault();
                    if (index >= 0) items[index].classList.remove("active");
                    index = (index + 1) % items.length;
                    items[index].classList.add("active");
                } else if (e.key === "ArrowUp") {
                    e.preventDefault();
                    if (index >= 0) items[index].classList.remove("active");
                    index = (index - 1 + items.length) % items.length;
                    items[index].classList.add("active");
                } else if (e.key === "Enter") {
                    e.preventDefault();
                    if (index >= 0) {
                        input.value = items[index].textContent;
                        suggestionBox.innerHTML = '';
                        suggestionBox.classList.remove('show');

                        const productID = data.data[index].product_id;
                        const addModalEl = document.getElementById('addProductModal');
                        const addModal = bootstrap.Modal.getInstance(addModalEl) || new bootstrap.Modal(addModalEl);
                        addModal.hide();

                        openEditProductModal(productID);
                    }
                }
            });
        });

        // Function to open Edit Product Modal (reuse your existing AJAX code)
        function openEditProductModal(productID) {
            $.ajax({
                url: '../../api/admin/product/fetchProductDetails.php', 
                type: 'GET',
                data: { id: productID },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#editproductID').val(res.data.product_id);
                        $('#editproductName').val(res.data.product_name);
                        tinymce.get('editProductDescription').setContent(res.data.product_description);

                        loadCategories(); // your category loader
                        setTimeout(() => {
                            $('#editproductCategory').val(res.data.category_id);
                        }, 200);

                        const container = $('#editvariationContainer');
                        container.empty();
                        const variations = res.data.variations?.data || [];
                        
                        if (variations.length > 0) {
                            variations.forEach((v) => {
                                const row = `
                                <div class="variation-row d-flex align-items-end gap-3 mb-3 flex-nowrap" data-id="${v.id}">
                                    <div class="flex-grow-1">
                                        <input type="text" class="form-control shadow-sm" name="variationName[]" value="${v.name}" placeholder="${v.name}" readonly data-existing="true">
                                    </div>
                                    <div class="flex-grow-2">
                                        <div class="input-group">
                                            <input type="number" class="form-control shadow-sm price-input" name="variationPrice[]" value="${v.price}" data-id="${v.id}" placeholder="${v.price}" required>
                                            <button type="button" class="btn btn-outline-success update-price-btn" data-id="${v.id}" data-existing="true"><i class="bi bi-arrow-repeat"></i></button>
                                        </div>
                                    </div>
                                    <div class="flex-grow-2">
                                        <div class="input-group">
                                            <input type="number" class="form-control shadow-sm stock-input" name="variationStock[]" value="${v.stock}" data-id="${v.id}" placeholder="${v.stock}" required>
                                            <button type="button" class="btn btn-outline-success update-stock-btn" data-id="${v.id}" data-existing="true"><i class="bi bi-arrow-repeat"></i></button>
                                        </div>
                                    </div>
                                    <div class="text-center" style="width:130px;">
                                        <div class="form-check form-switch d-flex align-items-center justify-content-center">
                                            <input class="form-check-input toggle-status-switch shadow-sm" type="checkbox" id="toggleStatus${v.id}" data-status="${v.onsale ? 'active' : 'inactive'}" data-id="${v.id}" ${v.onsale ? 'checked' : ''} data-existing="true">
                                            <label class="form-check-label ms-2 mt-1 fw-semibold ${v.onsale ? 'text-success' : 'text-secondary'}" for="toggleStatus${v.id}">${v.onsale ? 'Active' : 'Inactive'}</label>
                                        </div>
                                    </div>
                                </div>
                                `;
                                container.append(row);
                            });
                        }
                        $('#editProductModal').modal('show');
                    } else {
                        alert('Product not found.');
                    }
                },
                error: function(err) {
                    console.error(err);
                    alert('Error fetching product data.');
                }
            });
        }
    </script>
