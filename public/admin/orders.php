<?php

    session_start();
    
    include "includes/session.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Orders</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/admin/adminsidebar.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/9y9sgvu4boelofvul63l2fknzx3njz1zgcwzz9dcygqenqmf/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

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

        /* KPI */


        /* Order History */
        .status-box {
            min-width: 100px;
            flex: 0 0 auto;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            background-color: #fff;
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

        .status-line {
            height: 4px;
            background-color: #dee2e6;
            flex-grow: 1;
            max-width: 80px;
            min-width: 30px;
            align-self: center;
        }

        .history-box {
            transition: all 0.2s ease;
        }

        .history-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .border-start-thick {
            border-left-width: 5px !important;
        }

        
        .card-body span.status-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1 1 auto;
            margin-right: 0.5rem;
        }

        .card-body span.badge {
            flex: 0 0 auto;
        }
    </style>

</head>

<body>


    <!-- Sidebar -->
    <?php include "includes/newsidebar.php" ?>
    <?php include "includes/header.php" ?>

    <main class="main-content">
        <div class="page-header d-flex align-items-center">
            <h1 class="mb-0">Orders</h1>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button> -->
                <div class="vr mx-2"></div>
                <!-- <button class="btn btn-danger btn-sm " data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="bi bi-plus-lg"></i><span> Add Product</span>
                </button> -->
            </div>
        </div>

        <div class="content">   

            <!-- KPI -->
            <div class="container-fluid py-3">
                <div class="row g-3 mb-4">

                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                        <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-cart3 fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Orders</h5>
                                    <h3 class="fw-bold" id="kpi_total_orders">0</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                        <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-currency-dollar fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Amount</h5>
                                    <h3 class="fw-bold" id="kpi_total_revenue">0</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                        <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-people fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Items</h5>
                                    <h3 class="fw-bold" id="kpi_total_items">0</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                        <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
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

                <div class="row g-2">
                    <a href="/bsucart/public/admin/orders/pendingOrders.php" class="col-sm-4 col-md-4 col-lg-2 text-decoration-none">
                        <div class="card shadow-sm border-3 border-danger">
                            <div class="card-body px-3 py-2 d-flex justify-content-between align-items-center">
                                <span class="status-text">Pending</span>
                                <span id="totalPending" class="badge bg-danger text-white fs-6">3</span>
                            </div>
                        </div>
                    </a>

                    <a href="/bsucart/public/admin/orders/approvedOrders.php" class="col-sm-4 col-md-4 col-lg-2 text-decoration-none">
                        <div class="card shadow-sm border-3 border-danger">
                            <div class="card-body px-3 py-2 d-flex justify-content-between align-items-center">
                                <span class="status-text"> Approved</span>
                                <span id="totalApproved" class="badge bg-danger fs-6">4</span>
                            </div>
                        </div>
                    </a>

                    <a href="/bsucart/public/admin/orders/readytopickupOrders.php" class="col-sm-4 col-md-4 col-lg-2 text-decoration-none">
                        <div class="card shadow-sm border-3 border-danger">
                            <div class="card-body px-3 py-2 d-flex justify-content-between align-items-center">
                                <span class="status-text">Ready to Pickup</span>
                                <span id="totalReady" class="badge bg-danger fs-6">2</span>
                            </div>
                        </div>
                    </a>

                    <a href="/bsucart/public/admin/orders/completedOrders.php" class="col-sm-4 col-md-4 col-lg-2 text-decoration-none">
                        <div class="card shadow-sm border-3 border-danger">
                            <div class="card-body px-3 py-2 d-flex justify-content-between align-items-center">
                                <span class="status-text">Completed</span>
                                <span id="totalClaimed" class="badge bg-danger fs-6">3</span>
                            </div>
                        </div>
                    </a>

                    <a href="/bsucart/public/admin/orders/rejectedOrders.php" class="col-sm-4 col-md-4 col-lg-2 text-decoration-none">
                        <div class="card shadow-sm border-3 border-danger">
                            <div class="card-body px-3 py-2 d-flex justify-content-between align-items-center">
                                <span class="status-text">Rejected</span>
                                <span id="totalRejected" class="badge bg-danger fs-6">1</span>
                            </div>
                        </div>
                    </a>

                    <a href="/bsucart/public/admin/orders/cancelledOrders.php" class="col-sm-4 col-md-4 col-lg-2 text-decoration-none">
                        <div class="card shadow-sm border-3 border-danger">
                            <div class="card-body px-3 py-2 d-flex justify-content-between align-items-center">
                                <span class="status-text">Cancelled</span>
                                <span id="totalCancelled" class="badge bg-danger fs-6">5</span>
                            </div>
                        </div>
                    </a>

                </div>

            </div>

            <div class="container-fluid p-4">
                <div class="tabele-responsive">
                    <table id="ordersTable" class="table table-striped table-bordered align-middle" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <!-- <th>Image</th> -->
                                <th>Name</th>
                                <th>Order Reference</th>
                                <th>Status</th>
                                <th>Payment Mode</th>
                                <th>Amount</th>
                                <th>Order Date</th>
                                <th>Actions</th> 
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <label for="sidebar-toggle" class="overlay"></label>

    <script src="/bsucart/public/assets/js/admin.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const notyf = new Notyf({
            duration: 2000,
            position: {
                x: 'right',
                y: 'top'
            },
            ripple: true,
            dismissible: false
        });
    </script>


       <!-- Modals -->
    <div id="viewOrderModalContainer"></div>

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
        


    <script>

        $(document).ready(function() {
            window.ordersTable = $('#ordersTable').DataTable({
                responsive: true,
                ajax: {
                    url: '../../api/admin/fetchAdminOrders.php',
                    dataSrc: ''
                },
                order: [6, 'desc'],
                columns: [
                    {data: 'order_id', orderable: false, responsivePriority: 1},
                    {data: 'fullname', orderable: false, responsivePriority: 3},
                    {data: 'order_reference', responsivePriority: 4},
                    {
                        data: 'order_status',
                        responsivePriority: 5,
                        render: function(data, type, row) {
                            let badgeClass = '';
                            switch (data) {
                                case 'Pending':
                                    badgeClass = 'bg-warning text-dark';
                                    break;
                                case 'Approved':
                                    badgeClass = 'bg-primary text-white';
                                    break;
                                case 'Ready to Pickup':
                                    badgeClass = 'bg-info text-dark';
                                    break;
                                case 'Completed':
                                    badgeClass = 'bg-success';
                                    break;
                                case 'Cancelled':
                                    badgeClass = 'bg-danger';
                                    break;
                                case 'Rejected':
                                    badgeClass = 'bg-danger';
                                    break;
                                default:
                                    badgeClass = 'bg-secondary';
                            }
                            return `<span class="badge rounded-pill ${badgeClass}">${data}</span>`;
                        }
                    },
                    {
                        data: 'mop',
                        responsivePriority: 6,
                        render: function(data, type, row) {
                            const formatted = data.charAt(0).toUpperCase() + data.slice(1).toLowerCase();
                            let badgeClass = '';
                            switch (formatted) {
                                case 'Onsite':
                                    badgeClass = 'bg-danger';
                                    break;
                                case 'Online':
                                    badgeClass = 'bg-danger bg-opacity-75';
                                    break;
                                default:
                                    badgeClass = 'bg-secondary';
                            }
                            return `<span class="badge rounded-pill ${badgeClass}">${formatted}</span>`;
                        }
                    },
                    {data: 'total_amount', responsivePriority: 7},
                    {data: 'created_at', responsivePriority: 8},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        responsivePriority: 2,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-warning me-1 viewOrder" data-id="${row.order_reference}">
                                    <i class="bi bi-eye"></i> View More
                                </button>
                            `;
                        }
                    }
                ],
                dom: `
                    <'row mb-3 align-items-center'
                        <'col-md-6 d-flex align-items-center gap-2'f<'statusFilter'><'paymentFilter'>>
                        <'col-md-6 text-end'B>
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

            let dropdown = `
                <select id="statusFilterDropdown" class="form-select form-select-sm w-auto">
                    <option value="">All Order Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Ready to Pick Up">Ready to Pick Up</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                    <option value="Rejected">Rejected</option>
                </select>
            `;
            $('div.statusFilter').html(dropdown);

            $('#statusFilterDropdown').on('change', function() {
                const value = $(this).val();
                window.ordersTable.column(3).search(value).draw();
            });


            let paymentDropdown = `
                <select id="paymentFilterDropdown" class="form-select form-select-sm w-auto">
                    <option value="">All Payment Type</option>
                    <option value="Online">Online</option>
                    <option value="Onsite">Onsite</option>
                </select>
            `;
            $('div.paymentFilter').html(paymentDropdown);

            $('#paymentFilterDropdown').on('change', function() {
                const value = $(this).val();
                window.ordersTable.column(4).search(value).draw();
            });

            $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
            $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');
                   
            // Trigger KPI update every time the table redraws
            window.ordersTable.on('draw', function () {
                updateKPI();
                updateStatusCount();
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

        function updateStatusCount(){

            const table = window.ordersTable;
            const data = table.rows().data();

            // Count orders per status
            let statusCounts = {
                "Pending": 0,
                "Approved": 0,
                "Ready to Pick Up": 0,
                "Completed": 0,
                "Rejected": 0,
                "Cancelled": 0
            };

            for (let i = 0; i < data.length; i++) {
                let status = data[i].order_status;

                if (statusCounts[status] !== undefined) {
                    statusCounts[status]++;
                }
            }

            // Update KPI per status
            document.getElementById("totalPending").textContent = statusCounts["Pending"];
            document.getElementById("totalApproved").textContent = statusCounts["Approved"];
            document.getElementById("totalReady").textContent = statusCounts["Ready to Pick Up"];
            document.getElementById("totalClaimed").textContent = statusCounts["Completed"]; 
            document.getElementById("totalRejected").textContent = statusCounts["Rejected"];
            document.getElementById("totalCancelled").textContent = statusCounts["Cancelled"];

        }

        function updateKPI() {
            const table = window.ordersTable;
            const data = table.rows({ filter: 'applied' }).data();

            let totalOrders = data.length;
            let totalRevenue = 0;
            let totalItems = 0;
            let customers = new Set();

            for (let i = 0; i < data.length; i++) {
                let row = data[i];

                totalRevenue += parseFloat(row.total_amount);

                if (row.items) {
                    totalItems += parseInt(row.items);
                }

                customers.add(row.fullname);
            }

            const elOrders = document.getElementById("kpi_total_orders");
            const elRevenue = document.getElementById("kpi_total_revenue");
            const elItems = document.getElementById("kpi_total_items");
            const elCustomers = document.getElementById("kpi_total_customers");

            animateCount(elOrders, parseInt(elOrders.textContent.replace(/[^0-9]/g, "")), totalOrders);
            animateCount(elRevenue, parseInt(elRevenue.textContent.replace(/[^0-9]/g, "")), totalRevenue);
            animateCount(elItems, parseInt(elItems.textContent.replace(/[^0-9]/g, "")), totalItems);
            animateCount(elCustomers, parseInt(elCustomers.textContent.replace(/[^0-9]/g, "")), customers.size);

            setTimeout(() => {
                elRevenue.textContent = "₱" + totalRevenue.toLocaleString();
            }, 500);
        }


    </script>
    <!-- View Order --> 
    <script>
        $(document).on('click', '.viewOrder', function() {
            const orderID = $(this).data('id');

            $.get('modal/manageOrder.php', { id: orderID }, function(modalHtml) {
                $('#viewOrderModalContainer').html(modalHtml);

                const modalEl = document.getElementById('viewOrderModal');
                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                $(modalEl).on('hidden.bs.modal', function() {
                    $(this).remove();

                    $('.modal-backdrop').remove();

                    $('#actionModalContainer').empty();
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
