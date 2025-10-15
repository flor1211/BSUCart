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

    <link rel="stylesheet" href="../assets/css/admin/admin.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/9y9sgvu4boelofvul63l2fknzx3njz1zgcwzz9dcygqenqmf/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <style>
        .content {
            background-color: var(--bs-light);
            min-height: calc(100vh - 60px);
        }
        
    </style>

</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <?php include "includes/sidebar.php" ?>

        <main class="main-content">
            <div class="page-header d-flex align-items-center">
                <button class="sidebar-menu-button me-2">
                    <span class="material-symbols-rounded">menu</span>
                </button>
                <h1 class="mb-0">Products</h1>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <button class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                    </button>
                    <button class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                    </button>
                    <div class="vr mx-2"></div>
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

    </div>


    <!-- Modals -->
    <?php include "modal/manageProduct.php" ?>
    <?php include "modal/addCategory.php" ?>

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

    <!-- File generators -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
        
    <script src="../assets/js/admin.js"></script>

    <script>
        // $(document).ready(function() {
        //     $('#productsTable').DataTable({
        //         ajax: {
        //             url: '../../api/admin/fetchAdminProducts.php',
        //             dataSrc: ''
        //         },
        //         columns: [
        //             {data: 'product_id'},
        //             {data: 'category_name'},
        //             // {   
        //             //     data: 'image',
        //             //     render: function(data, type, row){
        //             //         return '<img src="'+data+'" width="50" height="50" class="rounded">';
        //             //     },
        //             //     orderable: false,
        //             //     searchable: false
        //             // },
        //             {data: 'product_name'},
        //             {data: 'total_stock'},
        //             {data: 'price'},
        //             {data: 'created_at'},
        //             {
        //                 data: null,
        //                 orderable: false,
        //                 searchable: false,
        //                 render: function(data, type, row) {
        //                     return `
        //                         <button class="btn btn-sm btn-primary me-1 editProduct" data-id="${row.product_id}">
        //                             <i class="bi bi-pencil"></i>
        //                         </button>
        //                         <button class="btn btn-sm btn-danger deleteProduct" data-id="${row.product_id}">
        //                             <i class="bi bi-trash"></i>
        //                         </button>
        //                     `;
        //                 }
        //             }
        //         ],
        //         columnDefs: [
        //             // { targets: 1, orderable: false, searchable: false}
        //         ],
        //         dom: "<'row mb-3'<'col-sm-6 d-flex align-items-center'f><'col-sm-6 text-end'B>>" + // top: search left, buttons right
        //             "<'row'<'col-sm-12'tr>>" + // table
        //             "<'row mt-3'<'col-sm-4 mt-2'l><'col-sm-4 text-center'i><'col-sm-4 mt-0 text-end'p>>", // bottom: entries left, info center, pagination righ
        //         lengthMenu: [ [5, 10, 25, 50, 100], [5, 10, 25, 50, "All"] ],
        //         buttons: [
        //             { extend: 'excel', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm me-2' },
        //             { extend: 'pdf', text: '<i class="bi bi-filetype-pdf"></i> PDF', className: 'btn btn-danger btn-sm me-2' },
        //             { extend: 'csv', text: '<i class="bi bi-filetype-csv"></i> CSV', className: 'btn btn-secondary btn-sm me-2' },
        //             { extend: 'print', text: '<i class="bi bi-printer"></i> Print', className: 'btn btn-primary btn-sm me-2' },
        //             { extend: 'copy', text: '<i class="bi bi-clipboard"></i> Copy', className: 'btn btn-dark btn-sm' },
                    
        //         ],
        //         responsive: {
        //             details: true
        //         }
        //     });
        // });

        $(document).ready(function() {
            const table = $('#productsTable').DataTable({
                ajax: {
                    url: '../../api/admin/fetchAdminProducts.php',
                    dataSrc: ''
                },
                columns: [
                    {data: 'product_id'},
                    {data: 'category_name'},
                    {data: 'product_name'},
                    {data: 'total_stock'},
                    {data: 'price'},
                    {data: 'created_at'},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-primary me-1 editProduct" data-id="${row.product_id}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger deleteProduct" data-id="${row.product_id}">
                                    <i class="bi bi-trash"></i>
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


</body>
</html>
