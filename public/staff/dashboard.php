<?php
    session_start();

    include "includes/session.php";
    require_once __DIR__ . '/../../controllers/KPIController.php';

    $kpiController = new KPIController();


    $result = $kpiController->getStaffDahboardKPI();
    $kpi = $result['data'];
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1">
    <title>BatStateU Cart | Dashboard</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/staff/newstaff.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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

        .charts-wrapper {
            width: 100%;
            padding: 15px;
            box-sizing: border-box;
        }

        .chart-container {
            flex: 1 1 400px;
            max-width: 600px;
            height: 300px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .chart-container h5 {
            margin: 20px 0 0 0;
            text-align: center;
            font-weight: 600;
            line-height: 1.2;
        }

        .chart-container canvas {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }

        .top-charts {
            flex-wrap: wrap;
        }

        .bottom-chart {
            flex-wrap: nowrap;
        }
    </style>

</head>
<body>

    <?php include 'includes/sidebar.php'; ?>
    <?php include 'includes/header.php'; ?>

        
    <main class="main-content">
            <?php 
                // echo "<pre>";
                // print_r($result);
                // echo "</pre>";
            ?>
        <div class="page-header d-flex align-items-center">
            <h2 class="mb-0">Dashboard</h2>
            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button>
                <div class="vr mx-2"></div> -->
            </div>
        </div>

        <!-- KPI -->
        <div class="container-fluid py-3">
            <div class="row g-3">
                <?php 
                    // echo "<pre>";
                    // print_r($_SESSION);
                    // echo "</pre>";
                ?>
            <div class="container-fluid py-4">
                <div class="row g-3">

                    <!-- Pending KPI -->
                    <div class="col-sm-6 col-md-4 col-lg-2">
                        <a href="/bsucart/public/admin/orders/pendingOrders.php" class="text-decoration-none">
                            <div class="card shadow-sm kpi-card border-start border-5 border-warning">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Pending</h6>
                                            <h3 class="fw-bold text-dark" id="totalPending">
                                                <?= htmlspecialchars($kpi['total_pending']) ?>
                                            </h3>
                                        </div>
                                        <i class="bi bi-clock-history fs-2 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Approved KPI -->
                    <div class="col-sm-6 col-md-4 col-lg-2">
                        <a href="/bsucart/public/admin/orders/approvedOrders.php" class="text-decoration-none">
                            <div class="card shadow-sm kpi-card border-start border-5 border-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Approved</h6>
                                            <h3 class="fw-bold" id="totalApproved">
                                                <?= htmlspecialchars($kpi['total_approved']) ?>
                                            </h3>
                                        </div>
                                        <i class="bi bi-check-circle fs-2 text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Ready KPI -->
                    <div class="col-sm-6 col-md-4 col-lg-2">
                        <a href="/bsucart/public/admin/orders/readytopickupOrders.php" class="text-decoration-none">
                            <div class="card shadow-sm kpi-card border-start border-5 border-info">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Ready</h6>
                                            <h3 class="fw-bold" id="totalReady">
                                                <?= htmlspecialchars($kpi['total_ready']) ?>
                                            </h3>
                                        </div>
                                        <i class="bi bi-bag-check fs-2 text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Completed KPI -->
                    <div class="col-sm-6 col-md-4 col-lg-2">
                        <a href="/bsucart/public/admin/orders/completedOrders.php" class="text-decoration-none">
                            <div class="card shadow-sm kpi-card border-start border-5 border-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Completed</h6>
                                            <h3 class="fw-bold" id="totalClaimed">
                                                <?= htmlspecialchars($kpi['total_completed']) ?>
                                            </h3>
                                        </div>
                                        <i class="bi bi-check2-all fs-2 text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Rejected KPI -->
                    <div class="col-sm-6 col-md-4 col-lg-2">
                        <a href="/bsucart/public/admin/orders/rejectedOrders.php" class="text-decoration-none">
                            <div class="card shadow-sm kpi-card border-start border-5 border-danger">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Rejected</h6>
                                            <h3 class="fw-bold" id="totalRejected">
                                                <?= htmlspecialchars($kpi['total_rejected']) ?>
                                            </h3>
                                        </div>
                                        <i class="bi bi-x-circle fs-2 text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Cancelled KPI -->
                    <div class="col-sm-6 col-md-4 col-lg-2">
                        <a href="/bsucart/public/admin/orders/cancelledOrders.php" class="text-decoration-none">
                            <div class="card shadow-sm kpi-card border-start border-5 border-secondary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted mb-1">Cancelled</h6>
                                            <h3 class="fw-bold" id="totalCancelled">
                                                <?= htmlspecialchars($kpi['total_cancelled']) ?>
                                            </h3>
                                        </div>
                                        <i class="bi bi-slash-circle fs-2 text-secondary"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>

            </div>


            
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  

    <script src="/bsucart/public/assets/js/admin.js"></script>

    <?php include __DIR__ . '/../../config/alerts.php'; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // Fetch data from your PHP endpoint
            fetch('/bsucart/public/staff/script.php')
                .then(response => response.json())
                .then(data => {

                    // 1. Top Selling Products (Bar Chart)
                    const topProductsLabels = data.top_products.labels;
                    const topProductsData = data.top_products.data;

                    new Chart(document.getElementById('myChart'), {
                        type: 'bar',
                        data: {
                            labels: topProductsLabels,
                            datasets: [{
                                label: 'Top Selling Products',
                                data: topProductsData,
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.2)',
                                    'rgba(255, 159, 64, 0.2)',
                                    'rgba(255, 205, 86, 0.2)',
                                    'rgba(75, 192, 192, 0.2)',
                                    'rgba(54, 162, 235, 0.2)'
                                ],
                                borderColor: [
                                    'rgb(255, 99, 132)',
                                    'rgb(255, 159, 64)',
                                    'rgb(255, 205, 86)',
                                    'rgb(75, 192, 192)',
                                    'rgb(54, 162, 235)'
                                ],
                                borderWidth: 1
                            }]
                        },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false, 
                                layout: {
                                    padding: 20 
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            padding: 15  // space between legend and chart
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                },
                            }
                        });

                    // 2. Sales by Category (Pie Chart)
                    const categoryLabels = data.sales_per_category.labels;
                    const categoryData = data.sales_per_category.data;

                    new Chart(document.getElementById('PieChart'), {
                        type: 'pie',
                        data: {
                            labels: categoryLabels,
                            datasets: [{
                                label: 'Sales by Category',
                                data: categoryData,
                                backgroundColor: [
                                    'rgb(255, 99, 132)',
                                    'rgb(54, 162, 235)',
                                    'rgb(255, 205, 86)',
                                    'rgb(75, 192, 192)',
                                    'rgb(153, 102, 255)'
                                ],
                                hoverOffset: 4
                            }]
                        },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false, // keep container size
                                layout: {
                                    padding: 20 // prevents axes from going outside
                                },    
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            padding: 15  // space between legend and chart
                                        }
                                    }
                                },
                            }
                        });

                    // 3. Weekly Sales (Line Chart)
                    const weeklyLabels = data.weekly_sales.labels;
                    const weeklyData = data.weekly_sales.data;

                    new Chart(document.getElementById('LineChart'), {
                        type: 'line',
                        data: {
                            labels: weeklyLabels,
                            datasets: [{
                                label: 'Weekly Sales',
                                data: weeklyData,
                                fill: false,
                                borderColor: 'rgb(75, 192, 192)',
                                tension: 0.1
                            }]
                        },
                             options: {
                                responsive: true,
                                maintainAspectRatio: false, // keep container size
                                layout: {
                                    padding: 20 // prevents axes from going outside
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            padding: 15  // space between legend and chart
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                },
                            }
                        });

                })
                .catch(error => console.error('Error fetching chart data:', error));

        });
    </script>

    <label for="sidebar-toggle" class="overlay"></label>

</body>
</html>

