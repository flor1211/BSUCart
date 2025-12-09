<?php

    session_start();
    
    include "includes/session.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Categories</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/admin/adminsidebar.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/o8jecf5tw1u8tgu8z4zw1mvjjgu791kz2j8m9257eykx0jd6/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    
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
            <h1 class="mb-0">Categories</h1>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button> -->
                <div class="vr mx-2"></div>
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-lg"></i><span> Add Category</span>
                </button>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid p-4">
                <table id="categoriesTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Category Name</th>
                            <th>No. of Products</th>
                            <!-- <th>Stocks Available</th> -->
                            <th>Created at</th>
                            <th>Actions</th> 
                        </tr>
                    </thead>
                </table>
            </div>
        </div>


        
    </main>

    <label for="sidebar-toggle" class="overlay"></label>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Modals -->
    <?php include "modal/addCategory.php" ?>
    <?php include "modal/editCategory.php" ?>

    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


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

    <script src="/bsucart/public/assets/js/admin.js"></script>


    <!-- Display -->
    <script>
        $(document).ready(function() {
            const table = $('#categoriesTable').DataTable({
                ajax: {
                    url: '../../api/admin/fetchAdminCategories.php',
                    dataSrc: ''
                },
                columns: [
                    {data: 'category_id'},
                    {   
                        data: 'category_image',
                        render: function(data, type, row){
                            return '<img src="'+data+'" width="60" height="60" class="rounded">';
                        },
                        orderable: false,
                        searchable: false
                    },
                    {data: 'category_name'},
                    {data: 'products'},
                    {data: 'created_at'},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-primary me-1 editCategory" data-id="${row.category_id}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            `;
                        }
                    }
                ],
                dom: `
                    <'row mb-3'
                        <'col-sm-6 d-flex align-items-center'f>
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
                    // { extend: 'print', text: '<i class="bi bi-printer"></i> Print', className: 'btn btn-primary btn-sm me-2' },
                    {
                        extend: 'print',
                        text: '<i class="bi bi-printer"></i> Print',
                        className: 'btn btn-primary btn-sm me-2',
                        exportOptions: {
                            columns: [0, 2, 3, 4],
                            stripHtml: false  
                        },
                        customize: function (win) {
                            $(win.document.body).find('table')
                                .addClass('table table-bordered table-striped')
                                .css('width', '80%%');

                            $(win.document.body).find('img').css({
                                'width': '60px',
                                'height': '60px',
                                'border-radius': '0'
                            });
                        }
                    },

                    { extend: 'copy', text: '<i class="bi bi-clipboard"></i> Copy', className: 'btn btn-dark btn-sm' }
                ]
            });

            $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
            $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');
        });

        
    </script>

    <!-- Edit Category -->
    <script>

        let categoryID = 0;

        $(document).on('click', '.editCategory', function() {
            categoryID = $(this).data('id');

            $.ajax({
                url: '../../api/admin/category/fetchCategoryDetails.php',
                type: 'GET',
                data: { id: categoryID },
                dataType: 'json',
                success: function(res) {
                    if (!res.success) {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An error occured. Category not found.",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        return;
                    }
                    const data = res.data;

                    $('#editcategoryID').val(data.category_id);
                    $('#editcategoryName').val(data.category_name);
        
                    $('#editCategoryModal').modal('show');
                },
                error: function(err){
                    console.error(err);
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "An error occured. Failed to fetch data",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        });
    </script>

    <?php include __DIR__ . '/../../config/alerts.php'; ?>
</body>
</html>
