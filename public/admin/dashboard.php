<?php

    session_start();
    
    include "includes/session.php";
    require_once __DIR__ . '/../../controllers/KPIController.php';

    $kpiController = new KPIController();

    $kpi = $kpiController->getAdminKPI();
    $totalKPI = $kpi['data'] ?? [];

    $total_orders = $totalKPI['total_orders'] ?? 0;
    $total_sales = $totalKPI['total_sales'] ?? 0;
    $total_customers = $totalKPI['total_customers'] ?? 0;
    $total_quantity = $totalKPI['total_quantity'] ?? 0;

    //
    $monthlySalesKPI = $kpiController->getMonthlySalesKPI();
 
    $labels = [];
    $data = [];

    $salebymonth = $monthlySalesKPI; 

    if($salebymonth['success'] == 1) {
        foreach($salebymonth['data'] as $row) {

            $monthName = date("F", mktime(0, 0, 0, $row['month'], 1));

            $labels[] = $monthName;
            $data[] = (float)$row['amount'];
        }
    }

    //
    $topselling = $kpiController->getTopSellingProductsKPI();
    $topProducts = $topselling['data'] ?? [];
    
    //
    $salesbycategory = $kpiController->getSalesByCategoryKPI();
    $categorySales = $salesbycategory['data'] ?? [];

    $categoryLabels = [];
    $categoryValues = [];

    foreach ($categorySales as $row) {
        $categoryLabels[] = $row['category_name'];
        $categoryValues[] = (float) $row['amount'];
    }

    //
    $lowstock = $kpiController->getLowStockProducts();
    $lowStockProducts = $lowstock['data'] ?? [];

    //
    $monthlyProductSales = $kpiController->getMonthlyProductSalesKPI();
    $productSalesData = $monthlyProductSales['data'] ?? [];

    $months = [];
    $products = [];
    $salesMap = [];

    foreach ($productSalesData as $row) {
        $monthName = date("F", mktime(0,0,0,$row['month'],1));
        $months[$monthName] = true;
        $products[$row['product_name']] = true;
        $salesMap[$row['product_name']][$monthName] = (int)$row['amount'];
    }

    $months = array_keys($months);
    $products = array_keys($products);

    $datasets = [];

    $colors = [
        '#ff4d4d','#e60000','#cc0000','#b30000',
        '#990000','#800000','#660000'
    ];

    $i = 0;
    foreach($products as $product) {
        $monthlyValues = [];
        foreach($months as $month) {
            $monthlyValues[] = $salesMap[$product][$month] ?? 0;
        }

        $datasets[] = [
            'label' => $product,
            'data' => $monthlyValues,
            'backgroundColor' => $colors[$i % count($colors)]
        ];
        $i++;
    }

    //
    $paymentmode = $kpiController->getPaymentModeKPI();
    $paymentModeData = $paymentmode['data'] ?? [];

    $mopLabels = [];
    $orderCounts = [];
    $orderAmounts = [];

    foreach ($paymentModeData as $row) {
        $mopLabels[] = ucfirst($row['mop']);
        $orderCounts[] = (int)$row['orders'];
        $orderAmounts[] = (float)$row['amount'];
    }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Administrator</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/admin/adminsidebar.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    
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

        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .border-start-thick {
            border-left-width: 5px !important;
        }

        canvas {
            max-height: 300px;
        }
    </style>
</head>

<body>

    <!-- Sidebar Header -->
    <?php include "includes/newsidebar.php" ?>
    <?php include "includes/header.php" ?>
    
    <main class="main-content">
            <?php 
                // echo "<pre>";
                // print_r($totalKPI);
                // echo "</pre>";
            ?>
            <div class="page-header d-flex align-items-center">
                <h2 class="mb-1">Dashboard</h2>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <span id="last-updated">Last updated: </span>
                </div>
            </div>

            <script>
                const now = new Date();
                const options = { 
                    weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                    hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true 
                };
                const dateString = now.toLocaleString('en-US', options);

                document.getElementById('last-updated').textContent = 'Last updated: ' + dateString;
            </script>


        <div class="content px-2 py-0">
            <!-- KPI -->
            <div class="container-fluid py-4">
                <div class="row g-3 mb-2">

                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                        <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-currency-dollar fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Orders</h5>
                                    <h3 class="fw-bold" id="kpi_total_orders"><?= $total_orders ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-3">
                        <div class="card shadow border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-cart3 fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Sales</h5>
                                    <h3 class="fw-bold" id="kpi_total_sales">₱<?= $total_sales ?></h3>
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
                                    <h5 class="card-title mb-1">Total Items</h5>
                                    <h3 class="fw-bold" id="kpi_total_items"><?= $total_quantity ?></h3>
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
                                    <h5 class="card-title mb-1">Total Customers</h5>
                                    <h3 class="fw-bold" id="kpi_total_customers"><?= $total_customers ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="card shadow  border-0 p-3">
                        <h5 class="fw-semibold mb-3">Monthly Product Sales Trend</h5>
                        <canvas id="stackedProductChart"></canvas>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow border-0 p-4 h-100">
                        <h5 class="fw-semibold mb-3">Monthly Sales Trend</h5>
                        <canvas id="monthlySalesChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">

                <div class="col-lg-6">
                    <div class="card shadow  border-0 p-4 h-100">
                        <h5 class="fw-semibold mb-3">Sales by Category</h5>
                        <canvas id="salesByCategoryChart"></canvas>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow  border-0 p-4 h-100">
                        <h5 class="fw-semibold mb-3">Payment Mode Usage</h5>
                        <canvas id="paymentPieChart"></canvas>
                    </div>
                </div>

                <!-- <div class="col-lg-4">
                    <div class="card shadow  border-0 p-4 h-100">
                        <h5 class="fw-semibold mb-3">Payment Mode Usage</h5>
                        <canvas id="paymentPieChart"></canvas>
                    </div>
                </div> -->

            </div>

            <div class="row g-4">

                <!-- TOP SELLING -->
                <div class="col-lg-6">
                    <div class="card shadow border-0 p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-success mb-0">
                                <i class="bi bi-bag-check"></i> <strong>Top Selling Products</strong>
                            </h5>

                            <!-- <a href="/bsucart/public/admin/productVariations.php" class="btn btn-outline-success btn-sm me-2">
                                View All
                            </a> -->
                        </div>

                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Sold</th>
                                <th class="text-center">Remaining</th>
                                <th class="text-center">Revenue</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach($topProducts as $index => $product): ?>
                                <tr>
                                    <td>
                                        <strong><?= $product['product_name'] ?></strong><br>
                                        <small class="text-muted"><?= $product['variation_name'] ?></small>
                                    </td>
                                    <td class="text-center"><?= $product['count'] ?></td>
                                    <td class="text-center"><?= $product['remaining'] ?></td>
                                    <td class="fw-semibold text-center text-success">₱ <?= number_format($product['amount'],2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- LOW STOCK -->
                <div class="col-lg-6">
                    <div class="card shadow border-0 p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-danger mb-0">
                                <i class="bi bi-exclamation-triangle-fill"></i> Inventory Alerts
                            </h5>

                            <a href="/bsucart/public/admin/productVariations.php" class="btn btn-outline-danger btn-sm me-2">
                                View All
                            </a>
                        </div>

                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Variation</th>
                                <th>Stock</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach($lowStockProducts as $item): ?>
                                <tr class="<?= $item['variation_stock'] == 0 ? 'table-danger' : 'table-warning' ?>">
                                    <td><?= $item['product_name'] ?></td>
                                    <td><?= $item['variation_name'] ?></td>
                                    <td class="fw-bold"><?= $item['variation_stock'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>



        </div>

    </main>

    <label for="sidebar-toggle" class="overlay"></label>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="/bsucart/public/assets/js/admin.js"></script>


    <!-- Monthly Sales -->
    <script>
        const labels = <?php echo json_encode($labels); ?>;
        const dataValues = <?php echo json_encode($data); ?>;

        const ctx = document.getElementById('monthlySalesChart').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Monthly Sales (₱)',
                    data: dataValues,
                    fill: true,
                    tension: 0.4,
                    borderColor: 'rgba(235, 54, 54, 1)',
                    backgroundColor: 'rgba(235, 54, 54, 0.2)',
                    pointBackgroundColor: 'rgba(235, 54, 54, 1)',
                    pointRadius: 5,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '₱ ' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱ ' + value;
                            }
                        }
                    }
                }
            }
        });
    </script>

    <!-- Sales by Category -->
    <script>
        const categoryLabels = <?= json_encode($categoryLabels); ?>;
        const categoryValues = <?= json_encode($categoryValues); ?>;

        const total = categoryValues.reduce((a, b) => a + b, 0);

        const ctxCategory = document.getElementById('salesByCategoryChart').getContext('2d');

        new Chart(ctxCategory, {
            type: 'pie',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: [
                        '#990000',
                        '#cc0000',
                        '#ff3333', 
                        '#ff6666',
                        '#ff9999',
                        '#ffcccc',
                    ],
                    borderWidth: 1
                }]
            },
            plugins: [ChartDataLabels],
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let value = context.parsed;
                                let percent = ((value / total) * 100).toFixed(1);
                                return `${context.label}: ₱ ${value.toLocaleString()} (${percent}%)`;
                            }
                        }
                    },
                    datalabels: {
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: 14
                        },
                        formatter: (value) => {
                            let percentage = ((value / total) * 100).toFixed(1);
                            return percentage + '%';
                        }
                    }
                }
            }
        });
    </script>

    <!-- Product Sales Monthly -->
    <script>
        const stackedCtx = document.getElementById('stackedProductChart').getContext('2d');

        new Chart(stackedCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($months); ?>,
                datasets: <?= json_encode($datasets); ?>
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value;
                            }
                        }
                    }
                }
            }
        });
    </script>

    <!-- Payment Mode Comparison --> 
    <script>
        const mopLabels = <?= json_encode($mopLabels); ?>;
        const orderCounts = <?= json_encode($orderCounts); ?>;
        const mopAmounts = <?= json_encode($orderAmounts); ?>;

        const totalOrders = orderCounts.reduce((a, b) => a + b, 0);

        const ctxMop = document.getElementById('paymentPieChart').getContext('2d');

        new Chart(ctxMop, {
            type: 'pie',
            data: {
                labels: mopLabels,
                datasets: [{
                    data: orderCounts,
                    backgroundColor: [
                        '#b71c1c',
                        '#ef5350'
                    ],
                    borderWidth: 1
                }]
            },
            plugins: [ChartDataLabels],
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const index = context.dataIndex;
                                const orders = orderCounts[index];
                                const amount = mopAmounts[index];
                                const percent = ((orders / totalOrders) * 100).toFixed(1);

                                return `${context.label}: ${orders} orders | ₱${amount.toLocaleString()} (${percent}%)`;
                            }
                        }
                    },
                    datalabels: {
                        color: '#fff',
                        font: {
                            weight: 'bold'
                        },
                        formatter: (value) => {
                            let percent = ((value / totalOrders) * 100).toFixed(1);
                            return value + ' orders\n' + percent + '%';
                        }
                    }
                }
            }
        });
    </script>

    <?php include __DIR__ . '/../../config/alerts.php'; ?>



</body>
</html>
