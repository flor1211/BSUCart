<?php
    session_start();
    
    include "includes/session.php";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1">
        <title>BatStateU Cart | Products</title>
     
        <!-- Google Fonts Icons-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

        <!-- TinyMCE CDN -->
        <script src="https://cdn.tiny.cloud/1/o8jecf5tw1u8tgu8z4zw1mvjjgu791kz2j8m9257eykx0jd6/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

        <!-- Bootstrap CDN -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <!-- Bootstrap Icon CDN -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

        <!-- DataTables css -->
        <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
        <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">


        <link rel="stylesheet" href="../assets/css/staff/newstaff.css">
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

            .border-start-thick {
            border-left-width: 5px !important;
            }

            .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            }
        </style>
    </head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <?php include 'includes/header.php'; ?>

    <main class="main-content">

        <div class="page-header d-flex align-items-center">
            <h2 class="mb-0">Products</h2>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button>
                <div class="vr mx-2"></div> -->
                <!-- <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-lg"></i><span> Add Category</span>
                </button> -->
            </div>
        </div>

        <!-- <div class="container-fluid py-3">
            <div class="row g-3">

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-box fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Total Products</h5>
                                <h3 class="fw-bold">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-star-fill fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Best-Selling</h5>
                                <h3 class="fw-bold">3</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-exclamation-triangle fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Low Stock Items</h5>
                                <h3 class="fw-bold">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-x-circle fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Out of Stock</h5>
                                <h3 class="fw-bold">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div> -->


        <div class="content">
            <div class="container-fluid p-4">
                <table id="productsTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <!-- <th>Image</th> -->
                            <th>Category</th>
                            <th>Product Name</th>
                            <th>Stocks Available</th>
                            <!-- <th>Starting Price</th> -->
                            <th>Action</th>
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
        
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  

    <script src="/bsucart/public/assets/js/admin.js"></script>

    <!-- </?php include __DIR__ . '/../../config/alerts.php'; ?> -->

    <!-- </?php include "modal/viewProduct.php" ?> -->

    <div id="manageProductModalContainer"></div>

    <script>

        const notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'right',
                y: 'top',
            },
            ripple: true,
            dismissible: false
        });

        function notyfAlert(type, message) {
            if (type === "success") {
                notyf.success(message);
            } else if (type === "error") {
                notyf.error(message);
            } else {
                notyf.open({
                    type: type,
                    message: message
                });
            }
        }

        function sweetAlert(type, title, message, timer = 2000) {
            Swal.fire({
                icon: type,
                title: title,
                text: message,
                showConfirmButton: false, 
                timer: timer, 
                timerProgressBar: true
            });
        }

    </script>

    <script>
        $(document).ready(function() {
            const table = $('#productsTable').DataTable({
                responsive: true,
                ajax: {
                    url: '/bsucart/api/admin/fetchAdminProducts.php',
                    dataSrc: ''
                },
                columns: [
                    {data: 'product_id', visible: false, searchable: false},
                    {data: 'category_name', responsivePriority: 2},
                    {data: 'product_name', responsivePriority: 3},
                    {data: 'total_stock', responsivePriority: 4},
                    // {data: 'price', responsivePriority: 5},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-danger me-1 viewInfo" data-id="${row.product_id}">
                                    <i class="bi bi-eye"></i> View More
                                </button>
                            `;
                        }
                    }
                ],
                dom: `
                    <'row mb-3 d-flex align-items-center justify-content-between'
                        <'col-sm-6 d-flex align-items-center gap-2'f<'categoryFilter'>>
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
            $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');
        });

        
    </script>

    <!-- View Info -->
    <script>
        $(document).on('click', '.viewInfo', function() {
            const productID = $(this).data('id');

            $.get('/bsucart/public/staff/modal/editProduct.php', { id: productID }, function(modalHtml) {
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
                        text: "An error occured. Try again later!",
                        timer: 2000,
                        showConfirmButton: false
                    });
            });
        });
    </script>


</body>
</html>

