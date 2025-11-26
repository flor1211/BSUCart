<?php

    session_start();
    
    include "includes/session.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Transactions</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="/bsucart/public/assets/css/admin/adminsidebar.css">

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

    <style>
        .main-content {
            margin-top: 70px;
            padding: 2rem;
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
        <div class="content">
            <h2>Transactions</h2>
            <!-- KPI -->
            <div class="container-fluid py-3">
                <div class="row g-3 mb-4">

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-cart3 fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Orders</h5>
                                    <h3 class="fw-bold" id="kpi_total_orders">0</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>12% since last week</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-currency-dollar fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Revenue</h5>
                                    <h3 class="fw-bold" id="kpi_total_revenue">0</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>8% since last week</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-people fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Items</h5>
                                    <h3 class="fw-bold" id="kpi_total_items">0</h3>
                                    <small class="text-danger"><i class="bi bi-arrow-down me-1"></i>3% since last week</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-speedometer2 fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Customers</h5>
                                    <h3 class="fw-bold" id="kpi_total_customers">0</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>18% since last week</small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <h4>Online Transaction</h4>
            <div class="container-fluid px-1 py-2">
                <table id="OnlinePaymentTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <!-- <th>ID</th> -->
                            <th>Order Reference</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Fee</th>
                            <th>Net</th>
                            <th>Paid At</th>
                            <th>Actions</th> 
                        </tr>
                    </thead>
                </table>
            </div>

            <br>
            <h4>Onsite Transaction</h4>
            <div class="container-fluid px-1 py-2">
                <table id="OnsitePaymentTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <!-- <th>ID</th> -->
                            <th>Order Reference</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Paid At</th>
                            <th>Actions</th> 
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </main>
    
    <label for="sidebar-toggle" class="overlay"></label>

    <div id="viewModalContainer"></div>
    <div id="actionModalContainer"></div>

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

    <?php include __DIR__ . '/../../config/alerts.php'; ?>

    <!-- Online Transactions -->
    <script>
        $(document).ready(function() {
            window.OnlinePaymentTable = $('#OnlinePaymentTable').DataTable({
                responsive: true,
                ajax: {
                    url: '/bsucart/api/admin/fetchAdminOnlineTransactions.php',
                    dataSrc: 'data'
                },
                order: [6, 'desc'],
                columns: [
                    // {data: 'order_id'},
                    {data: 'order_reference', orderable: false, responsivePriority: 1},
                    {data: 'transaction_id', orderable: false, responsivePriority: 5,
                        render: function (data) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: 'status', responsivePriority: 3,
                        render: function(data, type, row) {
                            let badgeClass = '';
                            switch (data) {
                                case 'Refunded':
                                    badgeClass = 'bg-primary text-white';
                                    break;
                                case 'Pending':
                                    badgeClass = 'bg-warning text-dark';
                                    break;
                                case 'Success':
                                    badgeClass = 'bg-success text-white';
                                    break;
                                case 'Failed':
                                    badgeClass = 'bg-danger text-white';
                                    break;
                                default:
                                    badgeClass = 'bg-secondary';
                            }
                            return `<span class="badge rounded-pill ${badgeClass}">${data}</span>`;
                        }
                    },
                    {
                        data: 'amount', responsivePriority: 4,
                        render: function (data) {
                            const value = parseFloat(data) || 0;
                            return `₱${value.toFixed(2)}`;
                        }

                    },
                    {
                        data: 'fee', responsivePriority: 6,
                        render: function (data) {
                            const value = parseFloat(data) || 0;
                            return `₱${value.toFixed(2)}`;
                        }

                    },
                    {
                        data: 'net_amount', responsivePriority: 7,
                        render: function (data) {
                            const value = parseFloat(data) || 0;
                            return `₱${value.toFixed(2)}`;
                        }

                    },
                    {data: 'paid_at', responsivePriority: 8,
                        render: function (data) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        responsivePriority: 2,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-warning me-1 viewTransaction" data-id="${row.order_reference}">
                                    <i class="bi bi-eye"></i> View More
                                </button>
                            `;
                        }
                    }
                ],
                
                dom: `
                    <'row mb-3 align-items-center'
                        <'col-md-6 d-flex align-items-center gap-2'f<'onlinestatusFilter'>>
                        <'col-md-6 text-end'B>
                    >
                    <'row'<'col-sm-12'tr>>
                    <'row mt-3'
                        <'col-sm-4 mt-2'l>
                        <'col-sm-4 text-center'i>
                        <'col-sm-4 mt-0 text-end'p>
                    >
                `,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, "All"]],
                buttons: [
                    { extend: 'excel', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm me-2' },
                    { extend: 'pdf', text: '<i class="bi bi-filetype-pdf"></i> PDF', className: 'btn btn-danger btn-sm me-2' },
                    { extend: 'csv', text: '<i class="bi bi-filetype-csv"></i> CSV', className: 'btn btn-secondary btn-sm me-2' },
                    { extend: 'print', text: '<i class="bi bi-printer"></i> Print', className: 'btn btn-primary btn-sm me-2' },
                    { extend: 'copy', text: '<i class="bi bi-clipboard"></i> Copy', className: 'btn btn-dark btn-sm' }
                ]
            });


            let dropdown = `
                <select id="onlinestatusFilterDropdown" class="form-select form-select-sm w-auto">
                    <option value="">All Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Success">Success</option>
                    <option value="Failed">Failed</option>
                    <option value="Refunded">Refunded</option>
                </select>
            `;
            $('div.onlinestatusFilter').html(dropdown);

            $('#onlinestatusFilterDropdown').on('change', function() {
                const value = $(this).val();
                window.OnlinePaymentTable.column(2).search(value).draw();
            });


            $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
            $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');

            // Trigger KPI update every time the table redraws
            // window.paymentsTable.on('draw', function () {
            //     updateKPI();
            //     updateStatusCount();
            // });
        });
    </script>

    <!-- Onsite Transactions -->
    <script>
        $(document).ready(function() {
            window.OnsitePaymentTable = $('#OnsitePaymentTable').DataTable({
                responsive: true,
                ajax: {
                    url: '/bsucart/api/admin/fetchAdminOnsiteTransactions.php',
                    dataSrc: 'data',
                    
                    
                },
                order: [4, 'desc'],
                columns: [
                    // {data: 'order_id'},
                    {data: 'order_reference', orderable: false, responsivePriority: 1},
                    {
                        data: 'status',
                        responsivePriority: 2,
                        render: function(data, type, row) {
                            let badgeClass = '';
                            switch (data) {
                                case 'Pending':
                                    badgeClass = 'bg-warning text-dark';
                                    break;
                                case 'Success':
                                    badgeClass = 'bg-success text-white';
                                    break;
                                case 'Failed':
                                    badgeClass = 'bg-danger text-white';
                                    break;
                                default:
                                    badgeClass = 'bg-secondary';
                            }
                            return `<span class="badge rounded-pill ${badgeClass}">${data}</span>`;
                        }
                    },
                    {
                        data: 'amount',
                        responsivePriority: 4,
                        render: function (data) {
                            const value = parseFloat(data) || 0;
                            return `₱${value.toFixed(2)}`;
                        }

                    },
                    {data: 'paid_at', responsivePriority: 5,
                        render: function (data) {
                            return data ? data : "-";
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        responsivePriority: 3,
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
                        <'col-md-6 d-flex align-items-center gap-2'f<'onsitestatusFilter'>>
                        <'col-md-6 text-end'B>
                    >
                    <'row'<'col-sm-12'tr>>
                    <'row mt-3'
                        <'col-sm-4 mt-2'l>
                        <'col-sm-4 text-center'i>
                        <'col-sm-4 mt-0 text-end'p>
                    >
                `,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, "All"]],
                buttons: [
                    { extend: 'excel', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm me-2' },
                    { extend: 'pdf', text: '<i class="bi bi-filetype-pdf"></i> PDF', className: 'btn btn-danger btn-sm me-2' },
                    { extend: 'csv', text: '<i class="bi bi-filetype-csv"></i> CSV', className: 'btn btn-secondary btn-sm me-2' },
                    { extend: 'print', text: '<i class="bi bi-printer"></i> Print', className: 'btn btn-primary btn-sm me-2' },
                    { extend: 'copy', text: '<i class="bi bi-clipboard"></i> Copy', className: 'btn btn-dark btn-sm' }
                ]
            });


            let dropdown = `
                <select id="onsitestatusFilterDropdown" class="form-select form-select-sm w-auto">
                    <option value="">All Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Success">Success</option>
                    <option value="Failed">Failed</option>
                </select>
            `;
            $('div.onsitestatusFilter').html(dropdown);

            $('#onsitestatusFilterDropdown').on('change', function() {
                const value = $(this).val();
                window.OnsitePaymentTable.column(1).search(value).draw();
            });


            $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
            $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');

            // Trigger KPI update every time the table redraws
            // window.paymentsTable.on('draw', function () {
            //     updateKPI();
            //     updateStatusCount();
            // });
        });
    </script>

    <!-- KPI -->

    <!-- View Transaction Modal -->

    <script>
        $(document).on('click', '.viewTransaction', function() {
            const orderRef = $(this).data('id');

            $.get('/bsucart/public/admin/modal/viewTransactions.php', { order_reference: orderRef }, function(modalHtml) {
                $('#viewModalContainer').html(modalHtml);

                const modalEl = document.getElementById('viewTransactionModal');
                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                $(modalEl).on('hidden.bs.modal', function() {
                    $(this).remove();

                    $('.modal-backdrop').remove();

                    $('#actionModalContainer').empty();
                });
            }).fail(function() {
                alert('Failed to load modal.');
            });
        });
    </script>
        
</body>
</html>
