<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Categories</title>
    
    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/9y9sgvu4boelofvul63l2fknzx3njz1zgcwzz9dcygqenqmf/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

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

    <header>
        <div class="menu-toggle">
            <label for="sidebar-toggle">
                <i class="bi bi-list"></i>
            </label>
        </div>

        <div class="header-icons">
            <i class="bi bi-search"></i>
            <i class="bi bi-bookmark"></i>
            <i class="bi bi-envelope"></i>
        </div>
    </header>

    <main class="main-content">
        <div class="page-header d-flex align-items-center">
            <h2 class="mb-0">Categories</h2>

            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button>
                <div class="vr mx-2"></div>
                <!-- <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-lg"></i><span> Add Category</span>
                </button> -->
            </div>
        </div>

        <div class="container-fluid py-3">
            <div class="row g-3">

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-primary border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-primary text-white me-3">
                                <i class="bi bi-tags fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Total Categories</h5>
                                <h3 class="fw-bold">0</h3>
                                <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-success border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-success text-white me-3">
                                <i class="bi bi-check-circle fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Active Categories</h5>
                                <h3 class="fw-bold">0</h3>
                                <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-warning border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-warning text-dark me-3">
                                <i class="bi bi-x-circle fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Inactive Categories</h5>
                                <h3 class="fw-bold">0</h3>
                                <small class="text-danger"><i class="bi bi-arrow-down me-1"></i>Review</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-info border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-info text-white me-3">
                                <i class="bi bi-box-seam fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Total Products</h5>
                                <h3 class="fw-bold">0</h3>
                                <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                            </div>
                        </div>
                    </div>
                </div>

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
                            <th>Created at</th>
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
        
    <script src="../assets/js/admin.js"></script>


    <!-- Display -->
    <script>
        $(document).ready(function() {
            const table = $('#categoriesTable').DataTable({
                responsive: true,
                ajax: {
                    url: '../../api/admin/fetchAdminCategories.php',
                    dataSrc: ''
                },
                columns: [
                    {data: 'category_id', responsivePriority:1},
                    {   
                        data: 'category_image',
                        render: function(data, type, row){
                            return '<img src="'+data+'" width="60" height="60" class="rounded">';
                        },
                        orderable: false,
                        searchable: false,
                        responsivePriority:2
                    },
                    {data: 'category_name', responsivePriority:3},
                    {data: 'products', responsivePriority:4},
                    {data: 'created_at', responsivePriority:5},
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


</body>
</html>
