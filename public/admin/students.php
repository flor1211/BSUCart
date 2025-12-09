<?php
    session_start();

    include "includes/session.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Student Management</title>
    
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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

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

        .status-line {
            height: 4px;
            background-color: #dee2e6;
            flex-grow: 1;
            max-width: 80px;
            min-width: 30px;
            align-self: center;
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



        #activitylogsTable {
            width: 100% !important;
        }

        /* Allow long text to wrap */
        #activitylogsTable td {
            white-space: normal !important;
            word-break: break-word;
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <?php include "includes/newsidebar.php" ?>
    <?php include "includes/header.php" ?>
    
    <main class="main-content">
        <div class="page-header d-flex align-items-center">
            <h2 class="mb-0">Student Management</h2>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button>
                <div class="vr mx-2"></div> -->
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <i class="bi bi-plus-lg"></i><span> Add Student</span>
                </button>
            </div>
        </div>

        <!-- KPI -->
        <div class="container-fluid py-3">
            <div class="row g-3 mb-1">

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-cart3 fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Total Accounts</h5>
                                <h3 class="fw-bold" id="kpi_total_accounts">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-currency-dollar fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Active Accounts</h5>
                                <h3 class="fw-bold" id="kpi_total_active">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-people fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Inactive Accounts</h5>
                                <h3 class="fw-bold" id="kpi_total_inactive">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="col-sm-6 col-md-3">
                    <div class="card shadow-sm border-0 rounded-start border-start border-primary border-start-thick">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-info text-white me-3">
                                <i class="bi bi-speedometer2 fs-3"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-1">Total Customers</h5>
                                <h3 class="fw-bold" id="kpi_total_customers">0</h3>
                                <small class="text-success"><i class="bi bi-arrow-up me-1"></i>18% since last week</small>
                            </div>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>

        <div class="content">
            <div class="container-fluid p-4">
                <div class="table-responsive">
                    <table id="studentsTable" class="table table-striped table-bordered align-middle" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Lastname</th>
                                <th>Firstname</th>
                                <th>SR Code</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <!-- <th>Created at</th> -->
                                <th>Action</th> 
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>


        
    </main>
    
    <label for="sidebar-toggle" class="overlay"></label>


    <!-- Modals -->
    <!-- </?php include "modal/manageCategory.php" ?> -->
    <div id="viewAccountModalContainer"></div>
    
    <div id="actionAccountModalContainer"></div>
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
        
    <script src="/bsucart/public/assets/js/admin.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  

    <?php include __DIR__ . '/../../config/alerts.php'; ?>

    <!-- Display -->
    <script>
        $(document).ready(function() {
            window.studentTable = $('#studentsTable').DataTable({
                responsive: true,
                ajax: {
                    url: '../../api/admin/fetchUserStudents.php',
                    dataSrc: ''
                },
                columns: [
                    {data: 'user_id'},
                    {data: 'profile_lastname', orderable: false},
                    {data: 'profile_firstname', orderable: false},
                    {data: 'profile_srcode', orderable: false},
                    {data: 'user_email', orderable: false},
                    {data: 'profile_number', orderable: false},
                    {
                        data: 'status',
                        render: function(data, type, row) {
                            let badgeClass = '';
                            let status = (data == 1) ? 'Active' : 'Inactive';

                            switch (data) {
                                case '0':
                                case 0:
                                    badgeClass = 'bg-danger';
                                    break;
                                case '1':
                                case 1:
                                    badgeClass = 'bg-success';
                                    break;
                                default:
                                    badgeClass = 'bg-secondary';
                            }

                            return `<span class="badge rounded-pill ${badgeClass}">${status}</span>`;
                        }
                    },
                    // {data: 'created_at'},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-danger me-1 viewStudent" data-id="${row.user_id}">
                                    <i class="bi bi-pencil"></i> View
                                </button>
                            `;
                        }
                    }
                ],
                dom: `
                    <'row mb-3'
                        <'col-sm-6 d-flex align-items-center'f<'statusFilter'>>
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

            let dropdown = `
                <select id="statusFilterDropdown" class="form-select form-select-sm w-auto">
                    <option value="">All Order Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            `;
            $('div.statusFilter').html(dropdown);

            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                const selectedStatus = $('#statusFilterDropdown').val();
                const tableData = window.studentTable.row(dataIndex).data();

                if (!selectedStatus) return true; // Show all

                return tableData.status == selectedStatus;
            });

            $('#statusFilterDropdown').on('change', function() {
                window.studentTable.draw();
            });


            $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
            $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');

            // Trigger KPI update every time the table redraws
            window.studentTable.on('draw', function () {
                updateKPI();
            });
        });


        
    </script>
    
    <!-- KPI -->
    <script>

        function animateCount(element, start, end, duration = 300) {
            const range = end - start;
            let startTime = null;

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                const progress = Math.min((timestamp - startTime) / duration, 1);
                const value = Math.floor(progress * range + start);

                element.textContent = value.toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            }

            requestAnimationFrame(step);
        }


        function updateKPI() {
            const table = window.studentTable;
            const data = table.rows({ filter: 'applied' }).data();

            let totalAccounts = data.length;
            let totalActive = 0;
            let totalInactive = 0;
            let accounts = new Set();

            for (let i = 0; i < data.length; i++) {
                let row = data[i];

                if (row.status == 1) totalActive++;
                if (row.status == 0) totalInactive++;

                accounts.add(row.user_email);
            }


            const elAccounts = document.getElementById("kpi_total_accounts");
            const elActive = document.getElementById("kpi_total_active");
            const elInactive = document.getElementById("kpi_total_inactive");
            // const elCustomers = document.getElementById("kpi_total_customers");

            animateCount(elAccounts, parseInt(elAccounts.textContent.replace(/[^0-9]/g, "")), totalAccounts);
            animateCount(elActive, parseInt(elActive.textContent.replace(/[^0-9]/g, "")), totalActive);
            animateCount(elInactive, parseInt(elInactive.textContent.replace(/[^0-9]/g, "")), totalInactive);
            // animateCount(elCustomers, parseInt(elCustomers.textContent.replace(/[^0-9]/g, "")), accounts.size);

        }


    </script>

    <!-- View Account --> 
    <script>
        $(document).on('click', '.viewStudent', function() {
            const studentID = $(this).data('id');
            const viewBtn = this;
            viewBtn.disabled = true;

            $.get('/bsucart/public/admin/modal/viewStudent.php', { id: studentID }, function(modalHtml) {
                $('#viewAccountModalContainer').html(modalHtml);

                const modalEl = document.getElementById('viewStudentModal');
                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                $(modalEl).on('hidden.bs.modal', function() {
                    $(this).remove();

                    $('.modal-backdrop').remove();

                    $('#viewAccountModalContainer').empty();
                    viewBtn.disabled = false;
                });
            }).fail(function() {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "An error occured. Try to refresh this tab.",
                    timer: 2000,
                    showConfirmButton: false
                });
                   viewBtn.disabled = true;
            });
        });
    </script>


</body>
</html>
