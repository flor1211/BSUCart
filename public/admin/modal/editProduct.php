<?php
    session_start();

    require_once __DIR__ . '/../../../controllers/ProductController.php';
    require_once __DIR__ . '/../../../config/helpers.php';

    $id = $_GET['id'];

    $controller = new ProductController();
    $result = $controller->fetchProductDetails($id);
    $details = $result['data'] ?? [];

    $result = $controller->fetchProductImagebyId($id);
    $image = $result['data']['data'] ?? [];

    $resultVariations = $controller->fetchAdminProductVariationsbyId($id);
    $variations = $resultVariations['data'] ?? [];

?>
<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content ">
        
        <div class="modal-header bg-danger text-white">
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
    
                    <?php 
                        // echo "<pre>";
                        // print_r($details);
                        // echo "</pre>";

                    ?>
                        <!-- Column 1 -->
                        <div class="col-md-7">
                            <input type="number" class="form-control shadow-sm d-none" name="editproductID" id="editproductID" value="<?= $details['product_id'] ?>" readonly>
                            <!-- Name -->
                            <div class="mb-3">
                                <label for="editproductName" class="form-label fw-semibold">Name</label>
                                <input type="text" class="form-control shadow-sm" name="editproductName" id="editproductName" value="<?= $details['product_name'] ?>" placeholder="Enter product name" required>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="editProductDescription" class="form-label fw-semibold">Description</label>
                                <textarea class="form-control shadow-sm" name="editProductDescription" id="editProductDescription" rows="4" placeholder="Enter product description">
                                    <?= htmlspecialchars($details['product_description'] ?? '') ?>
                                </textarea>
                            </div>
                        </div>

                        <!-- Column 2 -->
                        <div class="col-md-5">

                            <!-- Category -->
                            <div class="mb-3">
                                <label for="editproductCategory" class="form-label fw-semibold">Category</label>
                                <select class="form-select shadow-sm" name="editproductCategory" id="editproductCategory" required>
                                    <option value="" selected>
                                        Select Category
                                    </option>
                                </select>
                            </div>

                            <script>
                                const productImages = <?= json_encode(array_map(function($img){
                                    return image($img['image']);
                                }, $image ?? [])); ?>;
                            </script>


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
                        <div class="row mb-2 fw-semibold text-muted">
                            <div class="col-4">Name</div>
                            <div class="col-2">Price</div>
                            <div class="col-2 me-2">Stock</div>
                            <div class="col-2 ms-4">Adjust Stock</div>
                            <div class="col-1 ms-3">On Sale</div>
                        </div>

                    <div id="editvariationContainer">
                        <!-- <div class="mb-3 g-2 variation-row row align-items-center">

                            <div class="col-4">
                                <input type="hidden" name="existingVariationId[]" value="${variation.id}">
                                <input type="text" class="form-control shadow-sm"
                                    name="variationName[]" value="${variation.name}" required>
                            </div>

                            <div class="col-2">
                                <input type="number" class="form-control shadow-sm"
                                    name="variationPrice[]" value="${variation.price}" required>
                            </div>

                            <div class="col-2 me-2">
                                <input type="number" class="form-control shadow-sm"
                                    name="variationStock[]" value="${variation.stock}" readonly>
                            </div>

                            <div class="col-2 d-flex align-items-center gap-2 border-start ps-3">
                                <input type="number"
                                    class="form-control shadow-sm"
                                    name="newStock[]"
                                    value="0"
                                    style="width:80px;">

                                <button type="button" class="btn btn-success btn-sm qty-plus">
                                    <i class="bi bi-plus-lg"></i>
                                </button>

                                <button type="button" class="btn btn-danger btn-sm qty-minus">
                                    <i class="bi bi-dash-lg"></i>
                                </button>
                            </div>

                            <div class="col-1 ms-5">
                                <button type="button" class="btn btn-danger remove-variation">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div> -->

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


<?php include 'updateStock.php'; ?>

    <script>
        $('#editProductModal').on('shown.bs.modal', function () {

            /* ================= TINYMCE ================= */
            if (tinymce.get('editProductDescription')) {
                tinymce.get('editProductDescription').remove();
            }

            tinymce.init({
                selector: '#editProductDescription',
                height: 300,
                menubar: false,
                plugins: 'lists link image table code',
                toolbar: 'undo redo | bold italic underline | bullist numlist | alignleft aligncenter alignright',
                branding: false
            });

            /* ================= CATEGORY ================= */
            const currentCategoryId = "<?= $details['category_id'] ?? '' ?>";
            const categorySelect = document.getElementById("editproductCategory");

            fetch("/bsucart/api/admin/fetchCategories.php")
                .then(res => res.json())
                .then(data => {

                    categorySelect.innerHTML = '';
                    categorySelect.appendChild(new Option('Select Category', ''));

                    if (data.success) {
                        data.data.forEach(cat => {
                            const option = new Option(cat.category_name, cat.category_id);

                            // AUTO SELECT HERE
                            if (String(cat.category_id) === String(currentCategoryId)) {
                                option.selected = true;
                            }

                            categorySelect.appendChild(option);
                        });
                    } else {
                        categorySelect.appendChild(new Option('No categories found', ''));
                    }
                })
                .catch(err => {
                    console.error(err);
                    categorySelect.innerHTML = '<option value="">Failed to load categories</option>';
            });

            /* ================= IMAGES ================= */
            const slots = document.querySelectorAll('#editProductModal .image-slot-wrapper');

            slots.forEach((wrapper, index) => {

                const slot = wrapper.querySelector('.image-slot');
                const input = slot.querySelector('input[type="file"]');
                const removeBtn = wrapper.querySelector('.remove-btn');
                const icon = slot.querySelector('i');

                slot.style.backgroundImage = '';
                icon.classList.remove('d-none');
                removeBtn.classList.add('d-none');

                if (productImages[index]) {
                    slot.style.backgroundImage = `url(${productImages[index]})`;
                    slot.style.backgroundSize = 'cover';
                    slot.style.backgroundPosition = 'center';
                    icon.classList.add('d-none');
                    removeBtn.classList.remove('d-none');
                }

                slot.onclick = () => input.click();

                input.onchange = () => {
                    const file = input.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = e => {
                        slot.style.backgroundImage = `url(${e.target.result})`;
                        icon.classList.add('d-none');
                        removeBtn.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                };

                removeBtn.onclick = () => {
                    input.value = '';
                    slot.style.backgroundImage = '';
                    icon.classList.remove('d-none');
                    removeBtn.classList.add('d-none');
                };
            });

            /* ================= VARIATIONS ================= */
            const existingVariations = <?= json_encode($variations ?? []) ?>;
            const container = document.getElementById("editvariationContainer");

            function renderExistingVariations() {
                container.innerHTML = '';

                if (!existingVariations.length) {
                    container.innerHTML = `
                        <div class="text-muted fst-italic mb-2">No variations available</div>
                    `;
                    return;
                }

                existingVariations.forEach(variation => {
                    const row = document.createElement("div");
                    row.classList.add("mb-3", "g-2", "variation-row", "row", "align-items-center", "flex-nowrap");

                    row.innerHTML = `
                        <div class="col-4">
                            <input type="hidden" name="existingVariationId[]" value="${variation.id}">
                            <input type="text" class="form-control shadow-sm"
                                name="variationName[]" value="${variation.name}" data-existing="1" 
                                required>
                        </div>

                        <div class="col-2">
                        <input type="text" class="form-control shadow-sm"
                            name="variationPrice[]" value="${variation.price}" data-existing="1"
                            oninput="
                                // Remove everything except digits and dot
                                this.value = this.value.replace(/[^0-9.]/g,'');
                                // Only allow one dot
                                const parts = this.value.split('.');
                                if(parts.length > 2) {
                                    this.value = parts[0] + '.' + parts[1];
                                }
                            "
                            required>

                        </div>

                        <div class="col-2 me-2">
                            <input type="number" class="form-control shadow-sm"
                                name="variationStock[]" value="${variation.stock}" data-existing="1" readonly>
                        </div>

                        <div class="col-2 d-flex align-items-center gap-2 border-start ps-3">
                            <input type="number"
                                class="form-control shadow-sm"
                                name="newStock[]"
                                value="0"
                                min="0"
                                min="0" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required"
                                style="width:80px;">

                            <button type="button" class="btn btn-success btn-sm qty-plus">
                                <i class="bi bi-plus-lg"></i>
                            </button>

                            <button type="button" class="btn btn-danger btn-sm qty-minus">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                        </div>

                        <div class="col-2 d-flex justify-content-center">
                            <div class="form-check form-switch">
                                <input type="hidden" name="onSale[]" value="0">
                                <input class="form-check-input on-sale-toggle" 
                                    type="checkbox"
                                    name="onSale[]"
                                    value="1" 
                                    ${variation.onsale == 1 ? 'checked' : ''}>
                            </div>
                        </div>
                    `;


                    editvariationContainer.appendChild(row);

                });
            }
    
            renderExistingVariations();

            
        });

    </script>

    <script>
        let selectedRow = null;
        let operationType = null;

        document.addEventListener("click", function(e) {

            if (e.target.closest(".qty-plus")) {
                selectedRow = e.target.closest(".variation-row");
                operationType = "add";
                openStockModal(selectedRow, "add");
            }
            if (e.target.closest(".qty-minus")) {
                selectedRow = e.target.closest(".variation-row");
                operationType = "subtract";
                openStockModal(selectedRow, "subtract");
            }
        });

        function openStockModal(row, type) {
            const variationName = row.querySelector('input[name="variationName[]"]').value;
            const currentStockInput = row.querySelector('input[name="variationStock[]"]');
            const adjustInput = row.querySelector('input[name="newStock[]"]');

            const currentStock = parseInt(currentStockInput.value) || 0;
            const adjustValue = parseInt(adjustInput.value) || 0;

            /* ================= VALIDATION ================= */

            if (isNaN(adjustValue) || adjustValue <= 0) {
                notyf.error("Please enter a valid quantity greater than 0.");
                adjustInput.focus();
                return;
            }

            if (type === "subtract" && adjustValue > currentStock) {
                notyf.error("Cannot subtract more than the available stock.");
                adjustInput.focus();
                return;
            }

            let finalStock = type === "add"
                ? currentStock + adjustValue
                : currentStock - adjustValue;

            if (finalStock < 0) finalStock = 0;

            document.getElementById("stockVariationName").textContent = variationName;
            document.getElementById("stockQuantity").textContent = adjustValue;
            document.getElementById("prevStock").textContent = currentStock;
            document.getElementById("newStock").textContent = finalStock;
            document.getElementById("operation").textContent = type;

            const modal = new bootstrap.Modal(document.getElementById('updateStockModal'));
            modal.show();
        }


        /* CONFIRM BUTTON FUNCTION */
        document.getElementById("confirmUpdateStockBtn").addEventListener("click", function() {

            if (!selectedRow) return;

            const currentStockInput = selectedRow.querySelector('input[name="variationStock[]"]');
            const adjustInput = selectedRow.querySelector('input[name="newStock[]"]');

            const currentStock = parseInt(currentStockInput.value);
            const adjustValue = parseInt(adjustInput.value);

            let updatedStock = operationType === "add"
                ? currentStock + adjustValue
                : currentStock - adjustValue;

            if (updatedStock < 0) updatedStock = 0;

            // Update stock display in form
            currentStockInput.value = updatedStock;
            currentStockInput.classList.add('border-warning');

            // Reset adjustment input
            adjustInput.value = 0;

            bootstrap.Modal.getInstance(document.getElementById('updateStockModal')).hide();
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

            const formData = new FormData(this);
            const name = $('#editproductName').val().trim();
            const category = $('#editproductCategory').val();
            const description = tinymce.get('editProductDescription').getContent();

            if (!name || !category) {            
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Product name and category are required.',
                    timer: 2000,
                    showConfirmButton: false
                });

                return;
            }

            const updatedVariations = [];
            const newVariations = [];

            $('#editvariationContainer .variation-row').each(function(){
                const nameInput = $(this).find('input[name="variationName[]"]');
                const price = $(this).find('input[name="variationPrice[]"]').val();
                const stock = $(this).find('input[name="variationStock[]"]').val();
                const onSale = $(this).find('.on-sale-toggle').is(':checked') ? 1 : 0;


            if(nameInput.attr('data-existing')){
                updatedVariations.push({
                id: $(this).find('input[name="existingVariationId[]"]').val(),
                name: nameInput.val(),
                price,
                stock,
                onSale
            });
            } else {
                newVariations.push({ name: nameInput.val(), price, stock });
            }
            });


            formData.append('data', JSON.stringify({
                id: $('#editproductID').val(),
                name,
                category,
                description,
                updatedVariations,
                newVariations
            }));

            $.ajax({
                url: '/bsucart/api/admin/product/updateProduct.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: res => {
                    const json = typeof res === 'string' ? JSON.parse(res) : res;
                    
                    Swal.fire({
                        icon: json.success ? 'success' : 'error',
                        title: json.success ? 'Success' : 'Error',
                        text: json.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        if(json.success) location.reload();
                    });
                },
                error: () => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: 'Something went wrong. Please try again later.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });

        });
    </script>



