<?php
    session_start();

    require_once __DIR__ . '/../../../controllers/ProductController.php';
    require_once __DIR__ . '/../../../config/helpers.php';

    $id = $_GET['id'];

    $controller = new ProductController();
    $result = $controller->fetchProductDetails($id);
    $details = $result['data'];

    $result = $controller->fetchProductImagebyId($id);
    $image = $result['data']['data'];

    $result = $controller->fetchAdminProductVariationsbyId($id);
    $variations = $result['data'];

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
                            <input type="number" class="form-control shadow-sm d-none" name="editproductID" id="editproductID" value="<?= htmlspecialchars($details['product_id']) ?>" readonly>
                            <!-- Name -->
                            <div class="mb-3">
                                <label for="editproductName" class="form-label fw-semibold">Name</label>
                                <input type="text" class="form-control shadow-sm" name="editproductName" id="editproductName" value="<?= htmlspecialchars($details['product_name']) ?>"readonly>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="editProductDescription" class="form-label fw-semibold">Description</label>
                                <textarea class="form-control shadow-sm" name="editProductDescription" id="editProductDescription" rows="4" readonly>
                                    <?= htmlspecialchars($details['product_description'] ?? '') ?>
                                </textarea>
                            </div>
                        </div>

                        <!-- Column 2 -->
                        <div class="col-md-5">

                            <!-- Category -->
                            <div class="mb-3">
                                <label for="editProductCategory" class="form-label fw-semibold">Category</label>
                                <input type="text" class="form-control shadow-sm" name="editProductCategory" id="editProductCategory" value="<?= htmlspecialchars($details['category_name']) ?>"readonly>
                            </div>


                            <!-- Images -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Image/s</label>
                                <div class="d-flex gap-2 flex-wrap justify-content-start">

                                    <?php if (!empty($image)): ?>
                                        <?php foreach ($image as $img): ?>
                                                <img 
                                                    src="<?= image($img['image']) ?>" 
                                                    class="img-thumbnail shadow-sm"
                                                    style="width:120px;height:120px;object-fit:cover;"
                                                    alt="Product Image">
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted fst-italic">No images available</p>
                                    <?php endif; ?>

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

                    </div>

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
                branding: false,
                readonly: true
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
                                name="variationName[]" value="${variation.name}" data-existing="1" readonly>
                        </div>

                        <div class="col-2">
                            <input type="number" class="form-control shadow-sm"
                                name="variationPrice[]" value="${variation.price}" data-existing="1" readonly>
                        </div>

                        <div class="col-2 me-2">
                            <input type="number" class="form-control shadow-sm"
                                name="variationStock[]" value="${variation.stock}" data-original-stock="${variation.stock}" data-existing="1" readonly>
                        </div>

                        <div class="col-2 d-flex align-items-center gap-2 border-start ps-3">
                            <input type="number"
                                class="form-control shadow-sm"
                                name="newStock[]"
                                value="0"
                                style="width:80px;" min="0" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>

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
                                    ${variation.onsale == 1 ? 'checked' : ''}
                                    disabled>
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
                operationType = "remove";
                openStockModal(selectedRow, "remove");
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
                notyfAlert("error", "Please enter a valid quantity greater than 0.");
                adjustInput.focus();
                return;
            }

            if (type === "remove" && adjustValue > currentStock) {
                notyfAlert("error", "Cannot remove more than the available stock.");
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
            currentStockInput.classList.add("border-warning");

            // Reset adjustment input
            adjustInput.value = 0;

            bootstrap.Modal.getInstance(document.getElementById('updateStockModal')).hide();
        });
    </script>


    
    <!-- Submit -->
    <script>
        // Submit Edit Product Form
        $(document).on('submit', '#editproductForm', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const description = tinymce.get('editProductDescription').getContent();

            const updatedVariations = [];

            $('#editvariationContainer .variation-row').each(function(){
                const nameInput = $(this).find('input[name="variationName[]"]');
                const stock = $(this).find('input[name="variationStock[]"]').val();
                const onSale = $(this).find('.on-sale-toggle').is(':checked') ? 1 : 0;

                if(nameInput.attr('data-existing')){

                    const stockInput = $(this).find('input[name="variationStock[]"]');
                    const originalStock = parseInt(stockInput.data('original-stock'));
                    const currentStock  = parseInt(stockInput.val());

                    if (originalStock !== currentStock) {
                        updatedVariations.push({
                            id: $(this).find('input[name="existingVariationId[]"]').val(),
                            stock: currentStock,
                            onSale
                        });
                    }
                }

            });


            formData.append('data', JSON.stringify({
                id: $('#editproductID').val(),
                updatedVariations,
            }));

            $.ajax({
                url: '/bsucart/api/staff/product/updateStocks.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: res => {
                    const json = typeof res === 'string' ? JSON.parse(res) : res;
                    console.log(json);
                    sweetAlert("success", "Product Updated", json.message);

                    if (json.success) {
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    }
                },
                error: () => notyfAlert("error", 'Server error')
            });

        });
    </script>



