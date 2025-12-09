    <?php

        session_start();
        
        include "includes/session.php";

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
        <title>BSU Cart | Inventory Flow</title>
        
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
        </style>

    </head>

    <body>

        <!-- Sidebar -->
        <?php include "includes/newsidebar.php" ?>
        <?php include "includes/header.php" ?>
        

        <main class="main-content">
            <div class="page-header d-flex align-items-center">
                <h2 class="mb-0">Inventory Flow</h2>
                <?php
                    // echo "<pre>";
                    // print_r($_SESSION);
                    // echo "</pre>";
                ?>
            </div>

            <div class="content">
                <div class="container-fluid p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card shadow-sm p-3 text-center">
                                <h6 class="text-muted mb-1">Total Logs</h6>
                                <h3 id="totalLogs">0</h3>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-sm p-3 text-center">
                                <h6 class="text-muted mb-1">Total Stock Added</h6>
                                <h3 id="totalAdded" class="text-success fw-bold">0</h3>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-sm p-3 text-center">
                                <h6 class="text-muted mb-1">Total Stock Removed</h6>
                                <h3 id="totalRemoved" class="text-danger fw-bold">0</h3 >
                            </div>
                        </div>

                        <div class="col-md-3" id="cardProductsUpdated">
                            <div class="card shadow-sm p-3 text-center">
                                <h6 class="text-muted mb-1">Products Updated</h6>
                                <h3 id="productsUpdated">0</h3>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-sm p-3 text-center" id="cardCurrentStock">
                                <h6 class="text-muted mb-1">Current Stock</h6>
                                <h3 id="currentStock" class="fw-bold">0</h3>
                            </div>
                        </div>

                    </div>

                    <div class="card p-3 mb-3 shadow-sm">
                        <h5 class="mb-3">Filters</h5>

                        <div class="row g-3 align-items-end">

                            <!-- Product -->
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Product</label>
                                <select id="filterProduct" class="form-select">
                                    <option value="">All Products</option>
                                </select>
                            </div>

                            <!-- Variation -->
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Variation</label>
                                <select id="filterVariation" class="form-select" disabled>
                                    <option value="">All Variations</option>
                                </select>
                            </div>

                            <!-- From Date -->
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">From</label>
                                <input type="date" id="dateFrom" class="form-control">
                            </div>

                            <!-- To Date -->
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">To</label>
                                <input type="date" id="dateTo" class="form-control">
                            </div>

                            <!-- Reset Button -->
                            <div class="col-md-2 text-end">
                                <button id="resetFilters" class="btn btn-outline-secondary w-100">
                                    Reset
                                </button>
                            </div>

                        </div>
                    </div>

                    <table id="inventoryReport" class="table table-striped table-bordered align-middle" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>Product Name</th>
                                <th>Variation</th>
                                <th>Remarks</th>
                                <th>Stock Change</th>
                                <th>New Stock</th>
                                <th>Date</th>
                                <th>Action by</th>
                                <!-- <th>Action</th>  -->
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
            let inventoryData = [];
            let table;

            $(document).ready(function() {

                table = $('#inventoryReport').DataTable({
                    ajax: {
                        url: '/bsucart/api/admin/logs/fetchInventoryFlow.php',
                        dataSrc: function (json){
                            inventoryData = json;
                            return json;
                        }
                    },
                    order: [[5, 'asc']],
                    columns: [
                        {data: 'product_name', orderable: false},
                        {data: 'variation_name', orderable: false},
                        {data: 'remarks', orderable: false},
                        {data: 'stock_change', orderable: false},
                        {data: 'new_stock', orderable: false},
                        {data: 'created_at', orderable: false},
                        {data: 'action_by', orderable: false}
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
                    lengthMenu: [[25, 50, 100], [25, 50, "All"]],
                    columnDefs: [
                        { className: "text-center", targets: [0, 1, 2, 3, 4, 5, 6] }
                    ],
                    buttons: [
                        { extend: 'excel', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm me-2' },
                        { extend: 'pdf', text: '<i class="bi bi-filetype-pdf"></i> PDF', className: 'btn btn-danger btn-sm me-2' },
                        { extend: 'csv', text: '<i class="bi bi-filetype-csv"></i> CSV', className: 'btn btn-secondary btn-sm me-2' },
                        {
                            extend: 'print',
                            text: '<i class="bi bi-printer"></i> Print',
                            className: 'btn btn-primary btn-sm me-2',
                            exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] },
                            customize: function (win) {
                                $(win.document.body).prepend(`
                                    <div style="text-align:center; margin-bottom:25px;">
                                        <img src="/bsucart/public/assets/images/rgo-logo.jpg" width="80" style="margin-bottom:10px;">
                                        <h2 style="margin:0; font-size:16px; font-weight:bold;">BatStateU Cart</h2>
                                        <p style="margin:0; font-size:12px;">Inventory Activity Report</p>
                                        <p style="margin-top:5px; font-size:12px;"><strong>Generated at:</strong> ${new Date().toLocaleString()}</p>
                                    </div>
                                    <hr style="margin:20px 0;">

                                    <div style="display:flex; justify-content:space-between; margin-bottom:25px; gap:10px;">

                                        <div style="flex:1; background:#f8f9fa; padding:12px; border:1px solid #ddd; border-radius:8px;">
                                            <h4 style="margin:0; font-size:12px;">Total Logs</h4>
                                            <p id="pTotalLogs" style="margin:5px 0; font-size:20px; font-weight:bold;"></p>
                                        </div>

                                        <div style="flex:1; background:#f8f9fa; padding:12px; border:1px solid #ddd; border-radius:8px;">
                                            <h4 style="margin:0; font-size:12px;">Stock Added</h4>
                                            <p id="pTotalAdded" style="margin:5px 0; font-size:20px; font-weight:bold;"></p>
                                        </div>

                                        <div style="flex:1; background:#f8f9fa; padding:12px; border:1px solid #ddd; border-radius:8px;">
                                            <h4 style="margin:0; font-size:12px;">Stock Removed</h4>
                                            <p id="pTotalRemoved" style="margin:5px 0; font-size:20px; font-weight:bold;"></p>
                                        </div>

                                        <div style="flex:1; background:#f8f9fa; padding:12px; border:1px solid #ddd; border-radius:8px;">
                                            <h4 style="margin:0; font-size:12px;">Products Updated</h4>
                                            <p id="pProductsUpdated" style="margin:5px 0; font-size:20px; font-weight:bold;"></p>
                                        </div>

                                    </div>
                                `);

                                        // --- SIGNATURE BLOCK ---
                                $(win.document.body).append(`
                                    <div style="margin-top:60px; width:100%;">

                                        <table style="width:100%; border:0; margin-top:40px; font-size:14px;">
                                            <tr >
                                                <td style="text-align:center;">

                                                    <u style="font-size:15px; font-weight:bold;">
                                                        <?= htmlspecialchars($_SESSION['user_fullname']) ?>
                                                    </u>

                                                    <div style="font-size:12px; margin-top:4px; color:#444;">
                                                        Prepared By
                                                    </div>

                                                </td>
                                            </tr>
                                        </table>

                                    </div>
                                `);



                                $(win.document.body).find('#pTotalLogs').text($("#totalLogs").text());
                                $(win.document.body).find('#pTotalAdded').text($("#totalAdded").text());
                                $(win.document.body).find('#pTotalRemoved').text($("#totalRemoved").text());
                                $(win.document.body).find('#pProductsUpdated').text($("#productsUpdated").text());
                                $(win.document.body).find('#pCurrentStock').text($("#currentStock").text());
                                
                                $(win.document.body).find('table')
                                    .css('font-size', '11px')
                                    .css('border-collapse', 'collapse')
                                    .css('width', '100%');

                                $(win.document.body).find('table th, table td')
                                    .css('padding', '8px')
                                    .css('border', '1px solid #ccc')
                                    .css('text-align', 'center');
                            }
                        }
                    ],

                    initComplete: function(settings, json) {
                        inventoryData = json;

                        updateAnalytics(json);

                        let productSet = new Set();
                        json.forEach(row => productSet.add(row.product_name));

                        productSet.forEach(p => {
                            $("#filterProduct").append(`<option value="${p}">${p}</option>`);
                        });
                    }
                });

                // STYLE SEARCH BOX
                $('div.dataTables_filter label').addClass('mb-0 d-flex align-items-center');
                $('div.dataTables_filter input').addClass('form-control form-control-sm ms-2').attr('placeholder', 'Search...');

                // ========== FILTERS ==========

                // Product selected
                $("#filterProduct").on("change", function () {
                    let product = this.value;

                    // Filter table by product
                    table.column(0).search(product).draw();

                    // Reset variation
                    $("#filterVariation")
                        .prop("disabled", true)
                        .html('<option value="">Select product first</option>');

                    if (product !== "") {
                        $("#filterVariation").prop("disabled", false)
                            .html('<option value="">All Variations</option>');

                        // Load variations only from selected product
                        let variationSet = new Set();

                        inventoryData.forEach(row => {
                            if (row.product_name === product) {
                                variationSet.add(row.variation_name);
                            }
                        });

                        variationSet.forEach(v => {
                            $("#filterVariation").append(`<option value="${v}">${v}</option>`);
                        });
                    }

                    table.column(1).search("").draw();

                    updateAnalytics(getVisibleRows());
                });

                // Variation selected
                $("#filterVariation").on("change", function () {
                    table.column(1).search(this.value).draw();
                    updateAnalytics(getVisibleRows());
                });

                // Search
                    table.on('search.dt draw.dt', function () {
                        updateAnalytics(getVisibleRows());
                    });



                $("#dateFrom, #dateTo").on("change", function () {
                    table.draw();
                    updateAnalytics(getVisibleRows());
                });

                $("#resetFilters").on("click", function () {
                    // Reset filter fields
                    $("#filterProduct").val("");
                    $("#filterVariation").html('<option value="">All Variations</option>').prop("disabled", true);

                    $("#dateFrom").val("");
                    $("#dateTo").val("");

                    // Reset DataTables search
                    table.column(0).search("");
                    table.column(1).search("");

                    // Redraw table
                    table.search("").draw();

                    updateAnalytics(getVisibleRows());
                });


            });

            $.fn.dataTable.ext.search.push(function(settings, data) {
                let date = data[5];
                let from = $('#dateFrom').val();
                let to = $('#dateTo').val();

                if (!from && !to) return true;

                let rowDate = new Date(date);
                let fromDate = from ? new Date(from) : null;
                let toDate = to ? new Date(to) : null;

                if (fromDate) {
                    fromDate.setHours(0, 0, 0, 0);
                    if (rowDate < fromDate) return false;
                }

                if (toDate) {
                    toDate.setHours(23, 59, 59, 999);
                    if (rowDate > toDate) return false;
                }

                return true;
            });

            function hasActiveFilters() {
                return (
                    $("#filterProduct").val() !== "" ||
                    $("#filterVariation").val() !== ""
                );
            }


            function getVisibleRows() {
                return table.rows({ filter: 'applied' }).data().toArray();
            }


            function updateAnalytics(data) {
                $("#totalLogs").text(data.length);

                let added = 0;
                let removed = 0;
                let uniqueProducts = new Set();
                let latestStock = {}; // { "Product - Variation" : new_stock }

                data.forEach(row => {
                    const key = row.product_name + " - " + row.variation_name;
                    latestStock[key] = row.new_stock; // always overwritten = most recent

                    const change = parseInt(row.stock_change);
                    if (change > 0) added += change;
                    if (change < 0) removed += Math.abs(change);

                    uniqueProducts.add(row.product_name);
                });

                $("#totalAdded").text(added);
                $("#totalRemoved").text(removed);
                $("#productsUpdated").text(uniqueProducts.size);

                // Compute TOTAL CURRENT STOCK across all variations
                let totalCurrent = 0;
                Object.values(latestStock).forEach(v => totalCurrent += parseInt(v));

                $("#currentStock").text(totalCurrent);

                if (hasActiveFilters()) {
                    $("#cardProductsUpdated").hide();
                    $("#cardCurrentStock").show();
                } else {
                    $("#cardProductsUpdated").show();
                    $("#cardCurrentStock").hide();
                }

            }

        </script>


    </body>
    </html>


