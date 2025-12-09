<?php
    session_start();

    include "../includes/session.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Pending Orders</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="/bsucart/public/assets/css/admin/adminsidebar.css">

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


    </style>

</head>

<body>

    <!-- Sidebar -->
    <?php include "../includes/newsidebar.php" ?>
    <?php include "../includes/header.php" ?>



    <main class="main-content">
        <div class="content">
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/bsucart/public/admin/orders.php">All Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pending Orders</li>
                </ol>
            </nav>
            <h2>Pending Orders</h2>
            <!-- KPI -->
            <div class="container-fluid py-3">
                <div class="row g-3">

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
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

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-currency-dollar fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Cost</h5>
                                    <h3 class="fw-bold" id="kpi_total_cost">0</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-box-seam fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Items</h5>
                                    <h3 class="fw-bold" id="kpi_total_items">0</h3>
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
                                    <h5 class="card-title mb-1">Total Customers</h5>
                                    <h3 class="fw-bold" id="kpi_total_customers">0</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <div class="container-fluid px-1 py-2">
                <table id="pendingOrdersTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <!-- <th>ID</th> -->
                            <th>Order Reference</th>
                            <th>Name</th>
                            <!-- <th>Status</th> -->
                            <th>Payment Type</th>
                            <th>Amount</th>
                            <th>Items</th>
                            <th>Order Date</th>
                            <th>Actions</th> 
                        </tr>
                    </thead>
                </table>
            </div>

        </div>
    </main>
    
    <label for="sidebar-toggle" class="overlay"></label>

    <!-- </?php include 'modal/manageOrder.php' ?> -->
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

    <!-- File generators -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    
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


    <script>

        $(document).ready(function() {
            window.ordersTable = $('#pendingOrdersTable').DataTable({
                ajax: {
                    url: '/bsucart/api/admin/order/fetchPendingOrders.php',
                    dataSrc: ''
                },
                order: [5, 'desc'],
                columns: [
                    // {data: 'order_id'},
                    {data: 'order_reference', orderable: false},
                    {data: 'fullname', orderable: false},
                    // {
                    //     data: 'order_status',
                    //     render: function(data, type, row) {
                    //         return `<span class="badge rounded-pill bg-warning text-dark">${data}</span>`;
                    //     }
                    // },
                    {
                        data: 'mop',
                        render: function(data, type, row) {
                            const formatted = data.charAt(0).toUpperCase() + data.slice(1).toLowerCase();
                            let badgeClass = '';
                            switch (formatted) {
                                case 'Onsite':
                                    badgeClass = 'bg-success';
                                    break;
                                case 'Online':
                                    badgeClass = 'bg-primary';
                                    break;
                                default:
                                    badgeClass = 'bg-secondary';
                            }
                            return `<span class="badge rounded-pill ${badgeClass}">${formatted}</span>`;
                        }
                    },
                    {data: 'total_amount'},
                    {data: 'items'},
                    {data: 'created_at'},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-warning me-1 acceptOrder" data-id="${row.order_reference}">
                                    <i class="bi bi-check-lg"></i> Accept
                                </button>
                                <button class="btn btn-sm btn-danger me-1 rejectOrder" data-id="${row.order_reference}">
                                    <i class="bi bi-x-lg"></i> Reject
                                </button>
                            `;
                        }
                    }
                ],
                dom: `
                    <'row mb-3 align-items-center'
                        <'col-md-6 d-flex align-items-center gap-2'f<'paymentFilter'>>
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
                window.ordersTable.column(2).search(value).draw();
            });

            $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
            $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');

        // loadKpiStats();
            window.ordersTable.on('draw', function () {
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
            const table = window.ordersTable;
            const data = table.rows({ filter: 'applied' }).data();

            let totalOrders = data.length;
            let totalCost = 0;
            let totalItems = 0;
            let customers = new Set();

            for (let i = 0; i < data.length; i++) {
                let row = data[i];

                totalCost += parseFloat(row.total_amount);

                if (row.items) {
                    totalItems += parseInt(row.items);
                }

                customers.add(row.fullname);
            }

            const elOrders = document.getElementById("kpi_total_orders");
            const elCost = document.getElementById("kpi_total_cost");
            const elItems = document.getElementById("kpi_total_items");
            const elCustomers = document.getElementById("kpi_total_customers");

            animateCount(elOrders, parseInt(elOrders.textContent.replace(/[^0-9]/g, "")), totalOrders);
            animateCount(elCost, parseInt(elCost.textContent.replace(/[^0-9]/g, "")), totalCost);
            animateCount(elItems, parseInt(elItems.textContent.replace(/[^0-9]/g, "")), totalItems);
            animateCount(elCustomers, parseInt(elCustomers.textContent.replace(/[^0-9]/g, "")), customers.size);

            setTimeout(() => {
                elCost.textContent = "₱" + totalCost.toLocaleString();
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
                    text: "An error occured. Try again later!",
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });
    </script>

  
</body>
</html>

<script>
    /* ============================
    Accept Order
    ============================ */
    $(document).off('click', '.acceptOrder').on('click', '.acceptOrder', function() {
        const $btn = $(this);
        const orderReference = $(this).data('id');

        if (!orderReference) {
            notyf.error('Invalid order reference.');
            return;
        }

        $btn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
        `);

        console.log(orderReference);

        $.ajax({
            url: '/bsucart/api/admin/order/acceptOrder.php',
            type: 'POST',
            data: { order_reference: orderReference },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    notyf.success('Order accepted successfully.');

                    if (window.ordersTable) {
                        window.ordersTable.ajax.reload(null, false);
                    }

                updateKPI();

                } else {
                    notyf.error(response.message || 'Failed to accept the order.');
                }
            },
            error: function(xhr, status, error) {
                console.error(error);
                     Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "An error occured. Try again!",
                        timer: 2000,
                        showConfirmButton: false
                    });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Accept');
            }
        });
    });


    /* ============================
    Reject Order
    ============================ */
    $(document).off('click', '.rejectOrder').on('click', '.rejectOrder', function() {
        const orderRef = $(this).data('id');
        const rowData = window.ordersTable.row($(this).parents('tr')).data();
        const totalAmount = rowData?.total_amount || 0;

        $('#actionModalContainer').load('/bsucart/public/admin/modal/rejectOrder.php', {
            order_reference: orderRef,
            total_amount: totalAmount
        }, function() {
            const modalEl = document.getElementById('rejectOrderModal');
            if (!modalEl) return;

            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();

            modalEl.addEventListener('hidden.bs.modal', function() {
                modalEl.remove();
                updateKPI();
            }, { once: true });
        });
    });
</script>
