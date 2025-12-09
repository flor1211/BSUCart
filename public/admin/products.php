<?php
    
    session_start();
    
    include "includes/session.php";
    require_once __DIR__ . '/../../config/helpers.php';

    if (isset($_SESSION['product_status']) && isset($_SESSION['product_message'])){
        sweetAlert($_SESSION['product_status'], $_SESSION['product_message']);
        unset($_SESSION['product_status']);
        unset($_SESSION['product_message']);

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Products</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/admin/adminsidebar.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <!-- <script src="https://cdn.tiny.cloud/1/cqwbwm1c610q7i2j8tr6jtvdnq0xw5f12f1qt4ewuwgqmebt/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script> -->
    <script src="https://cdn.tiny.cloud/1/cqwbwm1c610q7i2j8tr6jtvdnq0xw5f12f1qt4ewuwgqmebt/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Notyf -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>

    <style>
        .main-content {
            margin-top: 70px;
            padding: 1.5rem;
            background: #ffffffff;
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
        }

        .content {
            background: #ffffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <?php include "includes/newsidebar.php" ?>
    <?php include "includes/header.php" ?>
    
    <main class="main-content">
        <div class="page-header d-flex align-items-center">
            <h1 class="mb-0">Products</h1>

            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="btn btn-danger btn-sm " data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="bi bi-plus-lg"></i><span> Add Product</span>
                </button>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid p-4">
                <table id="productsTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <!-- <th>Image</th> -->
                            <th>Category</th>
                            <th>Product Name</th>
                            <th>Description</th>
                            <th>Stocks Available</th>
                            <th>Starting Price</th>
                            <th>Created at</th>
                            <th>Actions</th> 
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        
    </main>

    <label for="sidebar-toggle" class="overlay"></label>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="/bsucart/public/assets/js/admin.js"></script>

    <!-- DataTables and Buttons -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <!-- DataTables Responsive JS -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>


    <!-- File generators -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <?php include __DIR__ . '/../../config/alerts.php'; ?>
    
    <div id="manageProductModalContainer"></div>
    <div id="editMdalContainer"></div>

    <?php include "modal/addProduct.php" ?>
    <?php include "modal/addCategory.php" ?>

    <script>
        $(document).ready(function() {

            initImageUpload('#addProductModal');
            const table = $('#productsTable').DataTable({
                responsive: true,
                ajax: {
                    url: '/bsucart/api/admin/fetchAdminProducts.php',
                    dataSrc: ''
                },
                columns: [
                    {data: 'product_id', responsivePriority: 1},
                    {data: 'category_name', responsivePriority: 2},
                    {data: 'product_name', responsivePriority: 3},
                    {data: 'product_description', responsivePriority: 999, orderable: false},
                    {data: 'total_stock', responsivePriority: 5},
                    {data: 'price', responsivePriority: 4},
                    {data: 'created_at', responsivePriority: 6},
                    {
                        data: null,
                        responsivePriority: 1,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-danger me-1 editProduct" data-id="${row.product_id}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                            `;
                        }
                                // <button class="btn btn-sm btn-danger deleteProduct" data-id="${row.product_id}">
                                //     <i class="bi bi-trash"></i>
                                // </button>
                    }
                ],
                dom: `
                    <'row mb-3 d-flex align-items-center justify-content-between'
                        <'col-sm-6 d-flex align-items-center gap-2'f<'categoryFilter'><'stockFilter'>>
                        <'col-sm-6 text-end'B>
                    >
                    <'row'<'col-sm-12'tr>>
                    <'row mt-3'
                        <'col-sm-4 mt-2'l>
                        <'col-sm-4 text-center'i>
                        <'col-sm-4 mt-0 text-end'p>
                    >
                `,
                lengthMenu: [[5, 10, 25, 50, 100], [5, 10, 25, 50, "All"]],
                buttons: [
                    { extend: 'excel', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm me-2' },
                    { extend: 'pdf', text: '<i class="bi bi-filetype-pdf"></i> PDF', className: 'btn btn-danger btn-sm me-2' },
                    { extend: 'csv', text: '<i class="bi bi-filetype-csv"></i> CSV', className: 'btn btn-secondary btn-sm me-2' },
                    { extend: 'print', text: '<i class="bi bi-printer"></i> Print', className: 'btn btn-primary btn-sm me-2' },
                    { extend: 'copy', text: '<i class="bi bi-clipboard"></i> Copy', className: 'btn btn-dark btn-sm' }
                ]
            });

            $.ajax({
                url: '../../api/admin/fetchCategories.php',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res.success && res.data.length > 0) {
                        let dropdown = `
                            <select id="categoryFilterDropdown" class="form-select form-select-sm w-auto">
                                <option value="">All Categories</option>
                                ${res.data.map(cat => `<option value="${cat.category_name}">${cat.category_name}</option>`).join('')}
                            </select>
                        `;
                        $('div.categoryFilter').html(dropdown);


                        $('#categoryFilterDropdown').on('change', function() {
                            const value = $(this).val();
                            table.column(1).search(value).draw();
                        });
                    }
                }
            });

            $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
            $('div.dataTables_filter input').addClass('form-control  ms-2').attr('placeholder', 'Search...');
        });

        
    </script>

    <script>
        const notyf = new Notyf({
            duration: 2500,
            position: { x: 'right', y: 'top' },
            ripple: true,
            dismissible: false
        });
    </script>

    <!-- Image Upload -->
    <script>
        function initImageUpload(modalSelector) {
            const modal = document.querySelector(modalSelector);
            if (!modal) return;

            modal.querySelectorAll('.image-slot-wrapper').forEach(wrapper => {
                const slot = wrapper.querySelector('.image-slot');
                const fileInput = slot.querySelector('input[type="file"]');
                const plusIcon = slot.querySelector('.bi-plus-lg');
                const removeBtn = wrapper.querySelector('.remove-btn');

                // Open file dialog only if slot is empty
                slot.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (!fileInput.value) fileInput.click();
                });

                // Prevent click on input from bubbling
                fileInput.addEventListener('click', (e) => e.stopPropagation());

                // Preview uploaded image
                fileInput.addEventListener('change', (event) => {
                    const file = event.target.files[0];
                    if (!file) return;

                    const allowedTypes = ["image/jpeg", "image/png"];
                    if (!allowedTypes.includes(file.type)) {
                        notyf.error("Only JPG, PNG files are allowed.");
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
                });

                // Remove image
                removeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    fileInput.value = "";
                    slot.style.backgroundImage = "none";
                    plusIcon.style.display = "block";
                    removeBtn.classList.add('d-none');
                });
            });
        }

    </script>

    <!-- Edit Product -->
    <script>
        $(document).on('click', '.editProduct', function() {
            const productID = $(this).data('id');
            console.log(productID);

            $.get('/bsucart/public/admin/modal/editProduct.php', { id: productID }, function(modalHtml) {
                $('#manageProductModalContainer').html(modalHtml);

                const modalEl = document.getElementById('editProductModal');
                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                $(modalEl).on('hidden.bs.modal', function() {
                    $(this).remove();

                    $('.modal-backdrop').remove();
                });
            }).fail(function() {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "An error occured. Try to refresh this tab.",
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });
    </script>





</body>
</html>
