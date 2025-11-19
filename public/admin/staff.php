<?php

    session_start();
    
    // include "includes/session.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>BSU Cart | Staff Management</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/admin/adminsidebar.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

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
            font-size: 1.2rem;
        }

    </style>

</head>

<body>

    <!-- Sidebar -->
    <?php include "includes/newsidebar.php" ?>
    <?php include "includes/header.php" ?>
    
    <main class="main-content">
        <div class="page-header d-flex align-items-center">
            <h2 class="mb-0">Staff Management</h2>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button>
                <div class="vr mx-2"></div> -->
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    <i class="bi bi-plus-lg"></i><span> Add Staff</span>
                </button>
            </div>
        </div>

        <!-- KPI -->
        <div class="container-fluid py-4">
            <div class="row g-3">

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow border-0 rounded-start border-start border-success border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-success text-white me-3">
                                <i class="bi bi-person fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Total Staff</h5>
                                <h3 class="fw-bold" id="kpi_total_staff">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow border-0 rounded-start border-start border-primary border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-primary text-white me-3">
                                <i class="bi bi-person-check fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Active Accounts</h5>
                                <h3 class="fw-bold" id="kpi_active_staff">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-person-slash fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Inactive Accounts</h5>
                                <h3 class="fw-bold" id="kpi_inactive_staff">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow border-0 rounded-start border-start border-primary border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-info text-white me-3">
                                <i class="bi bi-speedometer2 fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Total Customers</h5>
                                <h3 class="fw-bold" id="kpi_total_customers">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="content">
            <div class="container-fluid p-4">
                <table id="staffTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Lastname</th>
                            <th>Firstname</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Created at</th>
                            <th>Action</th> 
                        </tr>
                    </thead>
                </table>
            </div>
        </div>


        
    </main>

    <label for="sidebar-toggle" class="overlay"></label>


    <!-- Modals -->
    <?php include "modal/manageStaff.php" ?>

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


    <!-- Display -->
    <script>
        $(document).ready(function() {
            window.staffTable = $('#staffTable').DataTable({
                ajax: {
                    url: '/bsucart/api/admin/staff/fetchUserStaff.php',
                    dataSrc: ''
                },
                columns: [
                    {data: 'user_id', orderable: false},
                    {data: 'staff_lastname', orderable: false},
                    {data: 'staff_firstname', orderable: false},
                    {data: 'staff_mobile', orderable: false},
                    {data: 'user_email', orderable: false},
                    {data: 'user_username', orderable: false},
                    {data: 'created_at'},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-primary me-1 editStudent" data-id="${row.user_id}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger deleteStudent" data-id="${row.user_id}">
                                    <i class="bi bi-trash"></i>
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
                            columns: [0, 1, 2, 3, 4, 5, 6],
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
