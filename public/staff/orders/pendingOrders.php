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

    <link rel="stylesheet" href="../../assets/css/staff/newstaff.css">

    <!-- DataTables css -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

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


    </style>

</head>

<body>

    <!-- Sidebar -->
    <?php include "../includes/sidebar.php" ?>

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
        <div class="content">
            <h2>Orders</h2>
            
            <div class="container-fluid px-1 py-2">
                <table id="pendingOrdersTable" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <!-- <th>ID</th> -->
                            <th>Order Reference</th>
                            <th>Name</th>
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

    <!-- </?php include 'modal/manageOrder.php' ?> -->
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
            window.ordersTable = $('#pendingOrdersTable').DataTable({
                ajax: {
                    url: '../../../api/admin/orders/fetchPendingOrders.php',
                    dataSrc: ''
                },
                columns: [
                    // {data: 'order_id'},
                    {data: 'order_reference'},
                    {data: 'fullname'},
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
                    <option value="Ready to Pickup">Ready to Pickup</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                    <option value="Rejected">Rejected</option>
                </select>
            `;
            $('div.statusFilter').html(dropdown);

            let paymentDropdown = `
                <select id="paymentFilterDropdown" class="form-select form-select-sm w-auto">
                    <option value="">All Payment Type</option>
                    <option value="Online">Online</option>
                    <option value="Onsite">Onsite</option>
                </select>
            `;
            $('div.paymentFilter').html(paymentDropdown);


            $('#statusFilterDropdown').on('change', function() {
                const value = $(this).val();
                window.ordersTable.column(2).search(value).draw();
            });

            $('#paymentFilterDropdown').on('change', function() {
                const value = $(this).val();
                window.ordersTable.column(3).search(value).draw();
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
                // Replace the container content
                $('#viewOrderModalContainer').html(modalHtml);

                // Show the modal
                const modalEl = document.getElementById('viewOrderModal');
                const bsModal = new bootstrap.Modal(modalEl);
                bsModal.show();

                // Remove modal on close to prevent duplicates
                $(modalEl).on('hidden.bs.modal', function() {
                    // Remove the modal from DOM
                    $(this).remove();

                    // Remove any leftover backdrop
                    $('.modal-backdrop').remove();

                    // Optionally remove modals inside action container
                    $('#actionModalContainer').empty();
                });
            }).fail(function() {
                alert('Failed to load modal.');
            });
        });
    </script>

  
</body>
</html>
