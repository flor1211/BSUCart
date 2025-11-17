<?php
    session_start();

    // include 'includes/auth.php';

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
    </style>

</head>

<body>


    <!-- Sidebar -->
    <?php include "includes/newsidebar.php" ?>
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
            <h1 class="mb-0">Orders</h1>

            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button>
                <div class="vr mx-2"></div>
                <!-- <button class="btn btn-danger btn-sm " data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="bi bi-plus-lg"></i><span> Add Product</span>
                </button> -->
            </div>
        </div>

        <div class="content">
            <div class="container-fluid p-4">
                <table id="ordersTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <!-- <th>Image</th> -->
                            <th>Name</th>
                            <th>Order Reference</th>
                            <th>Status</th>
                            <th>Payment Type</th>
                            <th>Amount</th>
                            <th>Order Date</th>
                            <th>Actions</th> 
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </main>

    <label for="sidebar-toggle" class="overlay"></label>

    <!-- Modals -->
    <div id="viewOrderModalContainer"></div>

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

        $(document).ready(function() {
            window.ordersTable = $('#ordersTable').DataTable({
                ajax: {
                    url: '../../api/admin/fetchAdminOrders.php',
                    dataSrc: ''
                },
                order: [6, 'desc'],
                columns: [
                    {data: 'order_id', orderable: false},
                    {data: 'fullname', orderable: false},
                    {data: 'order_reference'},
                    {
                        data: 'order_status',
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
                        data: 'type',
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
                    {data: 'created_at'},
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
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
        });

        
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
                alert('Failed to load modal.');
            });
        });
    </script>

</body>
</html>
